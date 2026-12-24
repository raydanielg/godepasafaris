<?php
namespace Tests\Feature;

use App\Models\SafariDestination;
use App\Models\SafariPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TravelPlanningSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_safari_catalog_has_realistic_us_planning_guidance_and_no_false_offer(): void
    {
        SafariPackage::create([
            'title' => '5-Day Serengeti Safari', 'slug' => 'fixture-serengeti-trip',
            'summary' => 'Compare a Serengeti itinerary around your travel dates.', 'days' => 5,
            'price' => 0, 'itinerary' => [], 'inclusions' => [], 'exclusions' => [], 'is_active' => true,
        ]);

        $this->get('/safari')->assertOk()
            ->assertSee('Tanzania Safari Tours &amp; Packages from the USA', false)
            ->assertSee('5 days')
            ->assertSee('written USD quote')
            ->assertDontSee('schema.org/InStock')
            ->assertDontSee('Trusted by 100K+ travelers')
            ->assertSee('Go Deep Africa Safari logo');

        $this->get(route('safari.show', 'fixture-serengeti-trip'))->assertOk()
            ->assertSee('Plan your 5-day safari')
            ->assertSee('Compare a Serengeti itinerary around your travel dates.')
            ->assertSee('TouristTrip')
            ->assertDontSee('schema.org/InStock')
            ->assertDontSee('All Inclusive');
    }

    public function test_destination_keeps_original_picture_and_unique_park_content(): void
    {
        SafariDestination::create([
            'name' => 'Serengeti National Park', 'slug' => 'fixture-serengeti',
            'location' => 'Northern Tanzania', 'description' => 'Existing staff-managed destination text.',
            'is_active' => true,
        ]);
        $this->get('/destinations/fixture-serengeti')->assertOk()
            ->assertSee('Existing staff-managed destination text.')
            ->assertSee('Migration and game drives')
            ->assertSee('Illustrative image')
            ->assertSee('photo-1547471080-7cc2caa01a7e')
            ->assertDontSee('schema.org/InStock');
    }

    public function test_archived_safari_is_noindexed_and_not_bookable(): void
    {
        SafariPackage::create([
            'title' => 'Archived Safari Fixture', 'slug' => 'archived-safari-fixture',
            'summary' => 'Historical details', 'days' => 5, 'price' => 100, 'itinerary' => [],
            'inclusions' => [], 'exclusions' => [], 'is_active' => false,
        ]);
        $this->get(route('safari.show', 'archived-safari-fixture'))->assertOk()
            ->assertSee('noindex, follow')
            ->assertSee('We are not accepting bookings for this itinerary.')
            ->assertDontSee('Request This Safari');
        $page = $this->get('/all-tours')->assertOk();
        $page->assertDontSee('Archived Safari Fixture');
    }

    public function test_public_family_pages_have_unique_planning_sections(): void
    {
        foreach (['/safari-styles/private', '/safari-styles/budget', '/safari-styles/luxury', '/safari-styles/photographic',
                  '/safari-styles/cultural', '/safari-styles/walking', '/zanzibar', '/cultural-safari', '/safari-circuits'] as $path) {
            $this->get($path)->assertOk()->assertSee('Request an itinerary and quote');
        }
    }
}
