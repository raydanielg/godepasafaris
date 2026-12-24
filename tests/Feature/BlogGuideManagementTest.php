<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\DiscoverArushaGuide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogGuideManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guide_editor_is_admin_only_and_allows_photo_and_itinerary_updates(): void
    {
        Storage::fake('public');
        $url = route('admin.posts.guide.edit');
        $this->get($url)->assertRedirect(route('login'));
        $this->put(route('admin.posts.guide.update'), ['text' => ['hero_title' => 'No']])->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => 'user']))->get($url)->assertForbidden();
        $this->put(route('admin.posts.guide.update'), ['text' => ['hero_title' => 'No']])->assertForbidden();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.posts'))->assertOk()->assertSee('Edit Discover Arusha');
        $this->get($url)->assertOk()
            ->assertSee('Edit Discover Arusha')
            ->assertSee('name="photos[blog_hero]"', false)
            ->assertSee('name="photos[hero_art]"', false)
            ->assertSee('name="photos[waterfall]"', false)
            ->assertSee('name="photos[gallery_3]"', false)
            ->assertSee('name="text[plan_city_step_0_body]"', false);

        $this->put(route('admin.posts.guide.update'), [
            'text' => [
                'hero_title' => 'A new Arusha guide',
                'hero_lead' => 'Try our freshly revised city experience.',
                'feature_summary' => 'See the updated local guide.',
                'plan_city_name' => 'Arusha city discovery',
                'plan_city_step_0_body' => 'Meet the guide at your hotel.',
                'intro_heading_1' => '<script>alert(123)</script>',
            ],
            'photos' => [
                'blog_hero' => UploadedFile::fake()->image('blog-hero.jpg', 640, 480),
                'featured' => UploadedFile::fake()->image('feature.jpg', 640, 480),
                'hero_art' => UploadedFile::fake()->image('hero.png', 640, 480),
                'waterfall' => UploadedFile::fake()->image('waterfall.jpg', 640, 480),
            ],
            'alt' => [
                'featured' => 'A revised featured photo',
                'waterfall' => 'A forest waterfall photo',
            ],
        ])->assertRedirect($url)->assertSessionHas('success');

        $guide = DiscoverArushaGuide::load();
        $blogHero = $guide->imagePath('blog_hero');
        $path = $guide->imagePath('featured');
        $hero = $guide->imagePath('hero_art');
        $waterfall = $guide->imagePath('waterfall');
        foreach ([$blogHero, $path, $hero, $waterfall] as $photo) {
            $this->assertStringStartsWith('blog/media/', $photo);
            Storage::disk('public')->assertExists('blog-photos/'.basename($photo));
            $media = $this->get('/'.$photo)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
            $this->assertNotEmpty($media->streamedContent());
        }

        $this->get('/blog/discover-arusha')->assertOk()
            ->assertSee('A new Arusha guide')
            ->assertSee('Try our freshly revised city experience.')
            ->assertSee(asset($hero), false)
            ->assertSee(asset($waterfall), false)
            ->assertSee('alt="A forest waterfall photo"', false)
            ->assertSee('Arusha city discovery', false)
            ->assertSee('Meet the guide at your hotel.', false)
            ->assertDontSee('<script>alert(123)</script>', false)
            ->assertSee('not a confirmed visitor attraction');
        $this->get('/blog')->assertOk()->assertSee('See the updated local guide.')->assertSee(asset($path), false)->assertSee(asset($blogHero), false);

        // Original photo restoration is safe; old uploads remain in storage.
        $this->put(route('admin.posts.guide.update'), ['reset' => ['waterfall' => 1]])->assertRedirect($url);
        $guide = DiscoverArushaGuide::load();
        $this->assertSame('discovery/arusha/assets/waterfalls.webp', $guide->imagePath('waterfall'));
        $this->assertSame($hero, $guide->imagePath('hero_art'));
        Storage::disk('public')->assertExists('blog-photos/'.basename($waterfall));
    }

    public function test_guide_rejects_unknown_fields_and_non_images_without_changing_settings(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->from(route('admin.posts.guide.edit'))->put(route('admin.posts.guide.update'), [
            'photos' => ['featured' => UploadedFile::fake()->create('bad.svg', 30, 'image/svg+xml')],
            'text' => ['unexpected' => 'No'],
        ])->assertRedirect(route('admin.posts.guide.edit'))->assertSessionHasErrors(['photos.featured', 'text']);
        $this->assertDatabaseMissing('site_settings', ['key' => DiscoverArushaGuide::SETTING_KEY]);
        $this->assertSame([], Storage::disk('public')->allFiles('blog-photos'));
        $this->get('/blog/media/../../.env')->assertNotFound();
    }

    public function test_ordinary_posts_keep_slug_and_replace_cover_and_inline_photos(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.posts.create'))->assertOk();
        $post = [
            'title' => 'Authentic safari blog',
            'summary' => 'Real local experiences.',
            'content' => '<p>Real safari stories.</p>',
            'category' => 'Local Experiences',
            'image' => UploadedFile::fake()->image('first.jpg', 640, 480),
        ];
        $this->post(route('admin.posts.store'), $post)->assertRedirect(route('admin.posts'));
        $created = Post::where('slug', 'authentic-safari-blog')->firstOrFail();
        $originalImage = $created->image;
        Storage::disk('public')->assertExists('blog-photos/'.basename($originalImage));
        $this->get(route('admin.posts.edit', $created))->assertOk()->assertSee(asset($originalImage), false);

        $inline = $this->post(route('admin.posts.image.upload'), ['file' => UploadedFile::fake()->image('inline.jpg', 640, 480)])
            ->assertOk()->json('location');
        $this->assertStringStartsWith('/blog/media/', $inline);

        $this->put(route('admin.posts.update', $created), [
            'title' => 'Updated safari article',
            'summary' => 'New summary.',
            'content' => '<p>Updated story.</p><img src="'.$inline.'" alt="Actual photo"><script>alert(1)</script><img src="javascript:alert(2)" onerror="alert(3)">',
            'category' => 'Safari',
            'image' => UploadedFile::fake()->image('replacement.png', 640, 480),
            'slug' => 'injected-slug',
            'views' => 9999,
        ])->assertRedirect(route('admin.posts'));
        $created->refresh();
        $this->assertSame('authentic-safari-blog', $created->slug);
        $this->assertNotSame($originalImage, $created->image);
        $this->assertSame(0, (int) $created->views);
        $this->get('/blog/authentic-safari-blog')->assertOk()
            ->assertSee('Updated safari article')
            ->assertSee(asset($created->image), false)
            ->assertSee($inline, false)
            ->assertDontSee('javascript:alert(2)', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('onerror="alert(3)"', false);

        $newImage = $created->image;
        $this->put(route('admin.posts.update', $created), [
            'title' => $created->title, 'summary' => $created->summary, 'content' => $created->content, 'category' => $created->category,
        ])->assertRedirect(route('admin.posts'));
        $this->assertSame($newImage, $created->fresh()->image);

        $this->post(route('admin.posts.store'), [
            'title' => 'No photo yet', 'summary' => 'Editorial article', 'content' => 'Plain words', 'category' => 'Safari',
        ])->assertRedirect(route('admin.posts'));
        $this->get('/blog/no-photo-yet')->assertOk()->assertSee('Plain words');
        $this->get('/blog')->assertOk()->assertSee('No photo yet');

        $this->post(route('admin.posts.store'), [
            'title' => 'Discover Arusha', 'summary' => 'Reserved', 'content' => 'Reserved', 'category' => 'Safari',
        ])->assertSessionHasErrors('title');
    }
}
