<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo', [
        'seoTitle' => 'Kilimanjaro Route Comparison: 7 Climbing Routes',
        'seoDescription' => 'Compare Kilimanjaro’s seven routes by difficulty, trekking days, acclimatization, huts or camping, trailhead and descent route.',
        'seoKeywords' => 'Kilimanjaro routes, Machame route, Lemosho route, Marangu route, best Kilimanjaro route, Kilimanjaro route comparison',
        'seoSchema' => json_encode([[
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Kilimanjaro', 'item' => route('kilimanjaro')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Kilimanjaro Routes', 'item' => route('kilimanjaro.routes')],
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
        .routes-hero {
            min-height: 60vh;
            background: linear-gradient(135deg, rgba(62,39,35,0.9) 0%, rgba(139,69,19,0.85) 100%);
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body>
    @include('partials.header')

    <!-- Hero -->
    <section class="routes-hero text-white d-flex align-items-center">
        <div class="container text-center" data-aos="fade-up">
            <span class="badge bg-warning text-dark px-4 py-2 mb-3">
                <i class="fas fa-route me-2"></i>Route Comparison
            </span>
            <h1 class="display-3 fw-bold mb-4" style="font-family: 'Nunito', sans-serif;">
                Compare the 7 Kilimanjaro Climbing Routes
            </h1>
            <p class="lead mx-auto mb-4" style="max-width: 700px;">
                Choose between Machame, Lemosho, Marangu, Rongai, Umbwe, Northern Circuit and Shira based on the ascent profile, duration and accommodation.
            </p>
        </div>
    </section>

    <section class="py-5" aria-labelledby="route-comparison">
        <div class="container">
            <a class="btn btn-earth mb-4" href="{{ route('kilimanjaro') }}#route-comparison-title">Explore the 3D Trail Atlas</a><h2 id="route-comparison" class="fw-bold mb-3">Compare the Seven Routes</h2>
            <p class="text-muted">Trekking days are typical ranges. Confirm the exact itinerary and overnight stops for your dates.</p>
            <div class="table-responsive" style="max-width:100%;overflow-x:auto" tabindex="0" role="region" aria-labelledby="route-comparison">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Route</th>
                            <th scope="col">Typical duration</th>
                            <th scope="col">Approach</th>
                            <th scope="col">Overnight stays</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(config('kilimanjaro') as $slug => $info)
                            <tr>
                                <th scope="row"><a href="{{ route('kilimanjaro.route.show', $slug) }}">{{ $info['name'] }}</a></th>
                                <td>{{ $info['duration'] }}</td>
                                <td>{{ $info['approach'] }}</td>
                                <td>{{ $info['stay'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <section class="bg-white rounded-4 shadow-sm p-4 mt-4">
            <h2 class="h3 fw-bold">Which Kilimanjaro route is best for your trip?</h2>
            <dl class="mb-0">
                <dt>Compare a week on the mountain</dt><dd>Review <a href="{{ route('kilimanjaro.route.show','machame') }}">six vs seven days on Machame</a> and <a href="{{ route('kilimanjaro.route.show','lemosho') }}">seven vs eight days on Lemosho</a> for their different starts and camp schedules.</dd>
                <dt>Prefer mountain huts over tents</dt><dd><a href="{{ route('kilimanjaro.route.show','marangu') }}">Marangu</a> uses shared huts. It still includes high altitude and a demanding summit push.</dd>
                <dt>Want a northern or western approach</dt><dd>Compare the <a href="{{ route('kilimanjaro.route.show','rongai') }}">Rongai</a> entry, <a href="{{ route('kilimanjaro.route.show','northern') }}">Northern Circuit</a> traverse, and the higher <a href="{{ route('kilimanjaro.route.show','shira') }}">Shira</a> start.</dd>
                <dt>Steep early ascent</dt><dd><a href="{{ route('kilimanjaro.route.show','umbwe') }}">Umbwe</a> gains altitude rapidly early in the trek. Discuss your experience and compare alternatives before choosing it.</dd>
            </dl>
            <p class="small text-muted mb-0">There is no universally easiest route or guaranteed summit. The number of walking days alone does not establish a safe altitude profile. Compare the confirmed overnight elevations and rest days, and ask about guide and health arrangements.</p>
            </section>
            <h2 id="planning" class="fw-bold mt-5 mb-3">What to ask about each itinerary</h2>
            <div class="row g-3">
                @foreach(config('kilimanjaro') as $slug => $info)
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <h3 class="h5"><a href="{{ route('kilimanjaro.route.show', $slug) }}">{{ $info['name'] }}</a></h3>
                            <p class="mb-0">{{ $info['choice'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-5" style="background: linear-gradient(135deg, #3E2723 0%, #5D4037 100%);">
        <div class="container py-4 text-center text-white">
            <h2 class="fw-bold mb-3" style="font-family: 'Nunito', sans-serif;">Need Help Choosing?</h2>
            <p class="lead mb-4 opacity-75">Tell us your dates and the routes you are considering.</p>
            <a href="{{ route('contact') }}" class="btn btn-lg rounded-pill px-5 fw-bold" style="background: linear-gradient(135deg, #DEB887 0%, #D2691E 100%); color: #3E2723;">
                <i class="fas fa-comments me-2"></i>Request a route quote
            </a>
        </div>
    </section>

    @include('partials.footer')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 800, once: true });</script>
</body>
</html>
