<?php

namespace Tests\Feature;

use App\Models\SafariDestination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SafariCircuitUpgradeTest extends TestCase
{
    use RefreshDatabase;

    private function createDestination(string $slug, ?string $photo = null, bool $active = true): SafariDestination
    {
        return SafariDestination::updateOrCreate(['slug' => $slug], [
            'name' => ucwords(str_replace('-', ' ', $slug)),
            'slug' => $slug, 'description' => 'Test destination description.',
            'short_description' => 'Test destination summary.',
            'featured_image' => $photo, 'is_active' => $active,
        ]);
    }

    private function seedMatchedDestinations(): void
    {
        // Some migrations seed parks not yet active on the public site.
        // Match the current 17 live destinations in this test-only database.
        SafariDestination::query()->update(['is_active' => false]);
        foreach ([
            'serengeti-national-park', 'ngorongoro-crater', 'tarangire-national-park',
            'lake-manyara', 'arusha-national-park', 'mount-kilimanjaro-national-park',
            'mkomazi-national-park', 'nyerere-national-park', 'ruaha-national-park',
            'mikumi-national-park', 'selous-game-reserve', 'saadani-national-park',
            'zanzibar', 'mahale-mountains-national-park', 'gombe-stream-national-park',
            'katavi-national-park', 'rubondo-island-national-park',
        ] as $slug) {
            $this->createDestination($slug, 'safari-destinations/' . $slug . '.jpg');
        }
    }

    private function cardLinks(string $html): array
    {
        preg_match_all('~<a href="[^"]+/destinations/([^"?#]+)" class="btn btn-sm rounded-pill px-3 text-white fw-bold"~', $html, $matches);
        return $matches[1];
    }

    public function test_all_circuits_have_unique_metadata_photos_faqs_and_correct_destination_links(): void
    {
        $this->seedMatchedDestinations();
        $expected = [
            'northern' => ['serengeti-national-park','ngorongoro-crater','tarangire-national-park','lake-manyara','arusha-national-park','mount-kilimanjaro-national-park','mkomazi-national-park'],
            'southern' => ['nyerere-national-park','ruaha-national-park','mikumi-national-park','selous-game-reserve'],
            'eastern' => ['saadani-national-park','zanzibar'],
            'western' => ['mahale-mountains-national-park','gombe-stream-national-park','katavi-national-park','rubondo-island-national-park'],
        ];
        $titles = [];
        foreach ($expected as $circuit => $slugs) {
            $html = $this->get('/safari-circuits/' . $circuit)->assertOk()->getContent();
            $this->assertSame($slugs, $this->cardLinks($html), 'Wrong destination card links: ' . $circuit);
            $this->assertSame(count($slugs), substr_count($html, 'class="circuit-place-photo"'));
            $this->assertSame(1, preg_match('~<meta property="og:image" content="[^"]+/storage/safari-destinations/[^"]+\\.jpg">~', $html));
            $this->assertSame(1, preg_match('~<link rel="canonical" href="[^"]+/safari-circuits/' . $circuit . '">~', $html));
            $this->assertSame(1, preg_match('~<title>([^<]+)</title>~', $html, $title));
            $titles[] = $title[1];
            $this->assertStringContainsString('"@type":"FAQPage"', $html);
            $this->assertStringContainsString('id="circuit-faq"', $html);
            $this->assertStringContainsString('From the United States', $html);
            $this->assertSame(1, preg_match_all('~<h1\\b~i', $html));
        }
        $this->assertCount(4, array_unique($titles));
        $this->get('/safari-circuits/unknown')->assertNotFound();
        $hub = $this->get('/safari-circuits')->assertOk()->getContent();
        $this->assertSame(4, substr_count($hub, 'class="circuit-tile card'));
        $sitemap = $this->get('/sitemap.xml')->assertOk()->getContent();
        foreach (array_keys($expected) as $circuit) {
            $this->assertStringContainsString('/safari-circuits/' . $circuit, $hub);
            $this->assertStringContainsString('/safari-circuits/' . $circuit, $sitemap);
        }
    }

    public function test_region_filters_follow_the_same_explicit_routes(): void
    {
        $this->seedMatchedDestinations();
        $this->createDestination('unrelated-selous-test');
        $this->createDestination('bagamoyo', null, false);
        foreach (['north'=>7,'south'=>4,'east'=>2,'west'=>4] as $region=>$count) {
            $response = $this->get('/destinations?region='.$region)->assertOk();
            $response->assertViewHas('activeRegion', $region);
            $destinations = $response->viewData('destinations');
            $this->assertCount($count, $destinations);
            $this->assertFalse($destinations->contains('slug', 'unrelated-selous-test'));
            $this->assertFalse($destinations->contains('slug', 'bagamoyo'));
            if ($region === 'south') {
                $this->assertTrue($destinations->contains('slug','nyerere-national-park'));
                $this->assertFalse($destinations->contains('slug','saadani-national-park'));
            }
            if ($region === 'east') {
                $this->assertTrue($destinations->contains('slug','saadani-national-park'));
                $this->assertTrue($destinations->contains('slug','zanzibar'));
            }
        }
        $this->get('/destinations?region[]=north')->assertOk()->assertViewHas('activeRegion', null);
        $this->createDestination('udzungwa-mountains-national-park');
        $response = $this->get('/destinations?region=south')->assertOk();
        $this->assertTrue($response->viewData('destinations')->contains('slug', 'udzungwa-mountains-national-park'));
    }

    public function test_missing_inactive_and_known_duplicate_photos_are_not_replaced_with_unverified_stock(): void
    {
        $this->createDestination('gombe-stream-national-park', 'safari-destinations/gombe.jpg');
        $this->createDestination('mahale-mountains-national-park', null);
        $this->createDestination('katavi-national-park', 'safari-destinations/inactive-katavi.jpg', false);
        $rubondo = $this->createDestination('rubondo-island-national-park', 'safari-destinations/1QZLt9zFCR3iPiiEJ4CPF7TVNPraW6L5BlbCy4oJ.jpg');
        $html = $this->get('/safari-circuits/western')->assertOk()->getContent();
        $this->assertSame(['mahale-mountains-national-park','gombe-stream-national-park','rubondo-island-national-park'], $this->cardLinks($html));
        $this->assertSame(1, substr_count($html,'class="circuit-place-photo"'));
        $this->assertSame(0, preg_match('~class="circuit-place-photo"[^>]+inactive-katavi\.jpg~', $html));
        $this->assertSame(0, preg_match('~class="circuit-place-photo"[^>]+1QZLt9zFCR3iPiiEJ4CPF7TVNPraW6L5BlbCy4oJ\.jpg~', $html));
        $this->assertTrue(str_contains($html, 'property="og:image" content="'.asset('images/logo/logo.png').'"'), 'Missing default OG image');

        $rubondo->update(['featured_image' => 'safari-destinations/new-authentic-rubondo.jpg']);
        $html = $this->get('/safari-circuits/western')->assertOk()->getContent();
        $this->assertSame(2, substr_count($html,'class="circuit-place-photo"'));
        $this->assertSame(1, preg_match('~class="circuit-place-photo"[^>]+new-authentic-rubondo\.jpg~', $html));
    }
}
