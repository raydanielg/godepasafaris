<?php

namespace Tests\Feature;

use App\Models\KilimanjaroPackage;
use App\Models\Post;
use App\Models\SafariDestination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SeoCanonicalLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_and_filter_variants_use_one_clean_canonical(): void
    {
        $response = $this->get('/destinations?lang=fr&region=west')->assertOk();
        $response->assertSee('rel="canonical" href="'.url('/destinations').'"', false);
        $response->assertDontSee('rel="alternate" hreflang=', false);
        // The language selector remains usable even though its query variants
        // are deliberately not independent indexable pages.
        $response->assertSee('lang=fr', false);
    }

    public function test_legacy_public_prefix_preserves_query_on_same_origin(): void
    {
        $response = $this->get('/public/kilimanjaro?lang=de&atlas=lemosho')->assertStatus(301);
        $location = $response->headers->get('Location');
        $this->assertSame('/kilimanjaro', parse_url($location, PHP_URL_PATH));
        $this->assertNull(parse_url($location, PHP_URL_HOST));
        parse_str(parse_url($location, PHP_URL_QUERY), $query);
        $this->assertSame(['atlas' => 'lemosho', 'lang' => 'de'], $query);

        $this->get('/public')->assertStatus(301)->assertHeader('Location', '/');
        $this->head('/public/contact')->assertStatus(301)->assertHeader('Location', '/contact');
        $this->get('/public/public/contact')->assertStatus(301)->assertHeader('Location', '/contact');
        $this->post('/public/contact')->assertStatus(405);
        $this->followingRedirects()->get('/public/hotel/missing-template')->assertNotFound();
    }

    public function test_malformed_legacy_paths_do_not_create_external_redirects(): void
    {
        foreach ([
            '/public/%2F%2Fevil.example',
            '/public/%5Cevil.example',
            '/public/%2e%2e/contact',
            '/public/%252f%252fevil.example',
        ] as $path) {
            $this->get($path)->assertNotFound();
        }
    }

    public function test_sitemap_has_only_final_canonical_paths_even_with_old_cms_records(): void
    {
        Post::create([
            'title' => 'Obsolete title',
            'slug' => 'the-big-five-tanzanias-iconic-wildlife',
            'summary' => 'Old content',
            'content' => 'Old content',
            'category' => 'Safari',
        ]);
        KilimanjaroPackage::create([
            'title' => 'Obsolete planning alias',
            'slug' => 'pricing',
            'route_name' => 'Machame',
            'days' => 6,
            'price' => 0,
        ]);
        KilimanjaroPackage::create([
            'title' => 'Reserved static route',
            'slug' => 'routes',
            'route_name' => 'Lemosho',
            'days' => 7,
            'price' => 0,
        ]);
        SafariDestination::firstOrCreate(
            ['slug' => 'ngorongoro'],
            ['name' => 'Old Ngorongoro alias', 'description' => 'Old content'],
        );
        // A real legacy CMS entry can lack an updated_at timestamp. The sitemap
        // should omit its optional lastmod, not fail with a server error.
        DB::table('posts')->insert([
            'title' => 'Review article',
            'slug' => 'review-article',
            'summary' => 'Review summary',
            'content' => 'Review body',
            'category' => 'Safari',
        ]);

        $response = $this->get('/sitemap.xml')->assertOk();
        $response->assertSee('/blog/review-article')
            ->assertSee('/blog/discover-arusha')
            ->assertDontSee('/blog/the-big-five-tanzanias-iconic-wildlife')
            ->assertDontSee('/kilimanjaro/pricing')
            ->assertDontSee('/destinations/ngorongoro</loc>', false);
        $this->assertSame(1, substr_count($response->getContent(), '/kilimanjaro/routes</loc>'));
        $this->assertSame(1, substr_count($response->getContent(), '/blog/discover-arusha</loc>'));
    }
}
