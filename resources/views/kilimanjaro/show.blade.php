<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        // These pages previously shipped a bare <title> and nothing else: no
        // meta description, no canonical, no structured data.
        $pkgFaqSchema = !empty($package->faqs) ? [[
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($package->faqs)->map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ])->all(),
        ]] : [];

        $kiliShowSchema = json_encode(array_merge([
            [
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => tr($package->title),
                'description' => strip_tags(tr($package->summary ?? $package->title)),
                'image' => asset($package->image),
                'brand' => ['@type' => 'Brand', 'name' => 'Go Deep Africa Safari'],
            ] + ($package->has_price ? ['offers' => [
                '@type' => 'Offer',
                'price' => (string) (int) $package->price,
                'priceCurrency' => $package->currency ?? 'USD',
                'availability' => 'https://schema.org/InStock',
                'url' => url()->current(),
            ]] : []),
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Kilimanjaro', 'item' => route('kilimanjaro')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => tr($package->title), 'item' => url()->current()],
                ],
            ],
        ], $pkgFaqSchema), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp
    @include('partials.seo', [
        'seoTitle' => tr($package->title) . ' | Go Deep Africa Safari',
        'seoDescription' => \Illuminate\Support\Str::limit(strip_tags(tr($package->summary ?? $package->title)), 155),
        'seoImage' => asset($package->image),
        'seoType' => 'product',
        'seoSchema' => $kiliShowSchema,
    ])
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    @include('partials.header')

    <!-- Top Rating Bar -->
    <div class="rating-top-bar py-2 bg-white border-bottom animate__animated animate__fadeInDown">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <div class="stars text-warning small">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <span class="small fw-bold">Rated 5 stars out of 5</span>
            </div>
            <div class="small fw-bold">
                <span class="text-primary">TripAdvisor Certified</span> Partner
            </div>
        </div>
    </div>

    <!-- Page Header -->
    <section class="page-header-details animate__animated animate__fadeIn" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset($package->image) }}');">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kilimanjaro') }}" class="text-white">Kilimanjaro</a></li>
                    <li class="breadcrumb-item active text-white opacity-75" aria-current="page">{{ strtolower($package->route_name) }}</li>
                </ol>
            </nav>
            <h1 class="display-3 fw-bold animate__animated animate__fadeInUp">{{ $package->title }}</h1>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-5">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm animate__animated animate__fadeInUp">
                    <div class="mb-5">
                        <h2 class="fw-bold mb-4" style="font-family: 'Nunito', sans-serif;">Expedition Overview</h2>
                        <div class="rich-content-area text-dark">
                            @if ($package->rich_content)
                                {!! $package->rich_content !!}
                            @else
                                <p>{{ strip_tags($package->description ?? '') }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="itinerary-section mb-5 pt-4 border-top">
                        <h3 class="fw-bold mb-4" style="font-family: 'Nunito', sans-serif;"><i class="fas fa-mountain text-primary me-2"></i> Climbing Itinerary</h3>
                        <div class="itinerary-steps">
                            @if (is_string($package->itinerary))
                            <p style="white-space: pre-line;">{{ trim(strip_tags($package->itinerary)) }}</p>
                            @endif
                            @foreach(is_array($package->itinerary) ? $package->itinerary : [] as $step)
                            <div class="itinerary-item mb-5">
                                <div class="d-flex gap-4">
                                    <div class="day-circle flex-shrink-0">Day {{ $step['day'] }}</div>
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold mb-3">{{ $step['title'] }}</h5>
                                        @if(isset($step['image']))
                                        <div class="itinerary-img-wrapper mb-3">
                                            <img src="{{ asset($step['image']) }}" class="img-fluid rounded-4 shadow-sm" alt="{{ $step['title'] }}" style="max-height: 250px; width: 100%; object-fit: cover;">
                                        </div>
                                        @endif
                                        <p class="text-muted small mb-0">{{ $step['description'] }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    @if ($package->gallery)
                        <section class="pt-4 border-top" aria-label="Trek photos">
                            <h3 class="fw-bold mb-3">Trek photos</h3>
                            <div class="row g-3">
                                @foreach ($package->gallery as $photo)
                                    <div class="col-sm-6">
                                        <img src="{{ asset($photo['image']) }}" alt="{{ $photo['alt'] ?? '' }}" class="img-fluid rounded" loading="lazy">
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                    <div class="row g-4 mt-4 pt-4 border-top">
                        <div class="col-md-6">
                            <h4 class="fw-bold mb-3 text-primary"><i class="fas fa-check-circle me-2"></i> Includes</h4>
                            <ul class="list-unstyled custom-list">
                                @foreach(($package->inclusions ?? []) as $inc)
                                <li class="mb-2 small text-muted"><i class="fas fa-check text-success me-2"></i>{{ $inc }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h4 class="fw-bold mb-3 text-danger"><i class="fas fa-times-circle me-2"></i> Not Included</h4>
                            <ul class="list-unstyled custom-list">
                                @foreach(($package->exclusions ?? []) as $exc)
                                <li class="mb-2 small text-muted"><i class="fas fa-times text-danger me-2"></i>{{ $exc }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- You might also like section -->
                <div class="mt-5 pt-5 border-top">
                    <h3 class="fw-bold mb-4" style="font-family: 'Nunito', sans-serif;">You might also like...</h3>
                    <div class="row g-4">
                        @foreach($relatedPackages as $rp)
                        <div class="col-md-4">
                            <div class="package-card h-100 rounded-4 overflow-hidden border-0 shadow-sm bg-white">
                                <div class="package-img-wrapper" style="height: 180px; position: relative; overflow: hidden;">
                                    <img src="{{ asset($rp->image) }}" class="w-100 h-100 object-fit-cover transition-all" alt="{{ $rp->title }}">
                                    <button class="wishlist-btn position-absolute top-0 end-0 m-3 border-0 bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                        <i class="far fa-heart text-dark small"></i>
                                    </button>
                                </div>
                                <div class="p-3">
                                    <h6 class="fw-bold mb-3 text-dark" style="font-size: 0.9rem; min-height: 2.5rem;">{{ $rp->title }}</h6>
                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                        <div class="price-info">
                                            <small class="text-muted d-block" style="font-size: 0.7rem;">from</small>
                                            <span class="fw-bold text-dark">{{ $rp->price_label }}</span>
                                            <small class="text-muted" style="font-size: 0.7rem;">Per Person</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-5">
                        <a href="{{ route('kilimanjaro') }}" class="btn btn-outline-earth rounded-pill px-4 py-2">View all tours</a>
                    </div>
                </div>
            </div>

            <!-- Sidebar: Trip Info -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 100px;">
                    <div class="booking-card p-4 rounded-4 shadow-lg bg-white border-0 animate__animated animate__fadeInRight">
                        <h4 class="fw-bold mb-4" style="font-family: 'Nunito', sans-serif;">Trek Details</h4>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted">Duration</span>
                                <span class="fw-bold">{{ $package->duration_label ?: '—' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted">Price</span>
                                <span class="fw-bold fs-4 text-dark">{{ $package->price_label }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Per Person</span>
                                <span class="badge bg-earth-light text-primary">All Inclusive</span>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">What's Included</h6>
                            <ul class="list-unstyled small">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Professional guides</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> All meals</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Accommodation</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Transportation</li>
                                <li class="mb-0"><i class="fas fa-check text-success me-2"></i> Park fees</li>
                            </ul>
                        </div>

                        <button type="button" class="btn btn-earth w-100 py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#generalInquiryModal">
                            BOOK THIS TREK <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>

                    <div class="mt-4 p-4 rounded-4 bg-earth-dark text-white shadow-sm animate__animated animate__fadeInRight animate__delay-1s">
                        <h5 class="fw-bold mb-3">Why Kilimanjaro with Us?</h5>
                        <ul class="list-unstyled small opacity-75">
                            <li class="mb-2"><i class="fas fa-check-circle me-2 text-primary"></i> 98% Summit Success Rate</li>
                            <li class="mb-2"><i class="fas fa-check-circle me-2 text-primary"></i> Oxygen & Medical Kits Included</li>
                            <li class="mb-2"><i class="fas fa-check-circle me-2 text-primary"></i> Expert Local Guides & Porters</li>
                            <li class="mb-0"><i class="fas fa-check-circle me-2 text-primary"></i> Private Portable Toilets Available</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!empty($package->faqs))
    <div class="container pb-5">
        <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm">
            <h3 class="fw-bold mb-4" style="color:#3E2723; font-family:'Nunito', sans-serif;">
                <i class="fas fa-circle-question me-2" style="color:#8B4513;"></i>Frequently Asked Questions
            </h3>
            @foreach(($package->faqs ?? []) as $i => $faq)
            <details class="mb-3 p-3 rounded-4 border" style="background:#fdfaf5;" @if($i === 0) open @endif>
                <summary class="fw-bold" style="cursor:pointer; color:#3E2723; list-style:none;">
                    <i class="fas fa-chevron-right me-2" style="font-size:.8rem; color:#8B4513;"></i>{{ $faq['q'] }}
                </summary>
                <p class="text-muted mt-3 mb-0">{{ $faq['a'] }}</p>
            </details>
            @endforeach
        </div>
    </div>
    @endif

    @include('partials.footer')
    @include('partials.ai_chatbot')
    @include('partials.booking_modal')
</body>
</html>
