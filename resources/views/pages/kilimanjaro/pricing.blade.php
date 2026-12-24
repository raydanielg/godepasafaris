<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
@include('partials.seo', [
    'seoTitle' => 'Kilimanjaro Climb Cost: Private Tours & What’s Included',
    'seoDescription' => 'Plan a private Kilimanjaro climb from Tanzania with an itemized USD quote. Compare route length, park fees, accommodations, guides and exclusions.',
    'seoSchema' => json_encode([[
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Kilimanjaro', 'item' => route('kilimanjaro')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Kilimanjaro Climb Cost and Private Tours', 'item' => url()->current()],
        ],
    ]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
])
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
@include('partials.header')
<main>
    <section class="py-5 text-white" style="background:linear-gradient(135deg,#213326,#3E2723)">
        <div class="container py-4">
            <nav aria-label="Breadcrumb"><a href="{{ route('kilimanjaro') }}" class="text-white">Kilimanjaro</a> / Kilimanjaro Climb Cost and Private Tours</nav>
            <h1 class="display-5 fw-bold mt-3">Kilimanjaro Climb Cost and Private Tours</h1>
            <p class="lead mb-0">A Kilimanjaro climb is priced around the route, number of trekking days, group size and confirmed services. Ask for an itemized USD quote rather than relying on a headline rate that may exclude transfers, nights or essential fees.</p>
        </div>
    </section>
    <div class="container py-5">
        <div class="row g-4">
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">How much does it cost to climb Kilimanjaro?</h2><p class="mb-0">A current quote depends on the requested route, date, number of people, nights on the mountain, park and staffing fees, and the hotel and transfer plan. A longer route may involve extra park nights, meals and staffing. We do not present a universal per-person price without the itinerary and date.</p></div></section>
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">What a private climb can offer</h2><p class="mb-0">A private itinerary may allow you to choose your travel dates, route and group composition. Compare the seven- or eight-day <a href="{{ route('kilimanjaro.route.show','lemosho') }}">Lemosho route</a> and six- or seven-day <a href="{{ route('kilimanjaro.route.show','machame') }}">Machame route</a>, then ask which camp schedule and altitude profile are proposed.</p></div></section>
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">What should a Kilimanjaro quote include?</h2><p class="mb-0">Ask for a written breakdown of official park and camping or hut fees, guide and porter staffing, meals, mountain accommodation, equipment, hotel nights, trailhead and airport transfers and any rescue-related arrangements. Do not assume each component is included just because another package offers it.</p></div></section>
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">What expenses might be separate?</h2><p class="mb-0">Ask about international flights, personal gear rental, personal travel and high-altitude trekking insurance, gratuities, optional hotels, extra transfers and trip extensions. Confirm currency, per-person basis, supplements and payment conditions.</p></div></section>
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">Private versus group climbing costs</h2><p class="mb-0">A scheduled <a href="{{ route('kilimanjaro.group-departures') }}">group Kilimanjaro climb</a> may allow shared trip costs, depending on participants and departure terms. Compare identical routes, trekking days, services and group size before selecting a price.</p></div></section>
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">When should I make a deposit?</h2><p class="mb-0">An inquiry does not reserve your climb. Receive a dated itinerary and quote, verify availability, agree payment and cancellation terms, and pay only according to the confirmed reservation instructions.</p></div></section>
        </div>
        <section class="bg-white rounded-4 shadow-sm p-4 mt-4">
            <h2 class="h4 fw-bold">Continue planning your Tanzania trek</h2>
            <ul class="mb-3"><li><a href="{{ route('kilimanjaro.routes') }}">Compare all seven climbing routes</a></li><li><a href="{{ route('kilimanjaro.packing-list') }}">Review the trek packing checklist</a></li><li><a href="{{ route('kilimanjaro.group-departures') }}">Compare group departure options</a></li></ul>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-earth" href="{{ route('contact') }}">Request an itinerary and quote</a>
                <a class="btn btn-outline-dark" href="{{ route('kilimanjaro') }}#route-comparison-title">Explore the 3D Trail Atlas</a>
            </div>
        </section>
    </div>
</main>
@include('partials.footer')
</body>
</html>
