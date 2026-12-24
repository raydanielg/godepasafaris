<?php

namespace Tests\Feature;

use App\Mail\BookingInquiry;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminBookingToolsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        // Admin routes are gated by the EnsureIsAdmin middleware, so the acting
        // user must actually hold the admin role.
        return User::factory()->create(['role' => 'admin']);
    }

    private function seedBookings(int $n): void
    {
        for ($i = 1; $i <= $n; $i++) {
            Booking::create([
                'tour_name' => "Tour {$i}",
                'name'      => "Customer {$i}",
                'email'     => "c{$i}@example.com",
                'message'   => 'Interested.',
            ]);
        }
    }

    public function test_delete_all_removes_every_booking(): void
    {
        $this->seedBookings(3);
        $this->assertSame(3, Booking::count());

        $response = $this->actingAs($this->admin())
            ->delete(route('admin.bookings.delete-all'), [], ['Accept' => 'application/json']);

        $response->assertOk()->assertJson(['success' => true, 'deleted' => 3]);
        $this->assertSame(0, Booking::count());
    }

    public function test_per_row_delete_works_via_method_override_header(): void
    {
        // Faithful reproduction of the fixed frontend: POST + an
        // X-HTTP-METHOD-OVERRIDE header (not a JSON _method body). This is what
        // reliably reaches the DELETE route from a browser fetch().
        $booking = Booking::create(['name' => 'X', 'email' => 'x@example.com']);

        $response = $this->actingAs($this->admin())->call(
            'POST',
            route('admin.bookings.delete', $booking),
            [], [], [],
            ['HTTP_X_HTTP_METHOD_OVERRIDE' => 'DELETE', 'HTTP_ACCEPT' => 'application/json']
        );

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertNull(Booking::find($booking->id), 'The booking row must be deleted.');
    }

    public function test_restart_wipes_bookings_and_resets_id_to_one(): void
    {
        $this->seedBookings(3);

        $response = $this->actingAs($this->admin())
            ->post(route('admin.bookings.restart'), [], ['Accept' => 'application/json']);

        $response->assertOk()->assertJson(['success' => true, 'cleared' => 3]);
        $this->assertSame(0, Booking::count());

        // The very next booking must start at #1 again (full reset).
        $fresh = Booking::create(['name' => 'First', 'email' => 'first@example.com']);
        $this->assertSame(1, (int) $fresh->id, 'ID counter must reset to #1 after restart.');
    }

    public function test_test_notification_goes_to_both_configured_inboxes(): void
    {
        Mail::fake();
        config(['mail.booking_recipients' => ['office@example.invalid', 'owner@example.invalid']]);

        $recipients = config('mail.booking_recipients');
        $this->assertIsArray($recipients);
        $this->assertContains('office@example.invalid', $recipients);
        $this->assertContains('owner@example.invalid', $recipients);

        $response = $this->actingAs($this->admin())
            ->post(route('admin.bookings.test-email'), [], ['Accept' => 'application/json']);

        $response->assertOk()->assertJson(['success' => true]);

        Mail::assertSent(BookingInquiry::class, function ($mail) {
            return $mail->hasTo('office@example.invalid')
                && $mail->hasTo('owner@example.invalid');
        });
    }

    public function test_public_booking_notifies_both_inboxes_and_customer(): void
    {
        Mail::fake();
        config(['mail.booking_recipients' => ['office@example.invalid', 'owner@example.invalid']]);

        // Build a form-timing token dated a few seconds ago so it clears the
        // "submitted too fast" gate (a real visitor takes longer than 3s).
        \Illuminate\Support\Carbon::setTestNow(now()->subSeconds(10));
        $formTs = \App\Support\FormTiming::token();
        \Illuminate\Support\Carbon::setTestNow();

        $this->from('/')->post('/booking/store', [
            'name'               => 'Real Customer',
            'email'              => 'guest@example.invalid',
            'phone_country_code' => '+255',
            'phone'              => '700000000',
            'travel_date'        => now()->addMonths(2)->toDateString(),
            'travelers'          => '2',
            'message'            => 'A 5-day Serengeti safari please.',
            'website'            => '',
            'form_ts'            => $formTs,
        ])->assertRedirect('/');

        // Saved to the bookings system.
        $this->assertDatabaseHas('bookings', ['email' => 'guest@example.invalid']);

        // Company notification sent to BOTH configured inboxes.
        Mail::assertSent(BookingInquiry::class, function ($mail) {
            return $mail->hasTo('office@example.invalid')
                && $mail->hasTo('owner@example.invalid');
        });

        // Customer gets their confirmation ("your booking has been sent").
        Mail::assertSent(\App\Mail\CustomerConfirmation::class, function ($mail) {
            return $mail->hasTo('guest@example.invalid');
        });
    }

    public function test_booking_details_page_renders(): void
    {
        $booking = Booking::create(['name' => 'Amina', 'email' => 'amina@example.com']);

        $this->actingAs($this->admin())
            ->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee('Amina');
    }

    public function test_booking_details_survives_missing_activity_logs_table(): void
    {
        $booking = Booking::create(['name' => 'Amina', 'email' => 'amina@example.com']);

        // Simulate the live server where the activity-logs migration hasn't run.
        \Illuminate\Support\Facades\Schema::dropIfExists('booking_activity_logs');

        $this->actingAs($this->admin())
            ->get(route('admin.bookings.show', $booking))
            ->assertOk();   // must NOT 500 on the missing table
    }

    public function test_bulk_tools_require_authentication(): void
    {
        $this->delete(route('admin.bookings.delete-all'))->assertRedirect(route('login'));
        $this->post(route('admin.bookings.restart'))->assertRedirect(route('login'));
    }
}
