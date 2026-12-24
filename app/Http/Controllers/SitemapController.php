<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SafariPackage;
use App\Models\KilimanjaroPackage;
use App\Models\SafariDestination;
use App\Models\CulturalExperience;
use App\Models\Post;
use App\Models\PackingList;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    public function index()
    {
        $safaris = SafariPackage::where('is_active', true)->get();
        // Static planning routes and legacy aliases win over the package slug.
        // Sitemap entries must be canonical final pages, never a redirect or
        // a duplicate of an existing static page.
        $kilis = KilimanjaroPackage::whereNotIn('slug', [
            'why-us', 'private-tours', 'group-departures', 'routes',
            'packing-list', 'articles', 'other-mountains', 'pricing', 'group',
            'calculator', 'success-calculator',
        ])->get();
        $posts = Post::whereNotIn('slug', [
            'the-big-five-tanzanias-iconic-wildlife',
            'the-great-migration-natures-greatest-show',
        ])->get();
        $routes = array_keys(config('kilimanjaro'));

        // Safari circuits are config-driven (keyed by slug).
        $circuits = array_keys(config('circuits', []));

        // Safari styles that have real routes.
        $styles = ['private', 'budget', 'photographic', 'cultural', 'walking', 'luxury'];

        // Dynamic destinations (stable table).
        $destinations = SafariDestination::query()
            ->when(method_exists(SafariDestination::class, 'scopeActive'), fn ($q) => $q->active())
            ->where('slug', '!=', 'ngorongoro') // Reserved 301 to ngorongoro-crater.
            ->get();

        // Cultural experiences — guard the query in case the table hasn't been
        // migrated on this server yet, so the sitemap never 500s.
        $cultural = collect();
        if (Schema::hasTable('cultural_experiences')) {
            $cultural = CulturalExperience::query()
                ->when(method_exists(CulturalExperience::class, 'scopeActive'), fn ($q) => $q->active())
                ->get();
        }

        $packingLists = Schema::hasTable('packing_lists') ? PackingList::active()->get() : collect();
        $packingCategories = collect(['safari', 'kilimanjaro', 'general'])->merge($packingLists->pluck('category'))->filter()->unique()->values();

        return Response::view('sitemap', [
            'safaris' => $safaris,
            'kilis' => $kilis,
            'posts' => $posts,
            'routes' => $routes,
            'circuits' => $circuits,
            'styles' => $styles,
            'destinations' => $destinations,
            'cultural' => $cultural,
            'packingLists' => $packingLists,
            'packingCategories' => $packingCategories,
        ])->header('Content-Type', 'text/xml');
    }
}
