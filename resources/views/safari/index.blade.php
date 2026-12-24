<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        // Primary target: "affordable Tanzania safari packages from Arusha"
        // Supporting:     "3 day Serengeti safari from Arusha"
        $packages = collect($packages)->filter(fn ($package) => (bool) $package->is_active)->values();
        $seoTitle = config('travel_planning.safari-index.title');
        $seoDescription = config('travel_planning.safari-index.description');
        $seoKeywords = 'affordable Tanzania safari packages from Arusha, 3 day Serengeti safari from Arusha, Tanzania safari tours, Serengeti Ngorongoro safari, budget safari Arusha, Tanzania safari cost';

        // FAQ shown on-page AND emitted as FAQPage schema (kept in sync).
        $safariFaqs = [
            [
                'q' => 'How much does a Tanzania safari from Arusha cost?',
                'a' => 'Rates vary with travel dates, party size, route and accommodation. Request a written USD quote with per-person or per-party rate basis and the exact inclusions and exclusions.',
            ],
            [
                'q' => 'What is a good short safari from Arusha?',
                'a' => 'Select the parks that fit your travel days without excessive driving. Compare Tarangire and Ngorongoro for a shorter trip, and allow additional time for Serengeti if practical.',
            ],
            [
                'q' => 'What is included in your Tanzania safari packages?',
                'a' => 'Inclusions are specific to the actual itinerary and written quote. Confirm park fees, vehicle, guide, accommodation, meals, transfers, flights and any optional activities before booking.',
            ],
            [
                'q' => 'When is the best time to go on a Tanzania safari?',
                'a' => 'June to October is generally drier, while greener months offer different landscapes and birding opportunities. Serengeti migration timing varies with rainfall and grazing; no crossing or sighting is guaranteed.',
            ],
        ];

        $safariSchema = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => 'Tanzania Safari Packages',
                'itemListElement' => collect($packages)->values()->map(function ($pkg, $i) {
                    return [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'item' => [
                            '@type' => 'TouristTrip',
                            'name' => $pkg->title,
                            'url' => route('safari.show', $pkg->slug),
                        ] + ($pkg->image ? ['image' => asset($pkg->image)] : []),
                    ];
                })->all(),
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => collect($safariFaqs)->map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                ])->all(),
            ],
        ];
        $seoSchema = json_encode($safariSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp
    @include('partials.seo')
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        .safari-hero {
            min-height: 70vh;
            background: linear-gradient(135deg, rgba(62,39,35,0.9) 0%, rgba(139,69,19,0.85) 100%),
                        url('{{ bg('bg_safari', 'images/editorial/wildebeest-herd.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .package-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            overflow: hidden;
        }
        .package-card:hover {
            transform: translateY(-15px) scale(1.02);
            border-color: #8B4513;
            box-shadow: 0 25px 50px rgba(139, 69, 19, 0.25);
        }
        .package-card .package-img-wrapper {
            overflow: hidden;
        }
        .package-card .package-img-wrapper img {
            transition: transform 0.6s ease;
        }
        .package-card:hover .package-img-wrapper img {
            transform: scale(1.1);
        }
        .wishlist-btn {
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(-10px);
        }
        .package-card:hover .wishlist-btn {
            opacity: 1;
            transform: translateY(0);
        }
        .wishlist-btn:hover {
            background: #8B4513 !important;
            color: white !important;
        }
        .price-badge {
            position: absolute;
            bottom: 15px;
            left: 15px;
            background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        .filter-btn {
            transition: all 0.3s ease;
        }
        .filter-btn.active {
            background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);
            color: white;
            border-color: transparent;
        }
        .filter-btn:hover:not(.active) {
            background: rgba(139, 69, 19, 0.1);
            border-color: #8B4513;
        }
    </style>
</head>
<body>
    @include('partials.header')

    <!-- Hero Section -->
    <section class="safari-hero text-white d-flex align-items-center">
        <div class="container text-center" data-aos="fade-up">
            <span class="badge bg-warning text-dark px-4 py-2 mb-3">
                <i class="fas fa-binoculars me-2"></i>Explore Tanzania
            </span>
            <h1 class="display-3 fw-bold mb-4" style="font-family: 'Nunito', sans-serif;">
                Tanzania Safari Tours and Vacation Packages
            </h1>
            <p class="lead mx-auto mb-4" style="max-width: 720px;">
                Explore Tanzania from Arusha with wildlife-focused itineraries, private safari options and accommodations to match your priorities. Request a written quote for your dates.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <span class="badge bg-light text-dark px-3 py-2">
                    <i class="fas fa-check-circle text-success me-2"></i>Expert Guides
                </span>
                <span class="badge bg-light text-dark px-3 py-2">
                    <i class="fas fa-check-circle text-success me-2"></i>Vehicle options
                </span>
                <span class="badge bg-light text-dark px-3 py-2">
                    <i class="fas fa-check-circle text-success me-2"></i>Route planning
                </span>
            </div>
        </div>
    </section>

    <!-- SEO intro / internal linking -->
    <section class="py-5 bg-white">
        <div class="container" style="max-width: 920px;" data-aos="fade-up">
            <h2 class="fw-bold mb-3" style="color: #3E2723; font-family: 'Nunito', sans-serif;">
                Compare Tanzania Safari Packages
            </h2>
            <p class="text-muted mb-3">
                Arusha is a gateway to Northern Tanzania's parks. Choose the travel days, accommodation and wildlife interests that suit your party. Compare written itineraries and confirm the departure point, transfers, park fees, accommodation and meal inclusions before you book.
            </p>
            <p class="text-muted mb-0">
                Popular routes take in the <a href="{{ route('destinations') }}" class="fw-semibold text-decoration-none" style="color:#8B4513;">Serengeti, Ngorongoro Crater and Tarangire</a>.
                Want more than game drives? Add a <a href="{{ route('zanzibar') }}" class="fw-semibold text-decoration-none" style="color:#8B4513;">Zanzibar beach holiday</a>
                after your safari, or take on a <a href="{{ route('kilimanjaro') }}" class="fw-semibold text-decoration-none" style="color:#8B4513;">Mount Kilimanjaro climb</a>.
                Not sure which package fits? <a href="{{ route('contact') }}" class="fw-semibold text-decoration-none" style="color:#8B4513;">Tell us your dates and budget</a> and we'll tailor-make one for you.
            </p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="py-4 bg-white sticky-top shadow-sm" style="z-index: 100;">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <button class="btn btn-outline-dark rounded-pill filter-btn active" onclick="filterPackages('all')">All Packages</button>
                <button class="btn btn-outline-dark rounded-pill filter-btn" onclick="filterPackages('short')">Short Safaris (1-3 Days)</button>
                <button class="btn btn-outline-dark rounded-pill filter-btn" onclick="filterPackages('medium')">Medium (4-7 Days)</button>
                <button class="btn btn-outline-dark rounded-pill filter-btn" onclick="filterPackages('long')">Extended (8+ Days)</button>
                <button class="btn btn-outline-dark rounded-pill filter-btn" onclick="filterPackages('luxury')">Luxury</button>
            </div>
        </div>
    </section>

    <!-- Packages Grid -->
    <section class="py-5">
        <div class="container py-4">
            <h2 class="fw-bold mb-4 text-center" style="color: #3E2723; font-family: 'Nunito', sans-serif;" data-aos="fade-up">
                Popular Tanzania Safari Packages from Arusha
            </h2>
            <div class="row g-4" id="packages-grid">
                @foreach($packages as $pkg)
                @php
                $days = $pkg->days;
                $category = $days <= 3 ? 'short' : ($days <= 7 ? 'medium' : 'long');
                @endphp
                <div class="col-lg-4 col-md-6 package-item" data-category="{{ $category }}" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="package-card card h-100 border-0 rounded-4 shadow-sm bg-white position-relative">
                        <a href="{{ route('safari.show', $pkg->slug) }}" class="text-decoration-none">
                            <div class="package-img-wrapper" style="height: 280px; position: relative;">
                                <img src="{{ $pkg->image ? asset($pkg->image) : asset('images/logo/logo.png') }}" class="w-100 h-100" style="object-fit: {{ $pkg->image ? 'cover' : 'contain' }};background:#fdfaf5;" alt="{{ $pkg->image ? $pkg->title : 'Go Deep Africa Safari logo' }}" loading="lazy" decoding="async">
                                <button class="wishlist-btn position-absolute top-0 end-0 m-3 border-0 bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="far fa-heart text-dark"></i>
                                </button>
                                <div class="price-badge">
                                    {{ $pkg->price_label }}
                                </div>
                            </div>
                        </a>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                @if($pkg->has_duration)
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-clock me-1"></i>{{ $pkg->duration_label }}
                                </span>
                                @else
                                <span></span>
                                @endif
                            </div>
                            <a href="{{ route('safari.show', $pkg->slug) }}" class="text-decoration-none">
                                <h5 class="fw-bold mb-3" style="color: #3E2723; font-family: 'Nunito', sans-serif; min-height: 3rem;">{{ tr($pkg->title) }}</h5>
                            </a>
                            <p class="text-muted small mb-4">{{ Str::limit(tr($pkg->summary), 120) }}</p>
                            
                            <div class="mt-auto">
                                <div class="d-flex gap-2 mb-3 flex-wrap">
                                    <span class="badge bg-light text-dark small">
                                        <i class="fas fa-map-marker-alt me-1"></i>Multiple Parks
                                    </span>
                                    <span class="badge bg-light text-dark small">
                                        <i class="fas fa-camera me-1"></i>Game Drives
                                    </span>
                                </div>
                                <a href="{{ route('safari.show', $pkg->slug) }}" class="btn w-100 rounded-pill py-2 fw-bold" style="background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%); color: white;">
                                    <i class="fas fa-eye me-2"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Destinations -->
    <section class="py-5 bg-light">
        <div class="container py-4">
            <h2 class="display-5 fw-bold mb-4 text-center" style="color: #3E2723; font-family: 'Nunito', sans-serif;" data-aos="fade-up">
                Featured Destinations
            </h2>
            <p class="text-center text-muted small mb-4">Wildlife photography is illustrative; exact viewing locations and sightings vary.</p>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-100" style="height: 200px; object-fit: cover;" alt="Illustrative safari photograph">
                        <div class="card-body p-3 text-center">
                            <h5 class="fw-bold mb-0" style="color: #3E2723;">Serengeti National Park</h5>
                            <small class="text-muted">Great Migration</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1516426122078-c23e76319801?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-100" style="height: 200px; object-fit: cover;" alt="Illustrative safari photograph">
                        <div class="card-body p-3 text-center">
                            <h5 class="fw-bold mb-0" style="color: #3E2723;">Ngorongoro Crater</h5>
                            <small class="text-muted">World's Wonder</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-100" style="height: 200px; object-fit: cover;" alt="Illustrative safari photograph">
                        <div class="card-body p-3 text-center">
                            <h5 class="fw-bold mb-0" style="color: #3E2723;">Tarangire National Park</h5>
                            <small class="text-muted">Elephant Paradise</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section (mirrors FAQPage schema in <head>) -->
    <section class="py-5 bg-white">
        <div class="container py-2" style="max-width: 860px;">
            <h2 class="fw-bold mb-4 text-center" style="color: #3E2723; font-family: 'Nunito', sans-serif;" data-aos="fade-up">
                Tanzania Safari from Arusha — Frequently Asked Questions
            </h2>
            @foreach($safariFaqs as $faq)
            <details class="mb-3 p-3 rounded-4 border" style="background:#fdfaf5;" @if($loop->first) open @endif>
                <summary class="fw-bold" style="cursor:pointer; color:#3E2723; list-style:none;">
                    <i class="fas fa-chevron-right me-2" style="font-size:.8rem; color:#8B4513;"></i>{{ $faq['q'] }}
                </summary>
                <p class="text-muted mt-3 mb-0">{{ $faq['a'] }}</p>
            </details>
            @endforeach
        </div>
    </section>

    {{-- Safari style pages (private, budget, luxury, photographic, walking,
         cultural) each target their own commercial search. Until now the only
         contextual link to them was on the homepage, so this hub — the strongest
         safari page — passed them nothing. Reusing the existing partial rather
         than new markup keeps the cards identical to the homepage. --}}
    @include('partials.styles')

    <!-- CTA Section -->
    <section class="py-5" style="background: linear-gradient(135deg, #3E2723 0%, #5D4037 100%);">
        <div class="container py-4 text-center text-white">
            <h2 class="fw-bold mb-3" style="font-family: 'Nunito', sans-serif;">Can't Find What You're Looking For?</h2>
            <p class="lead mb-4 opacity-75">Let us create a custom safari just for you</p>
            <a href="{{ route('contact') }}" class="btn btn-lg rounded-pill px-5 fw-bold" style="background: linear-gradient(135deg, #DEB887 0%, #D2691E 100%); color: #3E2723;">
                <i class="fas fa-magic me-2"></i>Request Custom Safari
            </a>
        </div>
    </section>

    @include('partials.travel_planning', ['planningKey' => 'safari-index'])
    @include('partials.footer')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        function filterPackages(category) {
            const items = document.querySelectorAll('.package-item');
            const buttons = document.querySelectorAll('.filter-btn');
            
            // Update active button
            buttons.forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Filter items
            items.forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = '';
                    setTimeout(() => item.style.opacity = '1', 10);
                } else {
                    item.style.opacity = '0';
                    setTimeout(() => item.style.display = 'none', 300);
                }
            });
        }
    </script>
</body>
</html>
