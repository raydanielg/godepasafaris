<?php

namespace Tests\Feature;

use App\Models\KilimanjaroPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KilimanjaroReleaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_route_pages_and_atlas_are_available(): void
    {
        $this->get('/kilimanjaro?atlas=lemosho')
            ->assertOk()
            ->assertSee('Explore Kilimanjaro in 3D')
            ->assertSee('value="lemosho" data-color="#52e6ed" selected', false);

        foreach (array_keys(config('kilimanjaro')) as $slug) {
            $this->get(route('kilimanjaro.route.show', $slug))->assertOk();
        }

        $this->get('/kilimanjaro/route/missing')->assertNotFound();
        $this->get('/safari-styles/lgbtq')->assertStatus(301)->assertRedirect('/safari-styles/private');
        $this->get('/ngorongoro-safari')->assertStatus(301)->assertRedirect('/destinations/ngorongoro-crater');
        $this->get('/lake-manyara-safari')->assertStatus(301)->assertRedirect('/destinations/lake-manyara');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/kilimanjaro/route/shira')->assertDontSee('/safari-styles/lgbtq');
    }

    public function test_route_comparison_lists_all_routes_and_accepts_legacy_planning_urls(): void
    {
        $comparison = $this->get('/kilimanjaro/routes')->assertOk();
        foreach (array_keys(config('kilimanjaro')) as $slug) {
            $comparison->assertSee(route('kilimanjaro.route.show', $slug));
        }

        $comparison->assertSee('id="planning"', false)->assertDontSee('Success Rate');
        foreach (['calculator', 'success-calculator'] as $path) {
            $this->get('/kilimanjaro/'.$path)
                ->assertStatus(301)
                ->assertRedirect(route('kilimanjaro.routes').'#planning');
        }

        $this->get('/kilimanjaro/pricing')->assertStatus(301)->assertRedirect('/kilimanjaro/private-tours');
        $this->get('/kilimanjaro/group')->assertStatus(301)->assertRedirect('/kilimanjaro/group-departures');
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/kilimanjaro/success-calculator');
    }

    public function test_review_atlas_has_seven_routes_and_local_interactive_terrain(): void
    {
        $response = $this->get('/kilimanjaro?atlas=lemosho')->assertOk();
        $response->assertSee('Climb Mount')
            ->assertSee('data-kili-scroll-atlas', false)
            ->assertSee('Scroll to begin the ascent')
            ->assertSee('The climb begins below the clouds')
            ->assertSee('id="kili-atlas-terrain"', false)
            ->assertSee('id="kili-atlas-scrub"', false)
            ->assertSee('id="kili-atlas-zoom-in"', false)
            ->assertSee('Play ascent')
            ->assertSee('Above Uhuru Peak')
            ->assertSee('kili-atlas-station-meter')
            ->assertSee('Five landscapes')
            ->assertSee('kilimanjaro-story.js')
            ->assertSee('NASA Earth Observatory')
            ->assertSee('Sergey Pesterev / Unsplash')
            ->assertSee('Crispin Jones / Unsplash')
            ->assertSee('Zameer Khan / Unsplash')
            ->assertSee('kili-map-intro-photo')
            ->assertSee('Cultivated foothills')
            ->assertSee('Montane rainforest')
            ->assertSee('Heath and moorland')
            ->assertSee('Alpine desert')
            ->assertSee('Arctic summit')
            ->assertSee('1.4× vertical scale')
            ->assertSee('The people behind the journey')
            ->assertSee('The summit begins with preparation')
            ->assertSee('451 × 369')
            ->assertSee('Planning preview only')
            ->assertSee('js/kilimanjaro-atlas.js')
            ->assertDontSee('5/5');
        foreach (array_keys(config('kilimanjaro')) as $slug) {
            $response->assertSee(route('kilimanjaro.route.show', $slug));
        }
        $this->assertFileExists(public_path('js/kilimanjaro-elevation.js'));
        $this->assertFileExists(public_path('css/kilimanjaro-atlas.css'));
        $this->assertFileExists(public_path('css/kilimanjaro-story.css'));
        $this->assertFileExists(public_path('css/kilimanjaro-journey.css'));
        $this->assertFileExists(public_path('js/kilimanjaro-relief-data.js'));
        $this->assertFileExists(public_path('js/kilimanjaro-relief.js'));
        $this->assertFileExists(public_path('images/maps/kilimanjaro-unsplash-jones.webp'));
        $this->assertFileExists(public_path('images/maps/kilimanjaro-unsplash-khan.webp'));
        $this->assertFileExists(public_path('images/maps/kilimanjaro-nasa-drape-2017.jpg'));
        $this->assertFileExists(public_path('images/maps/kilimanjaro-unsplash-pesterev.webp'));
        $this->get('/kilimanjaro/group-departures')->assertOk()->assertDontSee('Jun 15, 2026');
        $this->get('/kilimanjaro/why-us')->assertOk()->assertDontSee('100% Money-Back');
    }

    public function test_renaming_a_package_preserves_its_url_cover_and_structured_itinerary(): void
    {
        $itinerary = [['day' => 1, 'title' => 'Forest walk', 'description' => 'Walk to camp.']];
        $package = KilimanjaroPackage::create([
            'title' => 'Original title',
            'slug' => 'existing-package',
            'days' => 7,
            'price' => 0,
            'route_name' => 'Machame',
            'description' => 'Existing description',
            'itinerary' => $itinerary,
            'image' => 'images/existing.jpg',
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.kilimanjaro.edit', $package))->assertOk();
        $this->put(route('admin.kilimanjaro.update', $package), [
            'title' => 'Updated title',
            'days' => 7,
            'price' => 0,
            'route_name' => 'Machame',
            'description' => 'Updated description',
            'image_alt' => 'Trekkers walking through forest',
        ])->assertRedirect(route('admin.kilimanjaro'));

        $package->refresh();
        $this->assertSame('existing-package', $package->slug);
        $this->assertSame('images/existing.jpg', $package->image);
        $this->assertSame('Trekkers walking through forest', $package->image_alt);
        $this->assertSame($itinerary, $package->itinerary);
        $this->get('/kilimanjaro/existing-package')->assertOk()->assertSee('Forest walk');
    }
}
