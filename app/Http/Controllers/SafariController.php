<?php

namespace App\Http\Controllers;

use App\Models\SafariPackage;
use App\Models\KilimanjaroPackage;
use App\Http\Controllers\Concerns\PreventsSpam;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class SafariController extends Controller
{
    use PreventsSpam;

    public function index()
    {
        $packages = SafariPackage::where('is_active', true)->latest()->get();
        
        // Fetch all tour titles for the inquiry modal
        $safariTours = \App\Models\SafariPackage::where('is_active', true)->select('id', 'title')->get();
        $kiliTours = \App\Models\KilimanjaroPackage::select('id', 'title')->get();
        $allTourOptions = $safariTours->concat($kiliTours);
        
        return view('safari.index', compact('packages', 'allTourOptions'));
    }

    public function destinations()
    {
        $destinations = \App\Models\Destination::latest()->get();
        $categories = ['All', 'National Parks', 'Islands', 'Cultural Sites', 'Mountains'];
        
        // Fetch all tour titles for the inquiry modal
        $safariTours = \App\Models\SafariPackage::where('is_active', true)->select('id', 'title')->get();
        $kiliTours = \App\Models\KilimanjaroPackage::select('id', 'title')->get();
        $allTourOptions = $safariTours->concat($kiliTours);

        return view('destinations.index', compact('destinations', 'categories', 'allTourOptions'));
    }

    public function destinationShow($slug)
    {
        $destination = \App\Models\Destination::where('slug', $slug)->firstOrFail();
        
        // Fetch all tour titles for the inquiry modal
        $safariTours = \App\Models\SafariPackage::where('is_active', true)->select('id', 'title')->get();
        $kiliTours = \App\Models\KilimanjaroPackage::select('id', 'title')->get();
        $allTourOptions = $safariTours->concat($kiliTours);

        // Fetch related tours (e.g., packages mentioned in destination or just some recent ones)
        $relatedTours = \App\Models\SafariPackage::where('is_active', true)->latest()->take(2)->get();

        return view('destinations.show', compact('destination', 'allTourOptions', 'relatedTours'));
    }

    public function show($slug)
    {
        $package = SafariPackage::where('slug', $slug)->firstOrFail();
        $relatedPackages = SafariPackage::where('is_active', true)->where('id', '!=', $package->id)->limit(3)->get();
        return view('safari.show', compact('package', 'relatedPackages'));
    }

    public function enquire(Request $request, $id)
    {
        if ($this->isSpamSubmission($request)) {
            $this->logSpamAttempt($request, 'honeypot');

            return $this->bookingReceived($request, 'Thank you! Your inquiry has been received.');
        }

        if ($failure = $this->bookingTimingFailure($request)) {
            return $failure;
        }

        $package = SafariPackage::where('is_active', true)->findOrFail($id);

        return $this->packageInquiry($request, $package, true);
    }

    public function storeBooking(Request $request)
    {
        if ($this->isSpamSubmission($request)) {
            $this->logSpamAttempt($request, 'honeypot');

            return $this->bookingReceived($request, 'Thank you! Your inquiry has been received.');
        }

        if ($failure = $this->bookingTimingFailure($request)) {
            return $failure;
        }

        $this->normalizeBookingText($request);
        $validator = Validator::make($request->all(), [
            'name'                => 'required|string|min:2|max:255',
            'email'               => 'required|email|max:255',
            'phone_country_code'  => 'required|string|regex:/^\+[1-9][0-9]{0,3}$/',
            'phone'               => 'required|string|regex:/^[0-9]{6,14}$/',
            'tour_id'             => 'nullable|integer|min:1',
            'tour_name'           => 'nullable|string|max:255',
            'travel_date'         => 'required|date_format:Y-m-d|after_or_equal:today|before:'.now()->addYears(3)->toDateString(),
            'travelers'           => ['required', Rule::in(array_merge(range(1, 10), ['11+']))],
            'accommodation'       => ['nullable', Rule::in(['luxury', 'mid_range', 'budget'])],
            'message'             => 'nullable|string|max:2000',
        ], [
            'phone_country_code.regex' => 'Please select a valid country code.',
            'phone.regex' => 'Please enter a valid phone number (digits only).',
        ]);

        $validator->after(function ($validator) use ($request) {
            if (!$validator->errors()->has('phone') && !$validator->errors()->has('phone_country_code') && strlen($request->input('phone_country_code').$request->input('phone')) > 16) {
                $validator->errors()->add('phone', 'Please enter a valid phone number, including the country code.');
            }

            if ($validator->errors()->isNotEmpty() || !$request->filled('tour_id')) {
                return;
            }

            // Safari and Kilimanjaro IDs can overlap, so verify the selected
            // package title along with its ID instead of trusting hidden text.
            $packages = collect([
                SafariPackage::where('is_active', true)->find($request->input('tour_id')),
                KilimanjaroPackage::find($request->input('tour_id')),
            ])->filter();

            $tourName = $request->input('tour_name');
            $matching = $tourName ? $packages->where('title', $tourName) : $packages;
            if ($matching->count() !== 1) {
                $validator->errors()->add('tour_id', 'Please choose a valid tour, or use General Inquiry.');
            }
        });

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please check your input and try again.',
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();
        $validated['phone'] = $validated['phone_country_code'].$validated['phone'];
        unset($validated['phone_country_code']);

        if (!empty($validated['tour_id']) && empty($validated['tour_name'])) {
            $package = SafariPackage::where('is_active', true)->find($validated['tour_id']) ?? KilimanjaroPackage::find($validated['tour_id']);
            $validated['tour_name'] = $package->title;
        }

        $details = array_merge($validated, ['package' => $validated['tour_name'] ?? 'General Inquiry']);
        return $this->saveWebBooking($request, $validated, $details, 'Thank you! Your inquiry has been received. We will contact you shortly.');
    }
}
