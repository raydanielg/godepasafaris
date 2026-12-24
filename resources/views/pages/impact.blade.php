<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo', [
        'seoTitle' => 'Responsible Travel in Tanzania | Go Deep Africa Safari',
        'seoDescription' => 'Discover thoughtful approaches to wildlife safaris, respectful cultural visits and locally guided travel in Tanzania. Ask about responsible itinerary choices.',
        'seoImage' => asset('images/editorial/savanna-sunset.jpg'),
    ])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
       .impact-cover{background:linear-gradient(135deg,rgba(38,48,30,.85),rgba(62,39,35,.68)),url('{{ bg('bg_impact', 'images/editorial/savanna-sunset.jpg') }}') center/cover;min-height:50vh;color:#fff;display:grid;place-items:center;}
       .impact-icon{font-size:1.8rem;color:#8b4513;}
       .impact-card{border-radius:1rem;background:#fff;border:1px solid #e9dfd4;}
       .impact-figure img{width:100%;height:220px;object-fit:cover;}
    </style>
</head>
<body>
    @include('partials.header')
    <section class="impact-cover text-center">
        <div class="container py-5">
            <p class="text-uppercase fw-bold mb-3" style="letter-spacing:2px;color:#deb887">Travel with Purpose</p>
            <h1 class="display-4 fw-bold">Responsible Travel in Tanzania</h1>
            <p class="lead col-lg-8 mx-auto mb-4">Responsible travel starts with consideration for local people, wildlife and the places we visit.</p>
            <a href="{{ route('contact') }}" class="btn btn-light rounded-pill px-4 py-3 fw-bold">Ask about responsible travel</a>
        </div>
    </section>
    <main class="container py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold" style="color:#3e2723;">Our approach</h2>
            <p class="lead text-muted">Ask us about ways to make your itinerary respectful and rewarding.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><section class="impact-card p-4 h-100"><i class="fas fa-paw impact-icon mb-3" aria-hidden="true"></i><h3 class="h4 fw-bold">Wildlife first</h3><p class="text-muted mb-0">Follow park regulations, keep appropriate distances from wildlife, and enjoy sightings without disturbing animals.</p></section></div>
            <div class="col-md-4"><section class="impact-card p-4 h-100"><i class="fas fa-people-group impact-icon mb-3" aria-hidden="true"></i><h3 class="h4 fw-bold">Respect local culture</h3><p class="text-muted mb-0">Choose visits arranged with community consent and ask permission before photographing people or cultural activities.</p></section></div>
            <div class="col-md-4"><section class="impact-card p-4 h-100"><i class="fas fa-leaf impact-icon mb-3" aria-hidden="true"></i><h3 class="h4 fw-bold">Care for landscapes</h3><p class="text-muted mb-0">Avoid litter, follow designated routes, and discuss practical ways to minimize waste during your trip.</p></section></div>
        </div>
        @if($stats->isNotEmpty())
        <section class="py-5" id="impact-numbers">
            <h2 class="fw-bold text-center mb-4">Community updates</h2>
            <div class="row g-3">
                @foreach($stats as $stat)
                <div class="col-6 col-md-3"><div class="impact-card p-4 text-center h-100">
                    <div class="h2 fw-bold" style="color:#8b4513;">{{ number_format($stat->value) }}{{ $stat->suffix }}</div>
                    <p class="mb-0">{{ $stat->label }}</p>
                </div></div>
                @endforeach
            </div>
        </section>
        @endif
        @if($gallery->isNotEmpty())
        <section class="py-5" id="gallery">
            <h2 class="fw-bold text-center mb-4">Photo gallery</h2>
            <div class="row g-4">
                @foreach($gallery as $item)
                <div class="col-md-6 col-lg-4"><figure class="impact-card impact-figure overflow-hidden h-100">
                    @if($item->image)<img src="{{ asset($item->image) }}" alt="{{ $item->title }}" loading="lazy" decoding="async">@endif
                    <figcaption class="p-3"><h3 class="h5 fw-bold">{{ $item->title }}</h3><p class="small text-muted mb-0">{{ $item->subtitle ?? $item->location }}</p></figcaption>
                </figure></div>
                @endforeach
            </div>
        </section>
        @endif
        @if($stories->isNotEmpty())
        <section class="py-5" id="stories">
            <h2 class="fw-bold text-center mb-4">Community stories</h2>
            <div class="row g-4">
                @foreach($stories as $story)
                <div class="col-md-6 col-lg-4"><article class="impact-card impact-figure overflow-hidden h-100">
                    @if($story->image)<img src="{{ asset($story->image) }}" alt="{{ $story->title }}" loading="lazy" decoding="async">@endif
                    <div class="p-4"><h3 class="h5 fw-bold">{{ $story->title }}</h3><blockquote>{{ $story->quote }}</blockquote><p class="text-muted small mb-0">{{ $story->name }} &middot; {{ $story->location }}</p></div>
                </article></div>
                @endforeach
            </div>
        </section>
        @endif
        @if($timeline->isNotEmpty())
        <section class="py-5"><h2 class="fw-bold text-center mb-4">Milestones</h2>
            @foreach($timeline as $event)
            <article class="impact-card p-4 mb-3"><p class="small fw-bold" style="color:#8b4513;">{{ $event->year }}</p><h3 class="h5 fw-bold">{{ $event->title }}</h3><p class="mb-0">{{ $event->description }}</p></article>
            @endforeach
        </section>
        @endif
        @if($partners->isNotEmpty())
        <section class="py-5"><h2 class="fw-bold text-center mb-4">Partners</h2>
            <div class="row g-3">@foreach($partners as $partner)
                <article class="col-md-6"><div class="impact-card p-4 h-100"><h3 class="h5 fw-bold">{{ $partner->name }}</h3><p class="text-muted mb-0">{{ $partner->description }}</p></div></article>
            @endforeach</div>
        </section>
        @endif
        <section class="text-center py-5">
            <h2 class="fw-bold" style="color:#3e2723;">Plan your journey</h2>
            <p class="text-muted col-lg-8 mx-auto">Contact our team for current details about community visits and opportunities. We can discuss your itinerary and confirm the available options before booking.</p>
            <a href="{{ route('contact') }}" class="btn btn-earth rounded-pill px-4 py-3 fw-bold text-white">Contact Go Deep Africa</a>
        </section>
    </main>
    @include('partials.footer')
    @include('partials.scripts')
</body>
</html>
