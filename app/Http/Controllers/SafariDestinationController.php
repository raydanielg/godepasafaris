<?php

namespace App\Http\Controllers;

use App\Models\SafariDestination;
use App\Models\SafariPackage;
use App\Support\SafariCircuits;
use Illuminate\Http\Request;

class SafariDestinationController extends Controller
{
    public function index(Request $request)
    {
        // The circuit config is the single source of truth for these route filters.
        $query = SafariDestination::active()->ordered()->with('activities');
        $activeRegion = $request->query()['region'] ?? null;
        $regionSlugs = is_string($activeRegion) ? SafariCircuits::destinationSlugs($activeRegion) : [];
        if ($regionSlugs) {
            $query->whereIn('slug', $regionSlugs);
        } else {
            $activeRegion = null;
        }

        $destinations = $query->get();
        $featured = SafariDestination::active()->featured()->with('activities')->first();

        $circuits = SafariCircuits::withDestinationImages(config('circuits', []));

        return view('pages.destinations.index', compact('destinations', 'featured', 'activeRegion', 'circuits'));
    }

    public function show($slug)
    {
        $destination = SafariDestination::active()
            ->where('slug', $slug)
            ->with('activities')
            ->firstOrFail();

        $relatedPackages = SafariPackage::where('is_active', true)
            ->where(function ($query) use ($destination) {
                $query->where('title', 'like', '%' . $destination->name . '%')
                    ->orWhere('summary', 'like', '%' . $destination->name . '%');
            })
            ->limit(3)
            ->get();

        $otherDestinations = SafariDestination::active()
            ->where('id', '!=', $destination->id)
            ->limit(4)
            ->get();

        return view('pages.destinations.show', compact('destination', 'relatedPackages', 'otherDestinations'));
    }
}
