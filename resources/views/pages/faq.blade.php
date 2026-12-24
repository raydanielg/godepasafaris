<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo', [
        'seoTitle' => 'Tanzania Safari FAQs | Costs, Visas & Best Time',
        'seoDescription' => 'Answers to common Tanzania safari questions: what a safari costs, when to travel, visas and vaccinations, what to pack, and how booking with us works.',
        'seoKeywords' => 'Tanzania safari FAQ, Tanzania safari questions, Tanzania visa, safari cost',
    ])
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .bg-earth { background-color: #8b4513 !important; }
        .text-earth { color: #8b4513 !important; }
        .accordion-button:not(.collapsed) { background-color: #fdf5e6; color: #8b4513; }
        .accordion-button:focus { border-color: #8b4513; box-shadow: 0 0 0 0.25rem rgba(139, 69, 19, 0.1); }
    </style>
</head>
<body class="bg-light">
    @include('partials.header')
    <div class="container py-5 mt-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold">Tanzania Safari & Kilimanjaro FAQs</h1>
            <p class="text-muted">Practical answers for travelers planning Tanzania wildlife safaris, Kilimanjaro climbs and Zanzibar vacations.</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <!-- Kilimanjaro -->
                    <div class="mb-4">
                        <h3 class="fw-bold mb-3 text-earth"><i class="fas fa-mountain me-2"></i> Kilimanjaro Treks</h3>
                        <div class="accordion-item border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#kili1">
                                    When is the best time to climb Kilimanjaro?
                                </button>
                            </h2>
                            <div id="kili1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    January to March and June to October are often chosen for climbing, but conditions vary by elevation. Compare routes and acclimatization options using our <a href="{{ route('kilimanjaro') }}">Kilimanjaro Trail Atlas</a>.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Safari -->
                    <div class="mb-4">
                        <h3 class="fw-bold mb-3 text-earth"><i class="fas fa-paw me-2"></i> Safari Tours</h3>
                        <div class="accordion-item border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#safari1">
                                    Which parks should I visit for a 5-day safari?
                                </button>
                            </h2>
                            <div id="safari1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Tarangire, the Ngorongoro Crater and the Serengeti are popular northern destinations. Decide how much time you want in each park rather than rushing between all three. Compare <a href="{{ route('safari') }}">wildlife itineraries</a> and ask about travel time.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h3 class="fw-bold mb-3 text-earth">Planning a Tanzania vacation</h3>
                        @foreach([
                            ['How much does a Tanzania safari cost?', 'The quote depends on the dates, number of guests, route, park fees, lodging, meals and vehicle. Ask for an itemized US-dollar quote and check which flights, activities, tips and insurance are included or excluded.'],
                            ['How long should I plan for a safari from the United States?', 'Separate international travel and arrival time from the number of days on safari. Five to seven safari days can form a northern trip; extra nights allow time for Zanzibar, Arusha or a longer Serengeti stay.'],
                            ['When is the best time to see the Great Migration?', 'The herds move through the Serengeti ecosystem throughout the year. Ask about seasonal movement and where you hope to visit. Rainfall changes the pattern, and no crossing or specific wildlife sighting can be guaranteed.'],
                            ['Can we choose a private safari or add Zanzibar?', 'Yes, explore private itineraries and ask about different lodging tiers. If combining wildlife with Zanzibar, confirm the domestic flight or transfer, beach accommodation and inclusions as part of your quote.'],
                            ['Which airport should I fly into?', 'Kilimanjaro International Airport (JRO) is a gateway to Arusha and Moshi; Arusha Airport (ARK) handles domestic connections. Confirm the airport and pickup in your written plan before buying flights.'],
                        ] as $i => [$question, $answer])
                        <section class="accordion-item border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                            <h2 class="accordion-header"><button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#planfaq{{ $i }}" aria-expanded="false" aria-controls="planfaq{{ $i }}">{{ $question }}</button></h2>
                            <div id="planfaq{{ $i }}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body text-muted">{{ $answer }}</div></div>
                        </section>
                        @endforeach
                        <section class="bg-white rounded-4 p-4 shadow-sm mb-3">
                            <h2 class="h5 fw-bold">Do US travelers need a Tanzania visa?</h2>
                            <p>Yes. The Tanzania Immigration Department currently specifies a multiple-entry visa for US passport holders visiting as tourists. Verify the latest requirements through the <a href="https://visa.immigration.go.tz/guidelines">official Tanzania visa guidance</a> before traveling.</p>
                            <h2 class="h5 fw-bold">What about health advice and travel insurance?</h2>
                            <p>Arrange travel-health advice with your clinician before departure. See <a href="https://wwwnc.cdc.gov/travel/destinations/traveler/none/tanzania">CDC's latest Tanzania traveler guidance</a> and <a href="https://travel.state.gov/en/international-travel/travel-advisories/tanzania.html">current US travel advice</a>. Check insurance for your intended activities and any destination-specific entry insurance requirements.</p>
                            <h2 class="h5 fw-bold">How do I confirm a booking?</h2>
                            <p class="mb-0">An inquiry is a request for availability and a quote, not a confirmed reservation. Review the <a href="{{ route('how.works') }}">booking steps</a>, written itinerary and payment terms before confirming.</p>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('partials.footer')
</body>
</html>
