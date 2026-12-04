<?php

namespace Tests\Feature;

use App\Models\KilimanjaroPackage;
use App\Models\SafariDestination;
use App\Models\SafariPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReleaseRoundTripTest extends TestCase
{
    use RefreshDatabase;

    private function photo(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'trek.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jKkQAAAAASUVORK5CYII=')
        );
    }

    private function withIsolatedUploads(callable $callback): void
    {
        $publicPath = public_path();
        $temporaryPath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'godeep-media-'.bin2hex(random_bytes(8));
        try {
            $this->app->usePublicPath($temporaryPath);
            $this->withoutVite();
            $callback();
        } finally {
            $this->app->usePublicPath($publicPath);
            File::deleteDirectory($temporaryPath);
        }
    }

    public function test_kilimanjaro_cover_and_gallery_are_saved_and_render_on_public_pages(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->withIsolatedUploads(function () {
            $this->post(route('admin.kilimanjaro.store'), [
                'title' => 'Forest Trek',
                'description' => 'A trek starting in the forest.',
                'days' => 7,
                'price' => 0,
                'route_name' => 'Lemosho',
                'image' => $this->photo(),
                'image_alt' => 'Hikers on a forest path',
                'gallery' => [
                    ['image' => $this->photo(), 'alt' => 'Forest camp'],
                    ['alt' => null],
                ],
            ])->assertSessionHasNoErrors()->assertRedirect(route('admin.kilimanjaro'));

            $package = KilimanjaroPackage::where('slug', 'forest-trek')->firstOrFail();
            $this->assertFileExists(public_path($package->image));
            $this->assertCount(1, $package->gallery);
            $this->assertFileExists(public_path($package->gallery[0]['image']));
            $this->get('/kilimanjaro')->assertOk()->assertSee('Hikers on a forest path');
            $this->get('/kilimanjaro/forest-trek')->assertOk()->assertSee('Forest camp');
        });
    }

    public function test_safari_create_and_edit_render_the_description_itinerary_and_cover_at_the_same_url(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->withIsolatedUploads(function () {
            $this->get(route('admin.safaris.create'))->assertOk()->assertSee('Short summary');
            $this->post(route('admin.safaris.store'), [
                'title' => 'River Safari',
                'description' => 'A guided safari by the river.',
                'days' => 3,
                'price' => 100,
                'is_active' => '1',
                'itinerary' => '[{"day":1,"title":"River crossing","description":"Depart after breakfast."}]',
                'image' => $this->photo(),
            ])->assertSessionHasNoErrors()->assertRedirect(route('admin.safaris'));

            $package = SafariPackage::where('slug', 'river-safari')->firstOrFail();
            $this->get(route('admin.safaris.edit', $package))->assertOk()->assertSee('Short summary');
            $this->put(route('admin.safaris.update', $package), [
                'title' => 'Private River Safari',
                'description' => 'An updated description.',
                'days' => 3,
                'price' => 100,
                'is_active' => '1',
            ])->assertSessionHasNoErrors()->assertRedirect(route('admin.safaris'));

            $this->assertFileExists(public_path($package->fresh()->image));
            $this->get('/safari/river-safari')->assertOk()->assertSee('Private River Safari')
                ->assertSee('An updated description.')->assertSee('River crossing')->assertSee($package->image);
        });
    }

    public function test_public_destination_updates_appear_at_the_existing_url(): void
    {
        $disk = Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->post(route('admin.safari-destinations.store'), [
            'name' => 'Forest Reserve',
            'description' => 'The original description.',
            'is_active' => '1',
            'featured_image' => $this->photo(),
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $destination = SafariDestination::where('slug', 'forest-reserve')->firstOrFail();
        $disk->assertExists($destination->featured_image);
        $this->put(route('admin.safari-destinations.update', $destination), [
            'name' => 'Forest and River Reserve',
            'description' => 'The updated destination description.',
            'is_active' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.safari-destinations.index'));

        $this->get('/destinations/forest-reserve')->assertOk()->assertSee('Forest and River Reserve')
            ->assertSee('The updated destination description.')
            ->assertSee('storage/'.$destination->featured_image);

        $this->put(route('admin.safari-destinations.update', $destination), [
            'name' => 'Forest and River Reserve',
            'description' => 'The updated destination description.',
            'is_active' => '0',
        ])->assertSessionHasNoErrors();

        $this->get('/destinations/forest-reserve')->assertNotFound();
    }

    public function test_booking_api_persists_contact_details_and_replays_one_booking_per_user_key(): void
    {
        $package = SafariPackage::create([
            'title' => 'River Safari',
            'slug' => 'river-safari',
            'summary' => 'A guided river safari',
            'days' => 3,
            'price' => 100,
            'itinerary' => [],
            'inclusions' => [],
            'exclusions' => [],
        ]);
        $payload = [
            'safari_package_id' => $package->id,
            'travel_date' => now()->addMonth()->toDateString(),
            'travelers' => 2,
        ];

        $this->postJson('/api/bookings', $payload)->assertUnauthorized();
        $user = User::factory()->create(['phone' => '+255700000000']);
        Sanctum::actingAs($user);
        $headers = ['Idempotency-Key' => 'release-booking-1'];
        $booking = $this->postJson('/api/bookings', $payload, $headers)
            ->assertCreated()->assertJsonMissingPath('data.submission_key')->json('data.id');

        $this->postJson('/api/bookings', $payload, $headers)->assertOk()->assertJsonPath('data.id', $booking);
        $this->postJson('/api/bookings', array_replace($payload, ['travelers' => 3]), $headers)->assertConflict();
        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseHas('bookings', [
            'id' => $booking,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
        ]);
        $this->getJson('/api/bookings/'.$booking)->assertOk();
        Sanctum::actingAs(User::factory()->create());
        $this->getJson('/api/bookings/'.$booking)->assertNotFound();
    }
}
