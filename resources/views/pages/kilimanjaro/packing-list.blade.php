<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo', [
        'seoTitle' => 'Kilimanjaro Packing List: Trekking Gear & Checklist',
        'seoDescription' => 'Use a printable Kilimanjaro packing checklist for clothing layers, hiking boots, cold-weather gear, daypacks, documents, and rental questions.',
        'seoKeywords' => 'Kilimanjaro packing list, Kilimanjaro gear, what to pack for Kilimanjaro, Kilimanjaro equipment list',
        'seoSchema' => json_encode([[
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Kilimanjaro', 'item' => route('kilimanjaro')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Packing List', 'item' => route('kilimanjaro.packing-list')],
            ],
        ]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
    ])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        .packing-hero {
            min-height: 60vh;
            background: linear-gradient(135deg, rgba(62,39,35,0.9) 0%, rgba(139,69,19,0.85) 100%);
            background-size: cover;
            background-position: center;
        }
        .category-card {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .category-card:hover {
            transform: translateY(-5px);
            border-color: #8B4513;
        }
        .item-check {
            width: 24px;
            height: 24px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    @include('partials.header')

    <!-- Hero -->
    <section class="packing-hero text-white d-flex align-items-center">
        <div class="container text-center" data-aos="fade-up">
            <span class="badge bg-warning text-dark px-4 py-2 mb-3">
                <i class="fas fa-suitcase me-2"></i>Interactive gear checklist
            </span>
            <h1 class="display-3 fw-bold mb-4" style="font-family: 'Nunito', sans-serif;">
                Kilimanjaro Packing List
            </h1>
            <p class="lead mx-auto mb-4" style="max-width: 700px;">
                Practical trekking gear for forest, rain, wind and cold high camps. Use this printable checklist and confirm required equipment with your operator.
            </p>
            <button type="button" onclick="window.print()" class="btn btn-lg rounded-pill px-5 fw-bold" style="background: linear-gradient(135deg, #DEB887 0%, #D2691E 100%); color: #3E2723;">
                <i class="fas fa-print me-2"></i>Print checklist
            </button>
        </div>
    </section>

    <section class="py-4 bg-white">
        <div class="container">
            <h2 class="h3 fw-bold">What should you pack for a Kilimanjaro climb?</h2>
            <p>Pack layers for varying conditions from damp forest to cold summit terrain. Begin with moisture-wicking base layers, insulating clothing, waterproof outer layers, suitable hiking boots and a warm sleeping setup. Confirm the required sleeping bag rating and what your specific itinerary provides.</p>
            <div class="row g-3">
                <div class="col-md-6"><h3 class="h5 fw-bold">Daypack and mountain duffel</h3><p>Carry accessible drinking water, snacks, layers, rain protection, sun protection and personal essentials in your own daypack. Confirm how the operator handles the remaining mountain luggage and its weight allowances.</p></div>
                <div class="col-md-6"><h3 class="h5 fw-bold">Gear rental and international flights</h3><p>Before departing the United States or other international markets, check airline baggage limits and ask which items can be supplied or rented for your dates. Confirm the rental cost and condition rather than assuming equipment is included.</p></div>
            </div>
            <p class="mb-0">Choose equipment for the route and conditions: compare the <a href="{{ route('kilimanjaro.routes') }}">seven Kilimanjaro routes</a> and check the <a href="{{ route('kilimanjaro.private-tours') }}">trip cost and equipment inclusion guide</a>. Discuss individual medications and health planning with a qualified professional.</p>
        </div>
    </section>
    <!-- Categories -->
    <section class="py-5">
        <div class="container py-4">
            <div class="row g-4">
                <!-- Clothing -->
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="category-card card h-100 border-0 rounded-4 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4" style="color: #8B4513;"><i class="fas fa-tshirt me-2"></i>Clothing</h4>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Waterproof jacket">
                                        <span>Waterproof jacket</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Thermal layers (3-4)">
                                        <span>Thermal layers (3-4)</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Hiking pants (2)">
                                        <span>Hiking pants (2)</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Warm gloves">
                                        <span>Warm gloves</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Warm hat/beanie">
                                        <span>Warm hat/beanie</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Buff/neck gaiter">
                                        <span>Buff/neck gaiter</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Hiking socks (4-5)">
                                        <span>Hiking socks (4-5)</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Base layers">
                                        <span>Base layers</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Equipment -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="category-card card h-100 border-0 rounded-4 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4" style="color: #8B4513;"><i class="fas fa-hiking me-2"></i>Equipment</h4>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Hiking boots">
                                        <span>Hiking boots</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Sleeping bag (-20°C)">
                                        <span>Sleeping bag (-20°C)</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Trekking poles">
                                        <span>Trekking poles</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Headlamp + batteries">
                                        <span>Headlamp + batteries</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Daypack (30-40L)">
                                        <span>Daypack (30-40L)</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Duffel bag (90L)">
                                        <span>Duffel bag (90L)</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Camp pillow">
                                        <span>Camp pillow</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Gaiters">
                                        <span>Gaiters</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hydration & Nutrition -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="category-card card h-100 border-0 rounded-4 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4" style="color: #8B4513;"><i class="fas fa-tint me-2"></i>Hydration & Nutrition</h4>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Water bottles (2L)">
                                        <span>Water bottles (2L)</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Water purification">
                                        <span>Water purification</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Energy snacks">
                                        <span>Energy snacks</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Electrolytes">
                                        <span>Electrolytes</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Trail mix">
                                        <span>Trail mix</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Energy bars">
                                        <span>Energy bars</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Health & Safety -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="category-card card h-100 border-0 rounded-4 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4" style="color: #8B4513;"><i class="fas fa-first-aid me-2"></i>Health & Safety</h4>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="First aid kit">
                                        <span>First aid kit</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Sunscreen (SPF 50+)">
                                        <span>Sunscreen (SPF 50+)</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Sunglasses (UV400)">
                                        <span>Sunglasses (UV400)</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Altitude meds">
                                        <span>Altitude meds</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Lip balm">
                                        <span>Lip balm</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Hand sanitizer">
                                        <span>Hand sanitizer</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Toilet paper">
                                        <span>Toilet paper</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Wet wipes">
                                        <span>Wet wipes</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Toiletries -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="category-card card h-100 border-0 rounded-4 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4" style="color: #8B4513;"><i class="fas fa-pump-soap me-2"></i>Toiletries</h4>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Toothbrush/paste">
                                        <span>Toothbrush/paste</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Biodegradable soap">
                                        <span>Biodegradable soap</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Shampoo">
                                        <span>Shampoo</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Deodorant">
                                        <span>Deodorant</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Towel (quick-dry)">
                                        <span>Towel (quick-dry)</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Feminine hygiene">
                                        <span>Feminine hygiene</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="category-card card h-100 border-0 rounded-4 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4" style="color: #8B4513;"><i class="fas fa-passport me-2"></i>Documents</h4>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Passport">
                                        <span>Passport</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Visa">
                                        <span>Visa</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Travel insurance">
                                        <span>Travel insurance</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Cash (USD)">
                                        <span>Cash (USD)</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Credit card">
                                        <span>Credit card</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="item-check" aria-label="Printed itinerary">
                                        <span>Printed itinerary</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tips -->
    <section class="py-5 bg-light">
        <div class="container py-4">
            <h2 class="display-5 fw-bold mb-4 text-center" style="color: #3E2723; font-family: 'Nunito', sans-serif;" data-aos="fade-up">
                Packing Tips
            </h2>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <div class="icon-circle mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);">
                            <i class="fas fa-weight-hanging text-white fa-lg"></i>
                        </div>
                        <h5 class="fw-bold text-center mb-2" style="color: #3E2723;">Pack Light</h5>
                        <p class="text-muted text-center small">Confirm the baggage allowance and porter load limit for your booked trek.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <div class="icon-circle mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);">
                            <i class="fas fa-layer-group text-white fa-lg"></i>
                        </div>
                        <h5 class="fw-bold text-center mb-2" style="color: #3E2723;">Layer System</h5>
                        <p class="text-muted text-center small">Use base, mid, and outer layers for temperature regulation.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <div class="icon-circle mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);">
                            <i class="fas fa-shoe-prints text-white fa-lg"></i>
                        </div>
                        <h5 class="fw-bold text-center mb-2" style="color: #3E2723;">Break In Boots</h5>
                        <p class="text-muted text-center small">Wear your hiking boots for 2-3 weeks before the climb.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Cross-link to the general packing hub. Someone climbing Kilimanjaro is
         very often adding a safari either side of the trek, and the hub had no
         inbound links anywhere on the site. --}}
    <section class="py-4 bg-white">
        <div class="container">
            <div class="rounded-4 p-4 d-flex flex-wrap align-items-center justify-content-between gap-3"
                 style="background:#fdfaf5; border:1px solid rgba(139,69,19,0.12);">
                <div>
                    <h3 class="h5 fw-bold mb-1" style="color:#3E2723;">Adding a safari to your trip?</h3>
                    <p class="text-muted small mb-0">Browse our full Tanzania safari packing lists — clothing, camera gear and bush-flight luggage limits.</p>
                </div>
                <a href="{{ route('packing-list.index') }}" class="btn rounded-pill px-4 text-white flex-shrink-0" style="background:#8B4513;">
                    <i class="fas fa-suitcase-rolling me-2"></i>Safari Packing Lists
                </a>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-5" style="background: linear-gradient(135deg, #3E2723 0%, #5D4037 100%);">
        <div class="container py-4 text-center text-white">
            <h2 class="fw-bold mb-3" style="font-family: 'Nunito', sans-serif;">Still Have Questions?</h2>
            <p class="lead mb-4 opacity-75">Our team is here to help you prepare for your adventure</p>
            <a href="{{ route('contact') }}" class="btn btn-lg rounded-pill px-5 fw-bold" style="background: linear-gradient(135deg, #DEB887 0%, #D2691E 100%); color: #3E2723;">
                <i class="fas fa-comments me-2"></i>Contact Us
            </a>
        </div>
    </section>

    @include('partials.footer')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 800, once: true });</script>
</body>
</html>
