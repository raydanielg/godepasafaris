<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscoverArushaTest extends TestCase
{
    use RefreshDatabase;

    public function test_discover_arusha_is_in_shared_desktop_and_mobile_navigation(): void
    {
        foreach (['/', '/safari', '/kilimanjaro', '/blog', '/about', '/contact', '/blog/discover-arusha'] as $path) {
            $response = $this->get($path)->assertOk();
            $html = $response->getContent();
            $url = preg_quote(route('blog.show', 'discover-arusha'), '~');
            $this->assertMatchesRegularExpression('~id="mainNavbar"[^>]*>.*?<a[^>]*href="'.$url.'"[^>]*>.*?Discover Arusha.*?</a>.*?</nav>~s', $html);
            $this->assertMatchesRegularExpression('~<a href="'.$url.'" class="arusha-quick-nav[^"]*"~', $html);
            $this->assertMatchesRegularExpression('~<aside class="mobile-sidebar"[^>]*>.*?<a href="'.$url.'"[^>]*>.*?Discover Arusha.*?</a>~s', $html);
        }
        $this->assertArrayHasKey('stadium', config('discover_arusha.photo_fields'));
    }

    public function test_guide_is_visible_on_the_blog_and_local_experiences_filter(): void
    {
        foreach (['/blog', '/blog?category=Local%20Experiences'] as $path) {
            $this->get($path)->assertOk()
                ->assertSee('Discover Arusha: Local Experiences & Day Trips')
                ->assertSee(route('blog.show', 'discover-arusha'), false);
        }

        $this->get('/blog?category=Wildlife')->assertOk()
            ->assertDontSee('Discover Arusha: Local Experiences & Day Trips');
    }

    public function test_guide_renders_with_planner_map_and_clear_stadium_access_caveats(): void
    {
        $this->get('/blog/discover-arusha')
            ->assertOk()
            ->assertSee('Discover Arusha')
            ->assertSee('id="packages"', false)
            ->assertSee('id="trip-map"', false)
            ->assertSee('id="quote-form" hidden', false)
            ->assertSee('not a confirmed visitor attraction')
            ->assertSee('not an official tournament partner')
            ->assertSee(asset('discovery/arusha/assets/arusha-stadium.webp'), false)
            ->assertSee('Exterior of the stadium in Arusha; construction surroundings visible')
            ->assertSee(asset('discovery/arusha/script.js'), false)
            ->assertSee(asset('discovery/arusha/assets/carvings.webp'), false)
            ->assertSee('noindex, nofollow');

        foreach (['style.css', 'script.js', 'assets/carvings.webp', 'assets/forest-gorge.webp', 'assets/arusha-stadium.webp'] as $file) {
            $this->assertFileExists(public_path('discovery/arusha/'.$file));
        }
        $this->assertDatabaseMissing('posts', ['slug' => 'discover-arusha']);
    }
    public function test_search_metadata_matches_visible_search_intent_and_indexable_itineraries(): void
    {
        $guide = $this->get('/blog/discover-arusha')->assertOk()
            ->assertSee('Arusha Day Trips & Things to Do in Tanzania')
            ->assertSee('Things to do in Arusha, Tanzania')
            ->assertSee('Arusha National Park Day Safari')
            ->assertSee('Materuni Waterfalls & Coffee Tour')
            ->assertSee('Arusha itinerary options at a glance')
            ->assertSee('Mount Kilimanjaro trek')
            ->assertSee('USD')
            ->assertSee(route('tours.all'), false)
            ->assertSee(route('kilimanjaro'), false)
            ->assertSee(route('destinations'), false)
            ->assertSee('https://www.tanzaniaparks.go.tz/tourism/visitor-information/tariff/arusha', false);
        preg_match_all('~<script type="application/ld\+json">\s*(.*?)\s*</script>~s', $guide->getContent(), $matches);
        $nodes = [];
        foreach ($matches[1] as $json) {
            $value = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            $nodes = array_merge($nodes, $value['@graph'] ?? [$value]);
        }

        $article = collect($nodes)->firstWhere('@type', 'Article');
        $breadcrumb = collect($nodes)->firstWhere('@type', 'BreadcrumbList');
        $this->assertSame('Discover Arusha: Local Experiences & Day Trips', $article['headline']);
        $this->assertSame(url('/blog/discover-arusha'), $article['mainEntityOfPage']['@id']);
        $this->assertArrayNotHasKey('datePublished', $article);
        $this->assertArrayNotHasKey('aggregateRating', $article);
        $this->assertSame(url('/blog/discover-arusha'), $breadcrumb['itemListElement'][2]['item']);

        $this->get('/blog')->assertOk()
            ->assertSee('Tanzania Safari Travel Blog & Local Guides')
            ->assertSee('BreadcrumbList', false)
            ->assertDontSee('"@type":"Article"', false);
    }

    public function test_blog_article_views_do_not_change_edit_metadata(): void
    {
        $post = \App\Models\Post::create([
            'title' => 'A city guide',
            'slug' => 'a-city-guide',
            'summary' => 'An original local article summary.',
            'content' => 'Real trip information.',
            'category' => 'Local Experiences',
        ]);
        \Illuminate\Support\Facades\DB::table('posts')->where('id', $post->id)->update(['updated_at' => '2025-01-02 03:04:05']);
        $before = $post->fresh()->updated_at->toIso8601String();
        $this->get('/blog/a-city-guide')->assertOk()
            ->assertSee('An original local article summary.')
            ->assertSee('datePublished', false)
            ->assertSee('BreadcrumbList', false)
            ->assertDontSee('dateModified', false)
            ->assertDontSee('aggregateRating', false);
        $this->assertSame($before, $post->fresh()->updated_at->toIso8601String());
        $this->assertSame(1, (int) $post->fresh()->views);
    }

}
