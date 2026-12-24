<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SafariPackage;
use App\Models\KilimanjaroPackage;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\ImpactStat;
use App\Models\ImpactStory;
use App\Models\ImpactGallery;
use App\Models\ImpactTimeline;
use App\Models\ImpactPartner;

class WelcomeController extends Controller
{
    public function index()
    {
        $packages = SafariPackage::where('is_active', true)->latest()->take(3)->get();
        $posts = Post::latest()->take(3)->get();
        $destinations = \App\Models\Destination::latest()->get();
        
        // Fetch all tour titles for the inquiry modal
        $safariTours = SafariPackage::where('is_active', true)->select('id', 'title')->get();
        $kiliTours = KilimanjaroPackage::select('id', 'title')->get();
        $allTourOptions = $safariTours->concat($kiliTours);

        // Real, consent-given testimonials entered by staff in the admin panel.
        // This used to be a hardcoded list of invented reviewers illustrated with
        // AI-generated faces from i.pravatar.cc. If none exist yet the views simply
        // render nothing, which is the correct state until real ones are collected.
        $testimonials = Testimonial::published();

        return view('welcome', compact('packages', 'posts', 'allTourOptions', 'testimonials'));
    }

    public function allTours()
    {
        $safaris = SafariPackage::where('is_active', true)->latest()->get();
        $kilimanjaros = KilimanjaroPackage::latest()->get();
        $tours = $safaris->concat($kilimanjaros);
        
        // Define filters for the sidebar
        $filters = [
            'starting_from' => ['Arusha', 'Moshi', 'Zanzibar', 'Dar es Salaam'],
            'duration' => ['1-3 Days', '4-7 Days', '8-12 Days', '12+ Days'],
            'trip_type' => ['Private Safari', 'Group Join-in', 'Luxury Expedition', 'Budget Adventure'],
            'standard_level' => ['Luxury', 'Mid-range', 'Budget'],
            'specialized_tours' => ['Honeymoon', 'Family Friendly', 'Photographic', 'Bird Watching']
        ];
        
        // Fetch all tour titles for the inquiry modal
        $safariTours = SafariPackage::where('is_active', true)->select('id', 'title')->get();
        $kiliTours = KilimanjaroPackage::select('id', 'title')->get();
        $allTourOptions = $safariTours->concat($kiliTours);

        return view('tours.index', compact('safaris', 'kilimanjaros', 'tours', 'filters', 'allTourOptions'));
    }

    public function testimonials()
    {
        // Real, consent-given testimonials entered by staff in the admin panel.
        // This used to be a hardcoded list of invented reviewers illustrated with
        // AI-generated faces from i.pravatar.cc. If none exist yet the views simply
        // render nothing, which is the correct state until real ones are collected.
        $testimonials = Testimonial::published();
        return view('pages.testimonials', compact('testimonials'));
    }

    public function impact()
    {
        // Hide old demo records by matching the identifying title/label and
        // original detail; never delete CMS records or unrelated real material.
        $stats = $this->withoutDemo(ImpactStat::active()->get(), 'label', 'value', [
            'People Helped' => '12500', 'Children Educated' => '3200',
            'Women Empowered' => '850', 'Community Projects' => '45',
        ]);
        $stories = $this->withoutDemo(ImpactStory::active()->get(), 'title', 'quote', [
            "Neema's Journey to Education" => "Thanks to Go Deep Africa Safari, I received school supplies and now I'm top of my class. I want to become a doctor and help my community.",
            "Maria's Business Success" => "The micro-loan and training I received helped me start my tailoring business. Now I employ 3 other women and support my children's education.",
            "Juma's New Beginning" => 'From living on the streets to becoming a skilled carpenter. The rehabilitation center gave me hope and a future I never thought possible.',
        ]);
        $gallery = $this->withoutDemo(ImpactGallery::active()->get(), 'title', 'image', [
            'Education Support' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            "Children's Home Visit" => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            "Women's Cooperative" => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'School Supplies Distribution' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'Annual Community Day' => 'https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        ]);
        $timeline = $this->withoutDemo(ImpactTimeline::active()->get(), 'title', 'description', [
            'Foundation Established' => 'Started with a vision to give back to our community. First partnership with 3 orphanages in Arusha.',
            "Women's Empowerment Program" => 'Launched micro-finance initiative supporting 100+ women entrepreneurs in rural Tanzania.',
            'Street Children Rehabilitation' => 'Partnered with 5 rehabilitation centers, providing education and vocational training to 200+ street children.',
            '10,000 Lives Touched' => 'Milestone achievement: Over 10,000 people helped through our various programs across Tanzania.',
        ]);
        $partners = $this->withoutDemo(ImpactPartner::active()->get(), 'name', 'description', [
            'Arusha Orphanage Center' => 'Providing care and education to orphaned children in Arusha region.',
            "Tanzania Women's Alliance" => 'Empowering women through skills training and micro-finance.',
            'Street Kids Rehabilitation' => 'Rehabilitation and vocational training for street children.',
            'Education for All Initiative' => 'Ensuring every child has access to quality education.',
        ]);

        return view('pages.impact', compact('stats', 'stories', 'gallery', 'timeline', 'partners'));
    }

    private function withoutDemo($rows, string $identifier, string $detail, array $known)
    {
        return $rows->reject(fn ($row) => isset($known[$row->{$identifier}])
            && (string) $row->{$detail} === $known[$row->{$identifier}])->values();
    }
}
