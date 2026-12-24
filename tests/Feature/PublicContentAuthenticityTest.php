<?php

namespace Tests\Feature;

use App\Models\CulturalExperience;
use App\Models\CulturalReview;
use App\Models\ImpactStat;
use App\Models\MenuSection;
use App\Models\MenuLink;
use App\Models\SafariPackage;
use Database\Seeders\ImpactSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentAuthenticityTest extends TestCase
{
    use RefreshDatabase;

    public function test_impact_demo_data_is_not_seeded_and_old_examples_are_hidden(): void
    {
        $this->seed(ImpactSeeder::class);
        $this->assertDatabaseCount('impact_stats', 0);

        $demo = ImpactStat::create([
            'icon' => 'fa-heart', 'label' => 'People Helped', 'value' => 12500, 'is_active' => true,
        ]);
        ImpactStat::create([
            'icon' => 'fa-leaf', 'label' => 'Verified test record', 'value' => 2, 'is_active' => true,
        ]);

        $this->get('/impact')->assertOk()
            ->assertSee('Responsible Travel in Tanzania')
            ->assertSee('Verified test record')
            ->assertDontSee('12,500')
            ->assertDontSee('People Helped')
            ->assertDontSee('10% Allocated');
        $this->assertDatabaseHas('impact_stats', ['id' => $demo->id, 'value' => 12500]);
    }

    public function test_legacy_menu_displays_no_fabricated_impact_claims(): void
    {
        $menu = MenuSection::create([
            'nav_item' => 'impact', 'title' => 'Giving Back to Tanzania',
            'description' => 'Your journey with us directly supports local communities, orphans, and women in need. Every safari makes a difference. Learn how 10% of every booking transforms lives.',
            'link_url' => '/impact', 'link_text' => 'See Our Impact', 'badge' => '12,500+ Helped',
            'badge_color' => 'success', 'is_active' => true,
        ]);
        MenuLink::create([
            'menu_section_id' => $menu->id, 'title' => 'Orphanage Support', 'url' => '/impact?section=orphans',
            'icon' => 'fa-child', 'description' => '15+ centers supported', 'is_active' => true,
        ]);
        $this->get('/')->assertOk()
            ->assertSee('Responsible Travel')
            ->assertDontSee('10% of every booking')
            ->assertDontSee('12,500+ Helped')
            ->assertDontSee('15+ centers supported');
        $this->assertDatabaseHas('menu_sections', ['id' => $menu->id, 'badge' => '12,500+ Helped']);
    }

    public function test_safari_package_does_not_publish_fabricated_perfect_ratings(): void
    {
        $package = SafariPackage::create([
            'title' => 'Test safari route', 'slug'=>'test-safari-route',
            'summary' => 'A test itinerary', 'days' => 1, 'price' => 100,
            'itinerary' => [], 'inclusions' => [], 'exclusions' => [],
            'is_active' => true,
        ]);
        $this->get(route('safari.show', $package->slug))->assertOk()
            ->assertDontSee('5.0 Rating')
            ->assertDontSee('Trusted by 100K+ travelers')
            ->assertDontSee('Best price guarantee');
        $this->get(route('tours.all'))->assertOk()->assertDontSee('5 Reviews');
    }

    public function test_old_cultural_demo_comment_is_filtered_without_removing_real_feedback(): void
    {
        $experience = CulturalExperience::create([
            'name' => 'Test cultural tour', 'slug' => 'test-cultural-tour',
            'region' => 'Arusha', 'description' => 'Test cultural itinerary', 'is_active' => true,
        ]);
        $demo = CulturalReview::create([
            'cultural_experience_id' => $experience->id,
            'name' => 'Sophie M.', 'rating' => 5, 'is_approved' => true,
            'comment' => 'Unforgettable - the warriors welcomed us like family and the dancing was incredible.',
        ]);
        CulturalReview::create([
            'cultural_experience_id' => $experience->id,
            'name' => 'Sophie M.', 'rating' => 4, 'is_approved' => true,
            'comment' => 'Genuine review test with the same name, not seeded feedback.',
        ]);
        $this->get(route('cultural.show', $experience->slug))->assertOk()
            ->assertDontSee('Unforgettable - the warriors welcomed us like family')
            ->assertSee('Genuine review test with the same name');
        $this->assertDatabaseHas('cultural_reviews', ['id' => $demo->id]);
    }
}
