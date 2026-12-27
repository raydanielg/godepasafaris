<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $isKiliUpload = static fn ($path) => is_string($path)
            && preg_match('~^images/kilimanjaro/[a-z0-9][a-z0-9_.-]*[.](?:jpe?g|png|gif|webp)$~iD', $path)
            && is_file(public_path($path));
        $seoTitle = 'Climb Kilimanjaro: 7 Routes, 3D Map & Trekking Tours';
        $seoDescription = 'Plan a Mount Kilimanjaro climb in Tanzania. Compare seven trekking routes, explore the interactive 3D map, and request a private or group itinerary.';
        $seoKeywords = 'climb Kilimanjaro, Kilimanjaro climbing routes, Kilimanjaro trekking tours, Kilimanjaro 3D map, Tanzania mountain climb';

        // Single source of truth for the visible FAQ AND the FAQPage schema.
        $kiliFaqs = [
            ['q' => 'How much does a Kilimanjaro climb cost?', 'a' => 'Your quote depends on the route, group size, dates and inclusions. Ask for a written USD quote with the itinerary, park fees, lodging, meals, guides, transfers and exclusions clearly identified.'],
            ['q' => 'How many days does it take to climb Kilimanjaro?', 'a' => 'Common trekking itineraries range from five to nine days depending on the route. Your total Tanzania trip also needs time for arrival, briefing, recovery and transfers. Choose the ascent profile with your guide.'],
            ['q' => 'Can a beginner climb Kilimanjaro?', 'a' => 'First-time trekkers should prepare for consecutive hiking days and compare itineraries with time to adjust to altitude. Ask us which routes suit your experience and how your guide monitors the group.'],
            ['q' => 'When is the best time to climb Kilimanjaro?', 'a' => 'The drier periods are usually June to September and December to early March. Weather can change at any elevation and no summit conditions are guaranteed.'],
            ['q' => 'How do I get to Kilimanjaro?', 'a' => 'Kilimanjaro International Airport (JRO) serves the region. Plan to arrive at JRO for a stay in Moshi or Arusha before the climb. Confirm your pre-trek hotel, pickup, trailhead transfer, and return transport.'],
        ];

        $kiliSchema = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => 'Mount Kilimanjaro Trekking Packages',
                'itemListElement' => collect($packages)->values()->map(fn ($pkg, $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'item' => [
                        '@type' => 'Product',
                        'name' => $pkg->title === config('kilimanjaro_package_editorial.'.$pkg->slug.'.original_title') ? config('kilimanjaro_package_editorial.'.$pkg->slug.'.title') : $pkg->title,
                        'url' => route('kilimanjaro.show', $pkg->slug),

                        // No Offer node for unpriced packages — "price": "0" in
                        // structured data is a data-quality problem at Google.
                    ] + ($isKiliUpload($pkg->image) ? ['image' => asset($pkg->image)] : []) + ($pkg->has_price ? ['offers' => ['@type' => 'Offer', 'price' => (string) (int) $pkg->price, 'priceCurrency' => 'USD']] : []),
                ])->all(),
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => collect($kiliFaqs)->map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                ])->all(),
            ],
        ];
        $seoSchema = json_encode($kiliSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp
    @include('partials.seo', [
        'seoTitle' => $seoTitle,
        'seoDescription' => $seoDescription,
        'seoKeywords' => $seoKeywords,
        'seoSchema' => $seoSchema,
    ])
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/kilimanjaro-story.css') }}">
    <script type="module" src="{{ asset('js/kilimanjaro-story.js') }}"></script>
</head>
<body>
    @include('partials.header')

    @include('kilimanjaro.story')

    <section class="py-5 bg-light">
        <div class="container py-4">
            <section class="kili-chapter bg-white p-4 p-md-5 rounded-4 shadow-sm mb-5" aria-labelledby="kili-terrain">
                <span class="kili-editorial-kicker">02 / Five landscapes</span><h2 class="kili-editorial-heading" id="kili-terrain">From foothills to the roof of Africa</h2>
                <p>Kilimanjaro grew from three volcanic centers: Shira, Mawenzi and Kibo. Uhuru Peak, on Kibo’s crater rim, reaches 5,895 meters (19,340 feet). The western plateau preserves the shape of the older Shira volcano, and the saddle between Kibo and Mawenzi opens onto high, exposed terrain.</p>
                <p class="mb-0">The approach changes with elevation. The five broad landscapes below vary by slope and season; a trek may cross more than one in a day.</p><ul class="kili-zone-list" aria-label="Kilimanjaro ecological zones"><li style="--zone:#8f8754"><strong>01 · Foothills</strong><span>Farms, villages and lower slopes</span></li><li style="--zone:#39744d"><strong>02 · Rainforest</strong><span>Shaded forest, moss and streams</span></li><li style="--zone:#76895a"><strong>03 · Heath &amp; moorland</strong><span>Open ridges and distinctive plants</span></li><li style="--zone:#a58870"><strong>04 · Alpine desert</strong><span>Exposed rock and little vegetation</span></li><li style="--zone:#a7c5ce"><strong>05 · Summit zone</strong><span>Volcanic crater, cold and thin air</span></li></ul><p class="small text-muted mb-0">Zones are illustrative rather than fixed elevation boundaries. Confirm your route and overnight camp elevations with your guide.</p>
            </section>


            @include('kilimanjaro.story-trail')
            @include('kilimanjaro.atlas')
            <section class="kili-chapter bg-white p-4 p-md-5 rounded-4 shadow-sm mb-5" aria-labelledby="kili-prepare">
                <span class="kili-editorial-kicker">05 / Getting ready</span><h2 class="kili-editorial-heading" id="kili-prepare">The summit begins with preparation</h2>
                <p>The final approach can begin in the dark, on exposed volcanic slopes. The summit is never guaranteed, and safe descent is part of every expedition. Tell your guide about worsening symptoms and seek qualified medical advice before attempting high-altitude travel.</p><p>Compare the daily elevation gain, sleeping elevations and time allowed for acclimatization. Consider whether you prefer huts or camping, and leave room in your plans for a slower pace on the mountain. Train for back-to-back walking days and bring layers for the shift from damp forest to cold, exposed slopes.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('kilimanjaro.packing-list') }}" class="btn btn-outline-dark">View the packing list</a>
                    <a class="btn btn-earth" href="{{ url('/contact') }}">Ask for a climb quote</a>
                </div>
            </section>
            @include('kilimanjaro.story-summit')
            <section class="bg-white p-4 p-md-5 rounded-4 shadow-sm mb-5" aria-labelledby="kili-travel-plan">
                <span class="kili-editorial-kicker">07 / Make it your journey</span><h2 class="kili-editorial-heading" id="kili-travel-plan">How to plan a Kilimanjaro trip from the United States</h2>
                <div class="row g-4">
                    <div class="col-md-6"><h3 class="h5 fw-bold">Arrival in Tanzania</h3><p class="mb-0">Fly into Kilimanjaro International Airport (JRO), then arrange a hotel in Moshi or Arusha, a pre-climb briefing and the transfer to your selected mountain gate. International connections and arrival times vary, so leave time to rest and avoid a same-day trek start. Confirm airport pickup and return transfers in your quote.</p></div>
                    <div class="col-md-6"><h3 class="h5 fw-bold">Private or group climb?</h3><p class="mb-0">Compare a <a href="{{ route('kilimanjaro.private-tours') }}">private trek and cost breakdown</a> with <a href="{{ route('kilimanjaro.group-departures') }}">group climbing dates and availability</a>. A private itinerary can offer route and date choices; group plans depend on confirmed participants and departures.</p></div>
                    <div class="col-md-6"><h3 class="h5 fw-bold">Which Kilimanjaro route should I choose?</h3><p class="mb-0">Compare <a href="{{ route('kilimanjaro.route.show', 'lemosho') }}">Lemosho</a> and <a href="{{ route('kilimanjaro.route.show', 'machame') }}">Machame</a> for western and southern approaches, <a href="{{ route('kilimanjaro.route.show', 'marangu') }}">Marangu</a> for huts, and the <a href="{{ route('kilimanjaro.routes') }}">seven-route comparison</a> for the complete set. The most suitable itinerary depends on elevation gain, overnight elevations and your trekking experience.</p></div>
                    <div class="col-md-6"><h3 class="h5 fw-bold">Kilimanjaro and a Tanzania safari</h3><p class="mb-0">After allowing recovery time, consider a <a href="{{ route('safari') }}">Tanzania wildlife safari</a> or a <a href="{{ route('zanzibar') }}">Zanzibar beach stay</a>. Confirm the sequence, rest days, transfers and any added park fees and lodging in writing.</p></div>
                </div>
                <p class="small text-muted mt-3 mb-0">For public planning references, consult <a href="https://tanzaniaparks.go.tz/uploads/publications/en-1633027058-KI.pdf#page=3">Tanzania National Parks visitor information</a> and <a href="https://www.cdc.gov/yellow-book/hcp/africa-middle-east/african-safaris-and-climbing-expeditions.html">CDC guidance on high-altitude expedition travel</a>. Confirm the final health and altitude plan with qualified professionals.</p>
            </section>
            <!-- Detailed Information Section -->
            <div class="row g-4 g-lg-5 mt-5">
                <div class="col-lg-8">
                    <div class="info-content-card bg-white p-4 p-md-5 rounded-4 shadow-sm mb-4">
                        <h3 class="fw-bold mb-4" style="font-family: 'Nunito', sans-serif;">Altitude and planning</h3>
                        <p class="text-muted">Ask us to compare the day-by-day ascent for your preferred routes, including where you sleep and how long you have to adjust to altitude.</p>

                        <div class="mt-5">
                            <h4 class="fw-bold mb-3">Best Time to Climb</h4>
                            <p class="text-muted">June to September and December to early March are generally drier climbing periods, but conditions vary at altitude. Ask about the typical weather on your dates.</p>
                        </div>

                        <div class="mt-5">
                            <h4 class="fw-bold mb-3">Training & Preparation</h4>
                            <p class="text-muted">Build endurance with gradually longer hikes, practice walking consecutive days and prepare for cold, exposed conditions. Consult your health professional about high-altitude travel.</p>
                        </div>
                    </div>

                    <div class="faq-section bg-white p-4 p-md-5 rounded-4 shadow-sm">
                        <h3 class="fw-bold mb-4" style="font-family: 'Nunito', sans-serif;">Frequently Asked Questions</h3>
                        <div class="accordion accordion-flush" id="kiliFaq">
                            @foreach($kiliFaqs as $faq)
                            <div class="accordion-item border-0 mb-3">
                                <h2 class="accordion-header">
                                    <button class="accordion-button rounded-4 {{ $loop->first ? '' : 'collapsed' }} fw-bold shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#kfaq{{ $loop->index }}">
                                        {{ $faq['q'] }}
                                    </button>
                                </h2>
                                <div id="kfaq{{ $loop->index }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#kiliFaq">
                                    <div class="accordion-body text-muted">
                                        {{ $faq['a'] }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="sticky-top" style="top: 100px;">
                        <div class="bg-white p-4 rounded-4 shadow-sm mb-4 border-top border-4 border-earth">
                            <h5 class="fw-bold mb-3">Quick Facts</h5>
                            <div class="small">
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span class="text-muted">First Climb</span>
                                    <span class="fw-bold">1889</span>
                                </div>
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span class="text-muted">First Female Ascent</span>
                                    <span class="fw-bold">1927</span>
                                </div>
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span class="text-muted">Climate Zones</span>
                                    <span class="fw-bold">5 Unique Zones</span>
                                </div>
                                <div class="d-flex justify-content-between py-2">
                                    <span class="text-muted">Status</span>
                                    <span class="fw-bold text-success">UNESCO Site</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-dark text-white p-4 rounded-4 shadow-sm">
                            <h5 class="fw-bold mb-3">Need Help?</h5>
                            <p class="small opacity-75 mb-4">Ask our Tanzania team to plan a suitable route and climb itinerary.</p>
                            <a href="https://wa.me/255794636471" class="btn btn-earth w-100 rounded-pill mb-2"><i class="fab fa-whatsapp me-2"></i> WhatsApp Us</a>
                            <a class="btn btn-outline-light w-100 rounded-pill" href="{{ route('contact') }}">Request Custom Quote</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Hub-and-spoke internal linking. These eight pages each target their own
         search intent (route comparison, cost, packing, group dates…) but until
         now the only links to them were the site-wide navbar and the sitemap.
         Linking them contextually from the Kilimanjaro hub — the strongest page
         in the cluster — passes it real authority and gives Google descriptive
         anchor text instead of boilerplate nav text. --}}
    <section class="py-5" style="background-color: #F5F5DC;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: #3E2723;">Plan Your Kilimanjaro Climb</h2>
                <div class="mx-auto mt-2 mb-3" style="width: 80px; height: 4px; background: #8B4513;"></div>
                <p class="text-muted mb-0">Everything you need to choose a route, budget your trip and arrive prepared.</p>
            </div>

            <div class="row g-4">
                @php
                    $kiliGuides = [
                        ['route' => 'kilimanjaro.routes',             'icon' => 'fa-route',      'title' => 'Compare All Routes',      'text' => 'Machame, Lemosho, Marangu, Rongai, Umbwe, Shira and Northern Circuit side by side.'],
                        ['route' => 'kilimanjaro.private-tours',      'icon' => 'fa-user',       'title' => 'Private Tours & Pricing', 'text' => 'Understand quote components and confirm inclusions.'],
                        ['route' => 'kilimanjaro.group-departures',   'icon' => 'fa-users',      'title' => 'Group Departures',        'text' => 'Ask about upcoming group departures and shared costs.'],
                        ['route' => 'kilimanjaro.packing-list',       'icon' => 'fa-suitcase',   'title' => 'Packing List',            'text' => 'Every layer, boot and item of kit — plus what you can rent in Tanzania.'],
                        ['route' => 'kilimanjaro.why-us',             'icon' => 'fa-trophy',     'title' => 'Why Climb With Us',       'text' => 'Questions to ask about guide experience, porter welfare and safety arrangements.'],
                        ['route' => 'kilimanjaro.articles',           'icon' => 'fa-book',       'title' => 'Guides & Articles',       'text' => 'Altitude advice, training plans and what to really expect on the mountain.'],
                        ['route' => 'kilimanjaro.other-mountains',    'icon' => 'fa-mountain',   'title' => 'Other Mountains',         'text' => 'Mount Meru, Ol Doinyo Lengai and the Usambara Mountains.'],
                    ];
                @endphp

                @foreach($kiliGuides as $guide)
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route($guide['route']) }}" class="text-decoration-none d-block h-100">
                        <div class="bg-white rounded-4 shadow-sm p-4 h-100 kili-guide-card">
                            <div class="d-flex align-items-center justify-content-center rounded-circle mb-3"
                                 style="width: 48px; height: 48px; background: rgba(139, 69, 19, 0.1);">
                                <i class="fas {{ $guide['icon'] }}" style="color: #8B4513;"></i>
                            </div>
                            <h6 class="fw-bold mb-2" style="color: #3E2723;">{{ $guide['title'] }}</h6>
                            <p class="text-muted small mb-0">{{ $guide['text'] }}</p>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-5 bg-light" aria-label="Kilimanjaro expedition packages">
        <div class="container">
            <p class="kili-editorial-kicker text-center">08 / Choose your expedition</p>
            <h3 class="fw-bold mb-4 text-center animate__animated animate__fadeIn" style="font-family: 'Nunito', sans-serif;">Our Expedition Packages</h3>
            <div class="row g-4 mb-5">
                @forelse($packages as $pkg)
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp">
                    <div class="package-card h-100 rounded-4 overflow-hidden border-0 shadow-sm bg-white">
                        @if($isKiliUpload($pkg->image))
                        <div style="height:200px;overflow:hidden;">
                            <img src="{{ asset($pkg->image) }}" alt="{{ $pkg->image_alt ?: $pkg->title }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                        </div>
                        @endif
                        <div class="p-3 text-white" style="background:#304633;"><i class="fas fa-mountain me-2" aria-hidden="true"></i>{{ $pkg->route_name }}<span class="ms-2 small">{{ $pkg->duration_label }}</span></div>
                        <div class="card-body p-4 d-flex flex-column">
                            <h6 class="fw-bold mb-3" style="font-family: 'Nunito', sans-serif; min-height: 2.5rem;">
                                <a href="{{ route('kilimanjaro.show', $pkg->slug) }}" class="text-dark text-decoration-none hover-primary">{{ $pkg->title === config('kilimanjaro_package_editorial.'.$pkg->slug.'.original_title') ? config('kilimanjaro_package_editorial.'.$pkg->slug.'.title') : $pkg->title }}</a>
                            </h6>



                            <div class="price-section mb-4 mt-auto">
                                <div class="d-flex align-items-baseline gap-1">
                                    @if($pkg->has_price)<span class="text-muted small">Indicative price</span>@endif
                                    <span class="fw-bold fs-4 text-earth">{{ $pkg->price_label }}</span>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('kilimanjaro.show', $pkg->slug) }}" class="btn btn-earth flex-grow-1 py-2 rounded-pill text-white small">View itinerary &amp; enquire</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                    <div class="col-12"><p class="text-center mb-0 text-muted">Request a personalized itinerary for your chosen route and dates.</p></div>
                @endforelse
            </div>

            <div class="text-center mb-5">
                <a href="{{ route('kilimanjaro') }}?all=1" class="btn btn-outline-earth rounded-pill px-5 py-2 fw-bold">VIEW ALL KILIMANJARO PACKAGES</a>
                <p class="text-muted small mt-3 mb-0">
                    Make it the trip of a lifetime — combine your climb with a
                    <a href="{{ route('safari') }}" class="fw-semibold text-decoration-none text-earth">Tanzania safari</a>
                    or unwind afterwards on a
                    <a href="{{ route('zanzibar') }}" class="fw-semibold text-decoration-none text-earth">Zanzibar beach holiday</a>.
                </p>
            </div>

        </div>
    </section>

    <style>
        .kili-guide-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            border: 1px solid rgba(139, 69, 19, 0.08);
        }
        .kili-guide-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(62, 39, 35, 0.12) !important;
        }
        @media (prefers-reduced-motion: reduce) {
            .kili-guide-card { transition: none; }
            .kili-guide-card:hover { transform: none; }
        }
    </style>

    @include('partials.footer')
    @include('partials.ai_chatbot')
    @include('partials.booking_modal')

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const bookingModal = document.getElementById('bookingModal');
        if (bookingModal) {
            bookingModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const tourTitle = button.getAttribute('data-tour-title');
                const tourId = button.getAttribute('data-tour-id');

                const modalTitle = bookingModal.querySelector('.modal-title');
                const tourIdInput = bookingModal.querySelector('#modal_tour_id');
                const tourNameInput = bookingModal.querySelector('#modal_tour_name');

                modalTitle.textContent = 'Book Your Trek: ' + tourTitle;
                if (tourIdInput) tourIdInput.value = tourId;
                if (tourNameInput) tourNameInput.value = tourTitle;
            });
        }
    });
    </script>

    <style>
        .hover-primary:hover { color: #8b4513 !important; }
        .bg-earth { background-color: #8b4513 !important; }
        .text-earth { color: #8b4513 !important; }
        .btn-earth { background-color: #8b4513 !important; border-color: #8b4513 !important; color: white !important; }
        .btn-earth:hover { background-color: #a0522d !important; border-color: #a0522d !important; }
        .btn-outline-earth { color: #8b4513 !important; border-color: #8b4513 !important; }
        .btn-outline-earth:hover { background-color: #8b4513 !important; color: white !important; }

        /* Routes Tab Styling */
        #v-pills-tab .nav-link {
            color: #495057;
            background-color: transparent;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        #v-pills-tab .nav-link:hover {
            background-color: #f8f9fa;
            color: #8b4513;
        }
        #v-pills-tab .nav-link.active {
            color: #8b4513;
            background-color: #fdf5e6;
            border-left: 4px solid #8b4513 !important;
        }
        .tab-content {
            border-left: 1px solid #dee2e6;
        }

        /* Route Map Overlapping Style */
        .route-explorer-container {
            position: relative;
            background: #e9e9e9;
            border-radius: 1.5rem;
            overflow: hidden;
            padding: 2rem;
            min-height: 600px;
        }
        .route-map-visual {
            position: absolute;
            top: 0;
            right: 0;
            width: 70%;
            height: 100%;
            z-index: 1;
        }
        .base-map {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            object-fit: contain;
            opacity: 0.8;
            z-index: 1;
        }
        .route-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            object-fit: contain;
            z-index: 2;
        }
        .route-sidebar {
            position: relative;
            z-index: 3;
            width: 300px;
        }
        .route-info-overlay {
            position: absolute;
            bottom: 2rem;
            left: 2rem;
            width: 400px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 1.5rem;
            z-index: 4;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        #v-pills-tab .nav-link {
            background: #f5f5f5;
            border: 1px solid #ddd;
            margin-bottom: 0.75rem;
            color: #333;
            border-radius: 0.5rem;
            text-align: left;
            padding: 0.75rem 1.25rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        #v-pills-tab .nav-link.active {
            background: #fff;
            border-color: #8b4513;
            color: #000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .btn-more-about {
            background-color: #5d7c27;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            margin-top: 1rem;
            display: inline-block;
            text-decoration: none;
        }
        .btn-more-about:hover {
            background-color: #4a631f;
            color: white;
        }
        @media (max-width: 991.98px) {
            .route-explorer-container {
                display: flex;
                flex-direction: column;
                min-height: auto;
                padding: 1rem;
            }
            .route-sidebar {
                width: 100%;
                margin-bottom: 1.5rem;
            }
            .route-map-visual {
                position: relative;
                width: 100%;
                height: 350px;
            }
            .route-info-overlay {
                position: relative;
                width: 100%;
                bottom: auto;
                left: auto;
                margin-top: 1rem;
                background: #fff;
            }
        }

        @media (max-width: 991.98px) {
            .tab-content {
                border-left: none;
                border-top: 1px solid #dee2e6;
                margin-top: 1.5rem;
            }
        }
    </style>
</body>
</html>
