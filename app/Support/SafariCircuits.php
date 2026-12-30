<?php

namespace App\Support;

use App\Models\SafariDestination;

class SafariCircuits
{
    /** Explicit CMS slugs keep the circuit cards and destination filters consistent. */
    public static function destinationSlugs(string $region): array
    {
        $circuit = collect(config('circuits', []))->firstWhere('region', $region);

        return collect($circuit['places'] ?? [])->pluck('destination_slug')->filter()->unique()->values()->all();
    }

    /** Resolve only actual admin-managed photos. Never use the remote illustrative fallback. */
    public static function withDestinationImages(array $circuits): array
    {
        $slugs = collect($circuits)->flatMap(fn ($circuit) => collect($circuit['places'])->pluck('destination_slug')->push($circuit['hero_slug']))->filter()->unique();
        $destinations = SafariDestination::active()->whereIn('slug', $slugs)->get()->keyBy('slug');

        foreach ($circuits as &$circuit) {
            $hero = $destinations->get($circuit['hero_slug']);
            $circuit['hero'] = $hero && $hero->featured_image ? $hero->hero_display_image : null;
            $circuit['hero_alt'] = $hero ? $hero->name : $circuit['name'];

            foreach ($circuit['places'] as &$place) {
                $destination = $destinations->get($place['destination_slug']);
                $place['destination'] = $destination;
                // Rubondo's current featured photo is byte-identical to Gombe's.
                // Omit that exact known duplicate until an authentic replacement is uploaded.
                $place['image'] = $destination && $destination->featured_image
                    && $destination->featured_image !== ($place['reject_image'] ?? null)
                    ? $destination->display_image : null;
            }
            unset($place);
        }
        unset($circuit);

        return $circuits;
    }
}
