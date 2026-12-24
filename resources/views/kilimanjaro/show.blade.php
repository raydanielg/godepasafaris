<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $isKiliUpload = static fn ($path) => is_string($path)
            && preg_match('~^images/kilimanjaro/[a-z0-9][a-z0-9_.-]*[.](?:jpe?g|png|gif|webp)$~iD', $path)
            && is_file(public_path($path));

        $approvedGallery = collect($package->gallery ?? [])->filter(
            fn ($photo) => is_array($photo) && $isKiliUpload($photo['image'] ?? null)
        );
        $editorial = config('kilimanjaro_package_editorial.'.$package->slug);
        $packageTitle = trim(strip_tags(tr($package->title)));
        if ($editorial && $package->title === $editorial['original_title']) {
            $packageTitle = $editorial['title'];
        }
        $isMeru = strtolower(trim((string) $package->route_name)) === 'mount meru';
        $routeSlug = collect(config('kilimanjaro'))->search(fn ($route) => in_array(
            strtolower(trim((string) $package->route_name)),
            [strtolower($route['name']), strtolower($route['name'].' Route')],
            true
        ));
        $guide = $routeSlug !== false ? config('kilimanjaro.'.$routeSlug) : null;
        $approvedOverview = $editorial && ! $package->rich_content && hash('sha256', (string) $package->description) === $editorial['description_hash']
            ? $editorial['overview'] : null;
        $summaryText = trim(preg_replace('/\s+/', ' ', strip_tags(tr($package->summary ?? $package->description ?? ''))));
        $seoPackageDesc = $summaryText !== '' && mb_strlen($summaryText) >= 70
            ? \Illuminate\Support\Str::limit($summaryText, 155)
            : \Illuminate\Support\Str::limit($packageTitle.'. View the itinerary, route details, pricing and confirmed inclusions. Request a Tanzania trek quote.', 155);
        if ($editorial && $package->title === $editorial['original_title'] &&
            (hash('sha256', (string) $package->summary) === $editorial['summary_hash'] || ($package->summary === null && $approvedOverview !== null))) {
            $seoPackageDesc = $editorial['meta'];
        }
        $packageFaqs = collect($package->faqs ?? [])->filter(fn ($faq) => is_array($faq) && isset($faq['q'], $faq['a']))->map(function ($faq) use ($editorial) {
            $key = hash('sha256', $faq['q']."\0".$faq['a']);
            return $editorial['faqs'][$key] ?? $faq;
        })->values()->all();
        // These pages previously shipped a bare <title> and nothing else: no
        // meta description, no canonical, no structured data.
        $pkgFaqSchema = !empty($packageFaqs) ? [[
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($packageFaqs)->map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ])->all(),
        ]] : [];

        $kiliShowSchema = json_encode(array_merge([
            [
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => $packageTitle,
                'description' => $seoPackageDesc,
                'brand' => ['@type' => 'Brand', 'name' => 'Go Deep Africa Safari'],
            ] + ($isKiliUpload($package->image) ? ['image' => asset($package->image)] : []) + ($package->has_price ? ['offers' => [
                '@type' => 'Offer',
                'price' => (string) (int) $package->price,
                'priceCurrency' => $package->currency ?? 'USD',
                'url' => url()->current(),
            ]] : []),
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Kilimanjaro', 'item' => route('kilimanjaro')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $packageTitle, 'item' => url()->current()],
                ],
            ],
        ], $pkgFaqSchema), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp
    @include('partials.seo', [
        'seoTitle' => $packageTitle . ' | Go Deep Africa Safari',
        'seoDescription' => $seoPackageDesc,
        'seoKeywords' => $packageTitle . ($isMeru ? ', Mount Meru trekking, Arusha National Park itinerary and quote' : ', Tanzania Kilimanjaro climb, trek itinerary and quote'),
        'seoImage' => $isKiliUpload($package->image) ? asset($package->image) : null,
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

    <!-- Page Header -->
    <section class="page-header-details animate__animated animate__fadeIn" style="background: linear-gradient(135deg,#213326,#3E2723);">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kilimanjaro') }}" class="text-white">Kilimanjaro</a></li>
                    <li class="breadcrumb-item active text-white opacity-75" aria-current="page">{{ strtolower($package->route_name) }}</li>
                </ol>
            </nav>
            <h1 class="display-3 fw-bold animate__animated animate__fadeInUp">{{ $packageTitle }}</h1>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-4 g-lg-5">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm animate__animated animate__fadeInUp">
                    @if($isKiliUpload($package->image))
                    <figure class="mb-4">
                        <img class="img-fluid rounded-4 w-100" style="max-height:400px;object-fit:cover;" src="{{ asset($package->image) }}" alt="{{ $package->image_alt ?: $package->title }}">
                    </figure>
                    @endif
                    <div class="mb-5">
                        <h2 class="fw-bold mb-4" style="font-family: 'Nunito', sans-serif;">Trek Overview</h2>
                        @if($isMeru)
                            <p><strong>Mountain:</strong> Mount Meru, Arusha National Park. It is a separate mountain from Mount Kilimanjaro.</p>
                        @elseif($guide)
                            <p><strong>Route:</strong> <a href="{{ route('kilimanjaro.route.show', $routeSlug) }}">{{ $guide['name'] }} Route</a>; {{ $guide['stay'] }}. Typical routes take {{ $guide['duration'] }}; check the exact schedule of this package below.</p>
                        @endif
                        @if($package->duration_days)
                            <p><strong>Advertised trip duration:</strong> {{ $package->duration_days }} days. Confirm trekking days versus arrival, transfer and hotel days in your written quote.</p>
                        @endif
                        <div class="rich-content-area text-dark">
                            @if ($approvedOverview)
                                <p>{{ $approvedOverview }}</p>
                            @elseif ($package->rich_content)
                                <p style="white-space:pre-line">{{ trim(strip_tags($package->rich_content)) }}</p>
                            @else
                                <p>{{ strip_tags($package->description ?? '') }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="itinerary-section mb-5 pt-4 border-top">
                        <h3 class="fw-bold mb-4" style="font-family: 'Nunito', sans-serif;"><i class="fas fa-mountain text-primary me-2"></i> Climbing Itinerary</h3>
                        <p class="text-muted">This is a planning outline. Confirm each day and overnight elevation, guide arrangements and availability before booking.</p>
                        @if(is_array($package->itinerary) && count($package->itinerary) !== (int) $package->days)
                            <p class="alert alert-warning" role="note">The displayed stages do not yet cover the advertised duration. Please request the complete day-by-day itinerary before booking.</p>
                        @endif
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

                                        @if($isKiliUpload($step['image'] ?? null))
                                        <img src="{{ asset($step['image']) }}" class="img-fluid rounded-4 mb-3" alt="{{ $step['title'] }}" loading="lazy">
                                        @endif
                                        <p class="text-muted small mb-0">{{ $step['description'] }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>


                    @if($approvedGallery->isNotEmpty())
                    <section class="pt-4 border-top" aria-labelledby="trek-gallery-heading">
                        <h3 class="fw-bold mb-3" id="trek-gallery-heading">Trek photos</h3>
                        <div class="row g-3">
                            @foreach($approvedGallery as $photo)
                            <div class="col-sm-6">
                                <img src="{{ asset($photo['image']) }}" alt="{{ $photo['alt'] ?? '' }}" class="img-fluid rounded" loading="lazy">
                            </div>
                            @endforeach
                        </div>
                    </section>
                    @endif
                    <section class="mt-4 pt-4 border-top">
                        <h2 class="h4 fw-bold">Prepare for this {{ $isMeru ? 'Mount Meru' : 'Kilimanjaro' }} itinerary</h2>
                        <p>Check the daily ascent and sleeping elevations, mountain accommodation, included equipment and guide arrangements. Actual stages may change because of weather, park access or health decisions; reaching the summit is not guaranteed.</p>
                        <ul>
                            @if($isMeru)
                            <li><a href="{{ route('kilimanjaro.other-mountains') }}">Explore other mountain trekking options</a>, including the separate Kilimanjaro climb.</li>
                            @else
                            <li><a href="{{ $guide ? route('kilimanjaro', ['atlas'=>$routeSlug]).'#route-comparison-title' : route('kilimanjaro').'#route-comparison-title' }}">Explore the 3D Kilimanjaro route map</a> and compare the other approaches.</li>
                            @endif
                            <li>Review <a href="{{ route('kilimanjaro.packing-list') }}">mountain clothing and gear checklist</a> and the <a href="{{ route('kilimanjaro.private-tours') }}">cost and inclusions guide</a>.</li>
                            <li>Ask about the JRO airport transfer, overnight hotel, park-gate pickup, optional recovery day and any <a href="{{ route('safari') }}">Tanzania safari extension</a>.</li>
                        </ul>
                    </section>
                    <div class="row g-4 mt-4 pt-4 border-top">
                        <div class="col-md-6">
                            <h4 class="fw-bold mb-3 text-primary"><i class="fas fa-check-circle me-2"></i> Proposed inclusions (confirm in quote)</h4>
                            <ul class="list-unstyled custom-list">
                                @foreach(($package->inclusions ?? []) as $inc)
                                <li class="mb-2 small text-muted"><i class="fas fa-check text-success me-2"></i>{{ $inc }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h4 class="fw-bold mb-3 text-danger"><i class="fas fa-times-circle me-2"></i> Proposed exclusions (confirm in quote)</h4>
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
                                @if($isKiliUpload($rp->image))
                                <div style="height:180px;overflow:hidden;">
                                    <img src="{{ asset($rp->image) }}" alt="{{ $rp->image_alt ?: $rp->title }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                                </div>
                                @endif
                                <div class="p-3 text-white" style="background:#304633;"><i class="fas fa-mountain me-2" aria-hidden="true"></i>{{ $rp->route_name }}</div>
                                <div class="p-3">
                                    <h6 class="fw-bold mb-3 text-dark"><a href="{{ route('kilimanjaro.show', $rp->slug) }}">{{ $rp->title }}</a></h6>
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
                                <span class="text-muted">Indicative price</span>
                                <span class="fw-bold fs-4 text-dark">{{ $package->price_label }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Per Person</span>
                                <span class="badge bg-earth-light text-primary">Confirm quote</span>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Confirm inclusions</h6><p class="small mb-0">Ask for a written quote including guide, accommodation, meals, transfers, park fees and insurance arrangements. The final inclusions depend on the itinerary.</p>
                        </div>

                        <button type="button" class="btn btn-earth w-100 py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#generalInquiryModal">
                            REQUEST A QUOTE FOR THIS TREK <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>

                    <div class="mt-4 p-4 rounded-4 bg-earth-dark text-white shadow-sm animate__animated animate__fadeInRight animate__delay-1s">
                        <h5 class="fw-bold mb-3">Plan your climb</h5><p class="small mb-0">Check the route, altitude plan, safety equipment and guide arrangements before booking. <a class="text-white" href="{{ route('kilimanjaro') }}#route-comparison-title">Explore the Trail Atlas</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!empty($packageFaqs))
    <div class="container pb-5">
        <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm">
            <h3 class="fw-bold mb-4" style="color:#3E2723; font-family:'Nunito', sans-serif;">
                <i class="fas fa-circle-question me-2" style="color:#8B4513;"></i>Frequently Asked Questions
            </h3>
            @foreach($packageFaqs as $i => $faq)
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
