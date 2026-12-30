<?php

namespace Tests\Feature;

use App\Models\ZanzibarActivity;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ZanzibarExperienceContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_culture_and_marine_descriptions_are_visible_and_escaped(): void
    {
        ZanzibarActivity::create([
            'category' => 'culture', 'title' => 'Culture Test Experience',
            'description' => 'A local host shares Swahili cooking traditions.',
            'icon' => 'fa-utensils', 'is_active' => true,
        ]);
        ZanzibarActivity::create([
            'category' => 'marine', 'title' => 'Marine Test Experience',
            'description' => 'Observe reef fish safely. <script>bad()</script>',
            'icon' => 'fa-mask', 'is_active' => true,
        ]);
        ZanzibarActivity::create([
            'category' => 'marine', 'title' => 'Inactive Hidden Experience',
            'description' => 'This content must not be rendered.', 'is_active' => false,
        ]);
        $this->get('/zanzibar')->assertOk()
            ->assertSee('Culture Test Experience')
            ->assertSee('A local host shares Swahili cooking traditions.')
            ->assertSee('Marine Test Experience')
            ->assertSee('Observe reef fish safely.')
            ->assertSee('&lt;script&gt;bad()&lt;/script&gt;', false)
            ->assertDontSee('<script>bad()</script>', false)
            ->assertDontSee('Inactive Hidden Experience')
            ->assertDontSee('This content must not be rendered.')
            ->assertSee('Zanzibar')
            ->assertSee('Request a quote');
    }

    public function test_empty_description_and_config_fallback_do_not_break_page(): void
    {
        ZanzibarActivity::create([
            'category' => 'culture', 'title' => 'Culture Without Description',
            'description' => null, 'icon' => 'fa-users', 'is_active' => true,
        ]);
        $this->get('/zanzibar')->assertOk()
            ->assertSee('Culture Without Description')
            ->assertSee('Snorkelling')
            ->assertSee('Request a quote');
    }

    public function test_admin_images_are_rendered_with_lazy_loading_and_consistent_hero_metadata(): void
    {
        SiteSetting::set('bg_zanzibar', 'uploads/backgrounds/test-zanzibar-hero.jpg', 'backgrounds');
        foreach ([
            ['culture', 'Carved Door', 'culture-photo.jpg'],
            ['marine', 'Reef Tour', 'marine-photo.jpg'],
            ['packages', 'Beach Holiday', 'package-photo.jpg'],
        ] as [$category, $title, $image]) {
            ZanzibarActivity::create([
                'category' => $category, 'title' => $title,
                'description' => 'Destination-specific description.',
                'image' => 'uploads/zanzibar/' . $image, 'icon' => 'fa-camera',
                'is_active' => true,
            ]);
        }
        $html = $this->get('/zanzibar')->assertOk()->getContent();
        foreach (['uploads/backgrounds/test-zanzibar-hero.jpg', 'Do I need inbound travel insurance for Tanzania and Zanzibar?', 'insurance certificate and QR code', 'Request a quote'] as $snippet) {
            $this->assertTrue(str_contains($html, $snippet), 'Missing: ' . $snippet);
        }
        foreach (['Carved Door' => 'culture-photo.jpg', 'Reef Tour' => 'marine-photo.jpg', 'Beach Holiday' => 'package-photo.jpg'] as $title => $image) {
            $this->assertSame(1, preg_match('~<img[^>]+src="[^"]+/uploads/zanzibar/' . preg_quote($image, '~') . '"[^>]+alt="' . $title . '"[^>]+loading="lazy"~', $html), 'Missing image: ' . $title);
        }
        $this->assertSame(1, preg_match('~property="og:image" content="[^"]+/uploads/backgrounds/test-zanzibar-hero\.jpg"~', $html), 'Missing administered OG image.');
        $this->assertSame(1, preg_match('~"@type":"TouristDestination"[^}]+?"image":"[^"]+/uploads/backgrounds/test-zanzibar-hero\.jpg"~', $html), 'Missing administered schema image.');
        $this->assertSame(1, preg_match('~background:linear-gradient[^;]+?/uploads/backgrounds/test-zanzibar-hero\.jpg~', $html), 'Missing administered CSS hero.');
    }
}
