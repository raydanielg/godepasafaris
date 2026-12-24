<?php

namespace Tests\Feature;

use App\Mail\BookingInquiry;
use App\Mail\CustomerConfirmation;
use App\Models\Booking;
use App\Models\KilimanjaroPackage;
use App\Models\SafariPackage;
use App\Models\User;
use App\Support\FormTiming;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingFormSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Http::preventStrayRequests();
        config(['services.turnstile.site_key' => null, 'services.turnstile.secret_key' => null]);
    }

    private function token(int $age = 10): string
    {
        return Crypt::encryptString((string) now()->subSeconds($age)->timestamp);
    }

    private function generalPayload(): array
    {
        return [
            'name' => 'Amina Visitor',
            'email' => 'amina@example.test',
            'phone_country_code' => '+255',
            'phone' => '712345678',
            'travel_date' => now()->addMonths(2)->toDateString(),
            'travelers' => '2',
            'message' => 'Looking for a guided tour.',
            'form_ts' => $this->token(),
        ];
    }

    private function safari(bool $active = true): SafariPackage
    {
        return SafariPackage::create([
            'title' => 'Test Safari',
            'slug' => 'test-safari-'.uniqid(),
            'summary' => 'Test-only content.',
            'days' => 3,
            'price' => 100,
            'itinerary' => [],
            'inclusions' => [],
            'exclusions' => [],
            'is_active' => $active,
        ]);
    }

    private function kili(): KilimanjaroPackage
    {
        return KilimanjaroPackage::create([
            'title' => 'Test Kilimanjaro',
            'slug' => 'test-kilimanjaro-'.uniqid(),
            'route_name' => 'Machame',
            'days' => 7,
            'price' => 100,
        ]);
    }

    private function packagePayload(?string $token = null): array
    {
        return [
            'name' => 'Amina Visitor',
            'email' => 'amina@example.test',
            'phone' => '+255 712 345 678',
            'adults' => 2,
            'message' => 'Can we request a guided tour?',
            'form_ts' => $token ?? $this->token(),
        ];
    }

    public function test_one_token_accepts_identical_retries_but_rejects_mutated_and_reformatted_replays(): void
    {
        $payload = $this->generalPayload();
        $this->postJson('/booking/store', $payload)->assertOk()->assertJsonStructure(['next_form_ts']);
        $this->postJson('/booking/store', $payload)->assertOk();
        $this->postJson('/booking/store', array_replace($payload, ['name' => 'Another Name']))->assertConflict();

        $serialized = json_decode(base64_decode($payload['form_ts']), true, 512, JSON_THROW_ON_ERROR);
        $variant = base64_encode(json_encode($serialized, JSON_PRETTY_PRINT));
        $this->assertNotSame($variant, $payload['form_ts']);
        $this->postJson('/booking/store', array_replace($payload, ['form_ts' => $variant]))->assertOk();
        $this->postJson('/booking/store', array_replace($payload, ['form_ts' => $variant, 'email' => 'another@example.test']))->assertConflict();

        $this->assertDatabaseCount('bookings', 1);
        Mail::assertSent(BookingInquiry::class, 1);
        Mail::assertSent(CustomerConfirmation::class, 1);
    }

    public function test_token_is_shared_between_web_endpoints_and_package_retries_work(): void
    {
        $safari = $this->safari();
        $kili = $this->kili();
        $payload = $this->packagePayload();

        $this->postJson('/safari/'.$safari->id.'/enquire', $payload)->assertOk();
        $this->postJson('/safari/'.$safari->id.'/enquire', $payload)->assertOk();
        $this->postJson('/kilimanjaro/'.$kili->id.'/enquire', $payload)->assertConflict();

        $kiliPayload = $this->packagePayload();
        $this->postJson('/kilimanjaro/'.$kili->id.'/enquire', $kiliPayload)->assertOk();
        $this->postJson('/kilimanjaro/'.$kili->id.'/enquire', $kiliPayload)->assertOk();

        $this->assertDatabaseCount('bookings', 2);
        Mail::assertSent(BookingInquiry::class, 2);
        Mail::assertSent(CustomerConfirmation::class, 2);
    }

    public function test_expired_token_and_invalid_fields_do_not_save_and_a_corrected_form_can_retry(): void
    {
        $payload = $this->generalPayload();
        $expired = array_replace($payload, ['form_ts' => $this->token(FormTiming::MAX_AGE_SECONDS + 1)]);
        $this->postJson('/booking/store', $expired)->assertUnprocessable()->assertJsonStructure(['next_form_ts']);

        $this->postJson('/booking/store', array_replace($payload, ['name' => '<i></i>']))->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->assertDatabaseCount('bookings', 0);
        $this->postJson('/booking/store', $payload)->assertOk();
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_package_phone_and_inactive_tour_are_validated(): void
    {
        $safari = $this->safari(false);
        $kili = $this->kili();
        $payload = $this->packagePayload();
        $this->postJson('/safari/'.$safari->id.'/enquire', $payload)->assertNotFound();
        foreach (['nonsense', ['invalid'], '+1'] as $phone) {
            $this->postJson('/kilimanjaro/'.$kili->id.'/enquire', array_replace($payload, ['phone' => $phone]))
                ->assertUnprocessable()->assertJsonValidationErrors('phone');
        }
        $general = $this->generalPayload() + ['tour_id' => $safari->id, 'tour_name' => $safari->title];
        $this->postJson('/booking/store', $general)->assertUnprocessable()->assertJsonValidationErrors('tour_id');

        $this->assertDatabaseCount('bookings', 0);
        Mail::assertNothingSent();
    }

    public function test_turnstile_is_not_consumed_by_invalid_form_and_failed_verifier_blocks_save(): void
    {
        config(['services.turnstile.secret_key' => 'test-only']);
        Http::fake(['https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false])]);
        $payload = $this->generalPayload() + ['cf-turnstile-response' => 'test-token'];

        $this->postJson('/booking/store', array_replace($payload, ['phone' => 'abc']))->assertUnprocessable()->assertJsonValidationErrors('phone');
        Http::assertNothingSent();

        $this->postJson('/booking/store', $payload)->assertUnprocessable();
        Http::assertSentCount(1);
        $this->assertDatabaseCount('bookings', 0);
        Mail::assertNothingSent();
    }

    public function test_web_rate_limit_is_shared_by_general_and_package_enquiries(): void
    {
        $safari = $this->safari();
        $payload = $this->generalPayload();
        for ($i = 0; $i < 8; $i++) {
            $this->postJson('/booking/store', array_replace($payload, ['phone' => 'invalid']))->assertUnprocessable();
        }

        $this->postJson('/safari/'.$safari->id.'/enquire', $this->packagePayload())->assertStatus(429);
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_legacy_api_retries_deduplicate_and_reject_unavailable_tours(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $active = $this->safari();
        $inactive = $this->safari(false);
        $payload = [
            'safari_package_id' => $active->id,
            'travel_date' => now()->addMonth()->toDateString(),
            'travelers' => 2,
        ];

        $id = $this->postJson('/api/bookings', $payload)->assertCreated()->json('data.id');
        $this->postJson('/api/bookings', $payload)->assertOk()->assertJsonPath('data.id', $id);
        $this->postJson('/api/bookings', array_replace($payload, ['safari_package_id' => $inactive->id]))
            ->assertUnprocessable()->assertJsonValidationErrors('safari_package_id');
        $this->postJson('/api/bookings', array_replace($payload, ['travel_date' => now()->addYears(4)->toDateString()]))
            ->assertUnprocessable()->assertJsonValidationErrors('travel_date');

        $this->assertDatabaseCount('bookings', 1);
    }
}
