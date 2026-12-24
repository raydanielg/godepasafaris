<?php

namespace App\Http\Controllers;

use App\Models\CulturalExperience;
use Illuminate\Support\Facades\Schema;

class CulturalController extends Controller
{
    public function index()
    {
        $experiences = collect();

        if (Schema::hasTable('cultural_experiences')) {
            $experiences = CulturalExperience::active()->ordered()->get();
        }

        $featured = $experiences->firstWhere('is_featured', true) ?? $experiences->first();

        return view('cultural.index', compact('experiences', 'featured'));
    }

    public function show(string $cultural)
    {
        abort_unless(Schema::hasTable('cultural_experiences'), 404);

        $experience = CulturalExperience::active()->where('slug', $cultural)->firstOrFail();
        $experience->load('reviews');
        // Conceal old demo feedback by exact name and text only. Real, approved reviews stay.
        $demoReviews = [
            'Sophie M.' => 'Unforgettable — the warriors welcomed us like family and the dancing was incredible.',
            'David R.' => 'A genuine, respectful cultural exchange. The beadwork workshop was a highlight for my kids.',
            'Lukas B.' => 'The most authentic experience of our whole safari. Humbling and fascinating.',
            'Elena P.' => 'Watching them forge arrowheads by hand was amazing. Beautiful jewellery too.',
            'Grace W.' => 'Roasting our own coffee and exploring the caves was such a fun, tasty day out.',
            'Marco T.' => 'A relaxed, genuine village visit on the way to the Serengeti. Lovely people.',
            'Anna K.' => 'The snake dance and drumming were mesmerising. A side of Tanzania few tourists see.',
            'James O.' => 'Bought a carving straight from the artist. Incredible skill and warm hospitality.',
            'Fatima S.' => 'Moving and educational. A meaningful stop that pairs perfectly with Zanzibar.',
        ];
        $experience->setRelation('reviews', $experience->reviews->reject(
            fn ($review) => isset($demoReviews[$review->name])
                && str_replace(["\u{2014}", "\u{2013}"], '-', $demoReviews[$review->name])
                    === str_replace(["\u{2014}", "\u{2013}"], '-', $review->comment)
        )->values());

        $related = CulturalExperience::active()
            ->where('id', '!=', $experience->id)
            ->ordered()
            ->take(3)
            ->get();

        return view('cultural.show', compact('experience', 'related'));
    }
}
