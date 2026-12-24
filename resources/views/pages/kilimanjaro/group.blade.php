<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
@include('partials.seo', [
    'seoTitle' => 'Kilimanjaro Group Climbs: Departure Dates & How to Join',
    'seoDescription' => 'Find how to request a Kilimanjaro group climb: route choices, flexible travel dates, group sizes, shared cost and private trek alternatives.',
    'seoSchema' => json_encode([[
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Kilimanjaro', 'item' => route('kilimanjaro')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Kilimanjaro Group Climbs and Departure Dates', 'item' => url()->current()],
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
            <nav aria-label="Breadcrumb"><a href="{{ route('kilimanjaro') }}" class="text-white">Kilimanjaro</a> / Kilimanjaro Group Climbs and Departure Dates</nav>
            <h1 class="display-5 fw-bold mt-3">Kilimanjaro Group Climbs and Departure Dates</h1>
            <p class="lead mb-0">A group climb is an option for solo travelers, friends and couples looking for a scheduled mountain trek. Ask for actual departure dates, availability and minimum group size before booking international flights.</p>
        </div>
    </section>
    <div class="container py-5">
        <div class="row g-4">
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">How do I join a Kilimanjaro group climb?</h2><p class="mb-0">Send us your preferred travel month, flexible dates, number of travelers, route preferences and trekking experience. The team can check whether a suitable departure and space are available. A request is not a confirmed booking.</p></div></section>
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">Which route is right for a group trek?</h2><p class="mb-0">Compare <a href="{{ route('kilimanjaro.route.show','machame') }}">Machame</a>, <a href="{{ route('kilimanjaro.route.show','lemosho') }}">Lemosho</a>, <a href="{{ route('kilimanjaro.route.show','marangu') }}">Marangu</a> and the other routes. Choose the number of trekking days and sleeping elevations, not an advertised summit statistic.</p></div></section>
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">Group departure versus a private climb</h2><p class="mb-0">A scheduled group follows an agreed route and date. A <a href="{{ route('kilimanjaro.private-tours') }}">private Kilimanjaro tour</a> can provide more itinerary flexibility, subject to availability. Group pricing depends on confirmed participants and services.</p></div></section>
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">How much flexibility do I need?</h2><p class="mb-0">Confirm whether your departure has enough participants, the maximum group size, the guide arrangements if a participant must descend, and what happens if a trip does not run. Leave time for a pre-trek briefing and recovery.</p></div></section>
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">Arrival, transfers and meeting point</h2><p class="mb-0">If traveling into Kilimanjaro International Airport (JRO), ask where the group meets, whether an overnight stay in Moshi or Arusha is needed, and which transfers are included.</p></div></section>
            <section class="col-md-6"><div class="bg-white rounded-4 shadow-sm p-4 h-100"><h2 class="h4 fw-bold">How do I confirm my place?</h2><p class="mb-0">Ask for the current group rate in USD, included and excluded services, deposit and balance dates, and cancellation terms in writing. The company can confirm the place only after the agreed booking process.</p></div></section>
        </div>
        <section class="bg-white rounded-4 shadow-sm p-4 mt-4">
            <h2 class="h4 fw-bold">Continue planning your Tanzania trek</h2>
            <ul class="mb-3"><li><a href="{{ route('kilimanjaro.private-tours') }}">Compare private trek cost</a></li><li><a href="{{ route('kilimanjaro.packing-list') }}">Prepare your trekking gear</a></li><li><a href="{{ route('kilimanjaro.routes') }}">Compare all routes</a></li></ul>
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
