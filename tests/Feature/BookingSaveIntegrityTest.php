<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Support\FormTiming;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingSaveIntegrityTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(): array
    {
        // Age the timing token so it clears the "submitted too fast" gate.
        \Illuminate\Support\Carbon::setTestNow(now()->subSeconds(10));
        $formTs = FormTiming::token();
        \Illuminate\Support\Carbon::setTestNow();

        return [
            'name'               => 'Real Customer',
            'email'              => 'real@customer.example',
            'phone_country_code' => '+255',
            'phone'              => '700000000',
            'travel_date'        => now()->addMonths(2)->toDateString(),
            'travelers'          => '2',
            'message'            => 'A 5-day Serengeti safari please.',
            'website'            => '',
            'form_ts'            => $formTs,
        ];
    }

    /**
     * THE core requirement: if the database insert fails, the customer must NOT
     * be shown "booking received" — they must get a real error, and nothing is
     * reported as saved. Simulate a DB failure with a model event that throws.
     */
    public function test_failed_save_returns_error_not_received(): void
    {
        Mail::fake();

        Booking::creating(function () {
            throw new \RuntimeException('Simulated DB failure');
        });

        $response = $this->postJson('/booking/store', $this->validPayload());

        $response->assertStatus(500);
        $response->assertJson(['success' => false]);

        // Must not claim the booking was received.
        $this->assertStringNotContainsStringIgnoringCase('received', $response->json('message') ?? '');
        $this->assertSame(0, Booking::count(), 'A failed save must leave no booking.');

        // And no customer/admin email should imply a successful booking.
        Mail::assertNothingSent();
    }

    /**
     * The happy path still works end-to-end: saved + success message.
     */
    public function test_successful_save_shows_received_and_persists(): void
    {
        Mail::fake();

        $response = $this->postJson('/booking/store', $this->validPayload());

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertStringContainsStringIgnoringCase('received', $response->json('message'));
        $this->assertDatabaseHas('bookings', ['email' => 'real@customer.example']);
    }

    public function test_replaying_a_submission_does_not_save_or_send_twice(): void
    {
        Mail::fake();
        $payload = $this->validPayload();

        $this->postJson('/booking/store', $payload)->assertOk();
        $this->postJson('/booking/store', $payload)->assertOk();

        $this->assertDatabaseCount('bookings', 1);
        Mail::assertSent(\App\Mail\BookingInquiry::class, 1);
        Mail::assertSent(\App\Mail\CustomerConfirmation::class, 1);
    }

    public function test_malformed_timing_token_returns_validation_error(): void
    {
        $payload = $this->validPayload();
        $payload['form_ts'] = ['invalid'];

        $this->postJson('/booking/store', $payload)->assertUnprocessable();

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_turnstile_verifies_a_legitimate_submission_and_rejects_http_errors(): void
    {
        config(['services.turnstile.secret_key' => 'test-secret']);
        \Illuminate\Support\Facades\Http::preventStrayRequests();
        \Illuminate\Support\Facades\Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => \Illuminate\Support\Facades\Http::sequence()
                ->push(['success' => true], 503)
                ->push(['success' => true]),
        ]);
        Mail::fake();

        $payload = $this->validPayload() + ['cf-turnstile-response' => 'test-response'];
        $this->postJson('/booking/store', $payload)->assertUnprocessable();
        $this->assertDatabaseCount('bookings', 0);

        $this->postJson('/booking/store', $payload)->assertOk();
        $this->assertDatabaseCount('bookings', 1);
        \Illuminate\Support\Facades\Http::assertSentCount(2);
        \Illuminate\Support\Facades\Http::assertSent(fn ($request) =>
            $request['secret'] === 'test-secret' && $request['response'] === 'test-response'
        );
    }

    public function test_turnstile_site_key_without_secret_does_not_accept_a_booking(): void
    {
        config(['services.turnstile.site_key' => 'test-site', 'services.turnstile.secret_key' => null]);
        Mail::fake();

        $this->postJson('/booking/store', $this->validPayload())->assertUnprocessable();

        $this->assertDatabaseCount('bookings', 0);
        Mail::assertNothingSent();
    }

    public function test_failed_email_keeps_the_saved_booking_and_replay_does_not_resend(): void
    {
        Mail::shouldReceive('to')->twice()->andThrow(new \RuntimeException('Simulated mail outage'));
        $payload = $this->validPayload();

        $this->postJson('/booking/store', $payload)->assertOk();
        $this->postJson('/booking/store', $payload)->assertOk();

        $this->assertDatabaseCount('bookings', 1);
    }

}
