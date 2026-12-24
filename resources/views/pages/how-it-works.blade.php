<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo', [
        'seoTitle' => 'How to Book a Tanzania Safari With Us',
        'seoDescription' => 'From first enquiry to your return flight: how we plan your Tanzania safari or Kilimanjaro climb, how payment works, and what happens at each stage.',
        'seoKeywords' => 'how to book Tanzania safari, safari booking process, plan a Tanzania trip',
    ])
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .step-number { width: 50px; height: 50px; background: #8b4513; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.5rem; margin-bottom: 1.5rem; }
        .text-earth { color: #8b4513; }
    </style>
</head>
<body class="bg-light">
    @include('partials.header')
    <div class="container py-5 mt-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold">How to Book Your Tanzania Safari</h1>
            <p class="text-muted">From choosing an itinerary to confirming your travel arrangements in four clear steps.</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-center">
                    <div class="step-number mx-auto">1</div>
                    <h4 class="fw-bold">Explore & Choose</h4>
                    <p class="text-muted small">Compare the number of safari days, locations, travel dates and accommodation options. <a href="{{ route('tours.all') }}">Explore itineraries</a>.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-center">
                    <div class="step-number mx-auto">2</div>
                    <h4 class="fw-bold">Send Inquiry</h4>
                    <p class="text-muted small">Send your approximate dates, total party size, arrival airport and budget range. Your inquiry is a request, not a booking confirmation.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-center">
                    <div class="step-number mx-auto">3</div>
                    <h4 class="fw-bold">Customize & Confirm</h4>
                    <p class="text-muted small">Review the written itinerary, available dates, US-dollar quote, inclusions, exclusions and cancellation conditions. Confirm only when you agree to the quoted terms.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-center">
                    <div class="step-number mx-auto">4</div>
                    <h4 class="fw-bold">Start Adventure</h4>
                    <p class="text-muted small">Confirm your pick-up details and emergency contacts, then prepare your travel documents and insurance. Check the <a href="{{ route('packing-list.index') }}">packing list</a>.</p>
                </div>
            </div>
        </div>
    </div>
    @include('partials.footer')
</body>
</html>
