<?php

namespace Tests\Feature;

use App\Models\PackingList;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class USMarketSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_public_pages_have_distinct_titles_and_clean_canonicals(): void
    {
        $paths = ['/', '/about', '/contact', '/faq', '/help-center', '/how-it-works',
            '/packing-list', '/packing-list/category/general', '/impact', '/testimonials',
            '/privacy-policy', '/terms-of-service'];
        $titles = [];
        foreach ($paths as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            preg_match_all('/<title>(.*?)<\/title>/s', $html, $matches);
            $this->assertCount(1, $matches[1], $path);
            $titles[] = html_entity_decode($matches[1][0]);
            $this->assertStringContainsString('rel="canonical" href="'.url($path).'"', $html);
            $this->assertStringNotContainsString('<meta name="keywords"', $html);
            preg_match_all('/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s', $html, $schemas);
            foreach ($schemas[1] as $schema) {
                $this->assertIsArray(json_decode($schema, true, 512, JSON_THROW_ON_ERROR), $path);
            }
        }
        $this->assertCount(count($paths), array_unique($titles));
    }

    public function test_useful_us_planning_pages_and_valid_packing_sitemap(): void
    {
        $this->get('/')->assertOk()->assertSee('Plan a Tanzania safari from the United States')
            ->assertSee(route('blog.show', 'discover-arusha'), false);
        $this->get('/faq')->assertOk()->assertSee('Do US travelers need a Tanzania visa?')
            ->assertSee('https://visa.immigration.go.tz/guidelines', false)
            ->assertSee('An inquiry is a request for availability and a quote');
        $this->get('/packing-list/category/invalid-unknown-category')->assertNotFound();
        PackingList::create(['title'=>'Camera checklist', 'slug'=>'camera-checklist',
            'description'=>'Camera batteries and storage.', 'category'=>'safari','is_active'=>true]);
        PackingList::create(['title'=>'Unpublished list', 'slug'=>'unpublished-list',
            'description'=>'Draft.', 'category'=>'safari','is_active'=>false]);
        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('/packing-list/category/safari')
            ->assertSee('/packing-list/category/general')
            ->assertSee('/packing-list/camera-checklist')
            ->assertDontSee('/packing-list/unpublished-list');
    }
}
