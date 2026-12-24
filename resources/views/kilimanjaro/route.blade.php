<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo', [
        'seoTitle' => $routeInfo['seo_title'],
        'seoDescription' => $routeInfo['seo_description'],
        'seoKeywords' => $routeInfo['name'] . ' route Kilimanjaro, Kilimanjaro route itinerary, Tanzania mountain trekking',
        'seoSchema' => json_encode([[
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Kilimanjaro', 'item' => route('kilimanjaro')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $routeInfo['name'] . ' Route', 'item' => route('kilimanjaro.route.show', $slug)],
            ],
        ]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
    ])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    @include('partials.header')

    <main class="container py-5">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('kilimanjaro') }}">Kilimanjaro</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $routeInfo['name'] }}</li>
            </ol>
        </nav>
        <article id="route-guide" aria-labelledby="route-guide-title">
            <header class="mb-4">
                <h1 class="display-5 fw-bold" id="route-guide-title">{{ $routeInfo['name'] }} Kilimanjaro Route</h1>
                <p class="lead mb-0">{{ $routeInfo['overview'] }}</p>
            </header>
            <div class="row g-4">
                <div class="col-lg-8">
                    <section class="bg-white rounded-4 shadow-sm p-4 p-md-5 mb-4">
                        <h2 class="h3 fw-bold mb-3">{{ $routeInfo['name'] }} Route: itinerary stages</h2><p class="text-muted">This is a route outline, not a fixed day-by-day departure. Ask for your selected schedule and overnight elevations.</p>
                        <ol class="list-group list-group-numbered list-group-flush">
                            @foreach ($routeInfo['stages'] as [$stage, $description])
                                <li class="list-group-item d-flex gap-3 px-0 py-3">
                                    <div>
                                        <h3 class="h6 fw-bold mb-1">{{ $stage }}</h3>
                                        <p class="mb-0">{{ $description }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                    <section class="bg-white rounded-4 shadow-sm p-4 p-md-5">
                        <h2 class="h3 fw-bold">{{ $routeInfo['planning_heading'] }}</h2><p>{{ $routeInfo['planning_answer'] }}</p><h3 class="h5 fw-bold">Choosing an itinerary</h3>
                        <p>{{ $routeInfo['choice'] }}</p>
                        <p class="mb-0">Trekking days and stops are planning examples. Confirm the trailhead, each night’s sleeping elevation, camp availability, and descent plan for your dates.</p>
                    </section>
                </div>
                <aside class="col-lg-4">
                    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
                        <h2 class="h4 fw-bold">Route at a glance</h2>
                        <dl class="mb-0">
                            <dt>Approach</dt><dd>{{ $routeInfo['approach'] }}</dd>
                            <dt>Overnights</dt><dd>{{ $routeInfo['stay'] }}</dd>
                            <dt>Typical duration</dt><dd>{{ $routeInfo['duration'] }}</dd>
                            <dt>Common exit</dt><dd class="mb-0">{{ $routeInfo['exit'] }}</dd>
                        </dl>
                    </div>
                    <div class="d-flex flex-column align-items-start gap-2">
                        <a class="btn btn-earth" href="{{ route('contact') }}">Request a {{ $routeInfo['name'] }} quote</a>
                        <a class="btn btn-outline-dark" href="{{ route('kilimanjaro', ['atlas' => $slug]) }}#route-comparison-title">Explore {{ $routeInfo['name'] }} in 3D</a>
                        <a class="btn btn-link ps-0" href="{{ route('kilimanjaro') }}#route-comparison-title">Compare all seven routes</a>
                    </div>
                </aside>
            </div>
            <p class="mt-4 mb-0 small text-muted">
                <a href="https://www.tanzaniaparks.go.tz/uploads/publications/en-1633027058-KI.pdf#page=2">Tanzania National Parks trail map</a>
                <span aria-hidden="true"> · </span>
                <a href="https://www.cdc.gov/yellow-book/hcp/africa-middle-east/african-safaris-and-climbing-expeditions.html">CDC Kilimanjaro altitude guidance</a>
            </p>
        </article>
    </main>

    @include('partials.footer')
</body>
</html>
