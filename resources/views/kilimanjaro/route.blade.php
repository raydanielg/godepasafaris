<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo', [
        'seoTitle' => $name . ' Kilimanjaro Route | Go Deep Africa Safari',
        'seoDescription' => $overview . ' Compare Kilimanjaro routes and enquire about a guided itinerary.',
    ])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    @include('partials.header')
    <main class="container py-5">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('kilimanjaro') }}">Kilimanjaro</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $name }}</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold">{{ $name }} Kilimanjaro Route</h1>
        <p class="lead">{{ $overview }}</p>
        <h2 class="h4 mt-4">Plan your climb</h2>
        <p>Tell us when you would like to climb, how many people are travelling and how much trekking experience your group has. We can help you compare sleeping elevations, time for acclimatisation and the inclusions for your dates.</p>
        <div class="d-flex gap-2 flex-wrap">
            <a class="btn btn-earth" href="{{ url('/contact') }}">Enquire about {{ $name }}</a>
            <a class="btn btn-outline-dark" href="{{ route('kilimanjaro', ['atlas' => $slug]) }}#route-comparison-title">Explore {{ $name }} in 3D</a>
        </div>
    </main>
    @include('partials.footer')
</body>
</html>