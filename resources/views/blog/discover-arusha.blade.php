<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $guidePath = '/blog/discover-arusha';
        $seoSchema = \App\Support\BlogSeo::json([
            \App\Support\BlogSeo::article($guide->title(), $guide->text('seo_description'), $guidePath, $guide->image('featured')),
            \App\Support\BlogSeo::breadcrumbs([['Home', '/'], ['Blog', '/blog'], [$guide->text('hero_title'), $guidePath]]),
        ]);
    @endphp
    @include('partials.seo', [
        'seoTitle' => $guide->text('seo_title'),
        'seoDescription' => $guide->text('seo_description'),
        'seoType' => 'article',
        'seoSchema' => $seoSchema,
        'seoKeywords' => 'Arusha day trips, things to do in Arusha Tanzania, Arusha National Park safari, Materuni coffee and waterfall tour, Chemka springs',
        'seoImage' => $guide->image('featured'),
        'seoRobots' => app()->environment('production') ? 'index, follow' : 'noindex, nofollow',
    ])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('discovery/arusha/style.css') }}">
    <script defer src="{{ asset('discovery/arusha/script.js') }}"></script>
</head>
<body>
    @include('partials.header')
    <main class="discover-arusha" id="discover-arusha" data-whatsapp="{{ phone_digits(setting('contact_phone', '+255 794 636 471')) }}">

<section class="hero" style="--hero-art: url('{{ $guide->image('hero_art') }}'); --hero-falls: url('{{ $guide->image('hero_falls') }}');">
<div class="hero-visual" aria-hidden="true"><div class="hero-art"></div><div class="hero-falls"></div></div>
<div class="hero-overlay"></div>
<div class="shell hero-content">
<nav class="crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span>/</span><a href="{{ route('blog') }}">Blog</a><span>/</span><span aria-current="page">{{ $guide->text('hero_title') }}</span></nav>
<div class="hero-copy">
<p class="eyebrow hero-tag">{{ $guide->text('hero_eyebrow') }}</p>
<h1>{{ $guide->text('hero_title') }}<span>{{ $guide->text('hero_subtitle') }}</span></h1>
<p class="hero-lead">{{ $guide->text('hero_lead') }}</p>
<div class="actions"><a class="btn light" href="#packages">Explore day trips</a><a class="btn outline-white" href="#stadium">Discover the stadium story</a></div>
</div>
<p class="hero-caption">{{ $guide->text('hero_caption') }}</p>
</div>
</section>
<div class="shell fact-wrap">
<div class="quick-facts" aria-label="Trip highlights">
<div><span class="symbol" aria-hidden="true">◷</span><div><strong>1 or 2 days</strong><span>Flexible itineraries</span></div></div>
<div><span class="symbol" aria-hidden="true">⌖</span><div><strong>Arusha based</strong><span>City &amp; regional trips</span></div></div>
<div><span class="symbol" aria-hidden="true">♧</span><div><strong>Nature &amp; culture</strong><span>From markets to safari</span></div></div>
<div><span class="symbol" aria-hidden="true">✓</span><div><strong>Tailor-made quote</strong><span>Plan before you book</span></div></div>
</div>
</div>
<div class="shell content">
<section class="guide-quick-answer" aria-labelledby="guide-quick-heading">
    <h2 id="guide-quick-heading">{{ $guide->text('quick_heading') }}</h2>
    <p>{{ $guide->text('quick_intro') }}</p>
    <ul class="quick-options">
        <li>{{ $guide->text('quick_city') }} <a class="text-link" href="#packages" data-pick="city">City &amp; culture itinerary</a></li>
        <li>{{ $guide->text('quick_wildlife') }} <a class="text-link" href="#packages" data-pick="safari">Arusha National Park day trip</a></li>
        <li>{{ $guide->text('quick_nature') }} <a class="text-link" href="#packages" data-pick="materuni">Materuni waterfalls and coffee</a></li>
        <li>{{ $guide->text('quick_two_days') }} <a class="text-link" href="#packages" data-pick="heritage">Two-day Arusha itinerary</a></li>
    </ul>
    <p class="quick-football">{{ $guide->text('quick_football') }}</p>
</section>
<section id="about" class="intro section-pad">
<div class="intro-copy"><p class="eyebrow">{{ $guide->text('intro_paragraph_1') }}</p><h2>{{ $guide->text('intro_heading_1') }}</h2>
<p>{{ $guide->text('intro_paragraph_2') }}</p>
<p>{{ $guide->text('intro_paragraph_3') }}</p>
<a class="text-link" href="#experiences">Choose your local experience</a></div>
<figure class="intro-photo"><img src="{{ $guide->image('intro') }}" alt="{{ $guide->imageAlt('intro') }}" width="1600" height="900"><figcaption>{{ $guide->text('intro_credit') }}</figcaption></figure>
</section>
<section id="stadium" class="stadium">
<div class="stadium-copy"><p class="eyebrow cream-text">2027 · Football and the city</p><span class="status-tag">Planned football venue</span><h2>{{ $guide->text('stadium_heading') }}</h2><p>{{ $guide->text('stadium_intro') }}</p><p>Kenya, Tanzania and Uganda are set to co-host the competition from <strong>19 June to 17 July 2027.</strong> {{ $guide->text('stadium_travel') }}</p><p class="caution">The stadium is a planned venue, not a confirmed visitor attraction, open tour or match assignment. Check official fixtures, access rules and opening status before organizing travel. Go Deep Africa Safari is not an official tournament partner or ticket seller.</p>
<div class="actions"><a class="btn light" href="#packages">Plan your free day</a><a class="btn outline-white" href="https://www.dar.com/projects/samia-suluhu-hassan-stadium" target="_blank" rel="noopener">View stadium design</a></div></div>
<div class="stadium-art" aria-label="Decorative football illustration, not a photograph of the stadium" role="img"><svg viewBox="0 0 380 320" aria-hidden="true"><rect x="22" y="34" width="336" height="252" rx="42" fill="none" stroke="#DEB887" stroke-width="3" opacity=".5"/><rect x="42" y="55" width="296" height="210" rx="27" fill="#556B2F" stroke="#ede5cb" stroke-width="3"/><path d="M190 55V265M42 110H90V210H42M338 110H290V210H338" stroke="#ede5cb" stroke-width="3" fill="none"/><circle cx="190" cy="160" r="40" fill="none" stroke="#ede5cb" stroke-width="3"/><circle cx="190" cy="160" r="4" fill="#ede5cb"/><path d="M45 23H335M45 297H335" stroke="#DEB887" stroke-width="5" stroke-dasharray="12 12" opacity=".55"/></svg><p>DESIGNED FOR 30,000 SEATS</p><small>Illustration only · See the official designer page for project visuals.</small></div>
</section>
<section id="experiences" class="section-pad">
<div class="section-heading"><p class="eyebrow">{{ $guide->text('experiences_eyebrow') }}</p><h2>{{ $guide->text('experiences_heading') }}</h2><p>{{ $guide->text('experiences_intro') }}</p></div>
<div class="filters" role="group" aria-label="Filter experiences"><button class="chip" data-filter="all" aria-pressed="true">All experiences</button><button class="chip" data-filter="culture" aria-pressed="false">Culture &amp; city</button><button class="chip" data-filter="nature" aria-pressed="false">Nature &amp; water</button><button class="chip" data-filter="wildlife" aria-pressed="false">Wildlife</button></div>
<div class="experience-grid">
<article class="experience" data-type="culture"><img src="{{ $guide->image('heritage') }}" alt="{{ $guide->imageAlt('heritage') }}" width="476" height="848" loading="lazy"><div class="card-content"><span class="badge">{{ $guide->text('experience_1_badge') }}</span><h3>{{ $guide->text('experience_1_heading_1') }}</h3><p>{{ $guide->text('experience_1_paragraph_1') }}</p><a href="#packages" class="text-link" data-pick="city">Explore the city package</a></div></article>
<article class="experience" data-type="culture"><img src="{{ $guide->image('market') }}" alt="{{ $guide->imageAlt('market') }}" width="1600" height="900" loading="lazy"><div class="card-content"><span class="badge">{{ $guide->text('experience_2_badge') }}</span><h3>{{ $guide->text('experience_2_heading_1') }}</h3><p>{{ $guide->text('experience_2_paragraph_1') }}</p><p class="micro">{{ $guide->text('experience_2_paragraph_2') }}</p><a href="#packages" class="text-link" data-pick="city">Explore the city package</a></div></article>
<article class="experience" data-type="culture"><div class="card-illustration coffee-art"><span aria-hidden="true">☕</span><span>COFFEE &amp; CONVERSATION</span></div><div class="card-content"><span class="badge">{{ $guide->text('experience_3_badge') }}</span><h3>{{ $guide->text('experience_3_heading_1') }}</h3><p>{{ $guide->text('experience_3_paragraph_1') }}</p><a href="#packages" class="text-link" data-pick="water">Explore the nature package</a></div></article>
<article class="experience" data-type="nature"><img src="{{ $guide->image('waterfall') }}" alt="{{ $guide->imageAlt('waterfall') }}" width="480" height="426" loading="lazy"><div class="card-content"><span class="badge">{{ $guide->text('experience_4_badge') }}</span><h3>{{ $guide->text('experience_4_heading_1') }}</h3><p>{{ $guide->text('experience_4_paragraph_1') }}</p><p class="micro">{{ $guide->text('experience_4_paragraph_2') }}</p><a href="#packages" class="text-link" data-pick="water">Explore the nature package</a></div></article>
<article class="experience" data-type="wildlife"><img src="{{ $guide->image('wildlife') }}" alt="{{ $guide->imageAlt('wildlife') }}" width="1000" height="1200" loading="lazy"><div class="card-content"><span class="badge">{{ $guide->text('experience_5_badge') }}</span><h3>{{ $guide->text('experience_5_heading_1') }}</h3><p>{{ $guide->text('experience_5_paragraph_1') }}</p><p class="micro">{{ $guide->text('experience_5_paragraph_2') }}</p><a href="#packages" class="text-link" data-pick="safari">Explore the safari package</a></div></article>
<article class="experience" data-type="nature"><img src="{{ $guide->image('materuni') }}" alt="{{ $guide->imageAlt('materuni') }}" width="476" height="848" loading="lazy"><div class="card-content"><span class="badge">{{ $guide->text('experience_6_badge') }}</span><h3>{{ $guide->text('experience_6_heading_1') }}</h3><p>{{ $guide->text('experience_6_paragraph_1') }}</p><p class="micro">{{ $guide->text('experience_6_paragraph_2') }}</p><a href="#packages" class="text-link" data-pick="materuni">Explore Materuni day</a></div></article>
<article class="experience" data-type="nature"><div class="card-illustration water-art"><span aria-hidden="true">≈</span><span>NATURAL SPRINGS</span></div><div class="card-content"><span class="badge">{{ $guide->text('experience_7_badge') }}</span><h3>{{ $guide->text('experience_7_heading_1') }}</h3><p>{{ $guide->text('experience_7_paragraph_1') }}</p><a href="#packages" class="text-link" data-pick="springs">Explore the springs package</a></div></article>
<article class="experience" data-type="nature"><div class="card-illustration lake-art"><span aria-hidden="true">⌁</span><span>LAKE &amp; FOREST</span></div><div class="card-content"><span class="badge">{{ $guide->text('experience_8_badge') }}</span><h3>{{ $guide->text('experience_8_heading_1') }}</h3><p>{{ $guide->text('experience_8_paragraph_1') }}</p><a href="#packages" class="text-link" data-pick="water">Explore the nature package</a></div></article>
<article class="experience" data-type="culture"><img src="{{ $guide->image('artisans') }}" alt="{{ $guide->imageAlt('artisans') }}" width="1600" height="900" loading="lazy"><div class="card-content"><span class="badge">{{ $guide->text('experience_9_badge') }}</span><h3>{{ $guide->text('experience_9_heading_1') }}</h3><p>{{ $guide->text('experience_9_paragraph_1') }}</p><p class="micro">{{ $guide->text('experience_9_paragraph_2') }}</p><a href="#packages" class="text-link" data-pick="city">Explore the city package</a></div></article>
</div>
<p class="filter-status" aria-live="polite" id="filter-status">Showing all 9 experiences.</p>
</section>
<section class="gallery-block">
<div class="gallery-title"><p class="eyebrow">{{ $guide->text('gallery_paragraph_1') }}</p><h2>{{ $guide->text('gallery_heading_1') }}</h2><p>{{ $guide->text('gallery_paragraph_2') }}</p></div>
<div class="gallery"><figure><img loading="lazy" src="{{ $guide->image('gallery_1') }}" alt="{{ $guide->imageAlt('gallery_1') }}" width="1600" height="900"><figcaption>{{ $guide->text('gallery_caption_1') }}</figcaption></figure><figure><img loading="lazy" src="{{ $guide->image('gallery_2') }}" alt="{{ $guide->imageAlt('gallery_2') }}" width="1600" height="900"><figcaption>{{ $guide->text('gallery_caption_2') }}</figcaption></figure><figure><img loading="lazy" src="{{ $guide->image('gallery_3') }}" alt="{{ $guide->imageAlt('gallery_3') }}" width="1600" height="900"><figcaption>{{ $guide->text('gallery_caption_3') }}</figcaption></figure></div>
<p class="micro">{{ $guide->text('gallery_paragraph_3') }}</p>
</section>
<section class="section-pad" id="packages">
<div class="section-heading"><p class="eyebrow">{{ $guide->text('package_paragraph_1') }}</p><h2>{{ $guide->text('package_heading_1') }}</h2><p>{{ $guide->text('package_paragraph_2') }}</p></div>
<div class="plan-overview">
    <h3>{{ $guide->text('package_overview_heading') }}</h3>
    <ul aria-label="Available suggested day trips">
        @foreach($guide->planner() as $key => $plan)
            <li><a href="#package-detail" data-pick="{{ $key }}">{{ $plan['name'] }}</a><span>{{ $plan['days'] }} {{ $plan['days'] === 1 ? 'day' : 'days' }} &middot; {{ $plan['sub'] }}</span></li>
        @endforeach
    </ul>
</div>
<div class="duration-tabs" role="group" aria-label="Choose itinerary duration"><button data-days="1" aria-pressed="true">1 day <span>Return to Arusha</span></button><button data-days="2" aria-pressed="false">2 days <span>With an overnight option</span></button></div>
<div class="package-layout">
<div class="package-list" id="package-list" role="group" aria-label="Select itinerary"></div>
<article class="package-detail" id="package-detail" aria-live="polite"></article>
</div>
<noscript><p>Choose from the listed itineraries and <a href="{{ route('contact') }}">request your preferred arrangement</a>.</p></noscript>
</section>
<section class="map-section section-pad" id="trip-map">
<div class="section-heading"><p class="eyebrow">{{ $guide->text('map_paragraph_1') }}</p><h2>{{ $guide->text('map_heading_1') }}</h2><p>{{ $guide->text('map_paragraph_2') }}</p></div>
<div class="map-layout">
<div class="map" aria-label="Illustrative area layout">
<svg viewBox="0 0 640 340" aria-hidden="true" preserveAspectRatio="none"><defs><pattern id="hatch" patternUnits="userSpaceOnUse" width="12" height="12"><path d="M-2 2 L2 -2 M0 12 L12 0 M10 14 L14 10" stroke="#8fa180" stroke-width="1" opacity=".32"/></pattern></defs><rect width="640" height="340" fill="#e6ecdb"/><path d="M0 65C132 20 260 20 370 83S590 16 640 15V0H0Z" fill="#b9cba7"/><path d="M10 46 93 6 153 42 212 8 307 89 358 39 447 85 528 20 624 100 640 15 640 0 0 0Z" fill="#8da477" opacity=".69"/><path d="M0 65C132 20 260 20 370 83S590 16 640 15V0H0Z" fill="url(#hatch)"/><path d="M90 220C165 217 215 195 284 207S403 240 555 216" fill="none" stroke="#bdad8c" stroke-width="16" stroke-linecap="round"/><path d="M90 220C165 217 215 195 284 207S403 240 555 216" fill="none" stroke="#faf6e9" stroke-width="2" stroke-dasharray="8 9"/><path d="M96 221Q220 50 280 106" fill="none" stroke="#556B2F" stroke-width="3" stroke-dasharray="8 7"/><path d="M555 216Q590 156 579 86M375 224Q429 292 462 290" fill="none" stroke="#8B4513" stroke-width="3" stroke-dasharray="8 7"/><ellipse cx="281" cy="206" rx="24" ry="14" fill="#70a1a5"/></svg>
<button style="--x:14%;--y:65%" class="map-pin" data-place="city" aria-pressed="true">Arusha</button><button style="--x:44%;--y:30%" class="map-pin" data-place="park" aria-pressed="false">Arusha NP</button><button style="--x:44%;--y:60%" class="map-pin" data-place="foothills" aria-pressed="false">Tengeru</button><button style="--x:68%;--y:84%" class="map-pin" data-place="chemka" aria-pressed="false">Chemka</button><button style="--x:86%;--y:62%" class="map-pin" data-place="moshi" aria-pressed="false">Moshi</button><button style="--x:87%;--y:23%" class="map-pin" data-place="materuni" aria-pressed="false">Materuni</button></div>
<aside class="map-info" id="map-info" aria-live="polite"><p class="eyebrow">City &amp; culture</p><h3>Arusha</h3><p>Markets, museums, Cultural Heritage Centre, coffee shops and artisan experiences make a flexible city route.</p><a class="text-link" href="#packages" data-pick="city">Choose a city itinerary</a></aside>
</div>
</section>
<section class="stay section-pad" id="stay">
<div class="section-heading"><p class="eyebrow">{{ $guide->text('stay_paragraph_1') }}</p><h2>{{ $guide->text('stay_heading_1') }}</h2><p>{{ $guide->text('stay_paragraph_2') }}</p></div>
<div class="stay-grid"><article><span class="badge">Budget</span><h3>{{ $guide->text('stay_heading_2') }}</h3><p>{{ $guide->text('stay_paragraph_3') }}</p></article><article><span class="badge">Mid-range</span><h3>{{ $guide->text('stay_heading_3') }}</h3><p>{{ $guide->text('stay_paragraph_4') }}</p></article><article><span class="badge">Luxury</span><h3>{{ $guide->text('stay_heading_4') }}</h3><p>{{ $guide->text('stay_paragraph_5') }}</p></article></div>
</section>
<section class="transport section-pad"><div><p class="eyebrow">{{ $guide->text('transport_paragraph_1') }}</p><h2>{{ $guide->text('transport_heading_1') }}</h2><p>{{ $guide->text('transport_paragraph_2') }}</p></div><div><h3>{{ $guide->text('transport_heading_2') }}</h3><ul><li>Agreed hotel pickup and drop-off</li><li>Suitable vehicle and guide services</li><li>Entry fees, ranger and activity arrangements where listed</li><li>Agreed meals, drinking water and overnight accommodation</li></ul><p>{{ $guide->text('transport_paragraph_3') }}</p><p class="micro">Check <a class="text-link" href="https://www.tanzaniaparks.go.tz/nationalparks/arusha" target="_blank" rel="noopener">official Arusha National Park information</a> and <a class="text-link" href="https://www.tanzaniaparks.go.tz/tourism/visitor-information/tariff/arusha" target="_blank" rel="noopener">current TANAPA park fees</a> for your dates.</p></div></section>
<section class="guide-next" aria-labelledby="next-trip-heading">
    <h2 id="next-trip-heading">{{ $guide->text('next_trip_heading') }}</h2>
    <p>{{ $guide->text('next_trip_body') }}</p>
    <div class="actions"><a class="btn" href="{{ route('tours.all') }}">Explore Tanzania safari itineraries</a><a class="btn" href="{{ route('kilimanjaro') }}">Plan a Kilimanjaro trek</a><a class="btn" href="{{ route('destinations') }}">Discover Tanzania destinations</a></div>
</section>
<section id="plan" class="quote section-pad">
<div class="quote-intro"><p class="eyebrow cream-text">Let's plan your Arusha experience</p><h2>Tell us what kind of day you want.</h2><p>Select an itinerary, number of travellers and preferred accommodation. Review your enquiry before opening WhatsApp; this form does not take payment or confirm a booking.</p><p class="quote-summary" id="quote-summary" aria-live="polite"></p><a class="white-link" href="{{ url('/contact') }}">Prefer our website enquiry form?</a></div>
<noscript><p>JavaScript is disabled. <a class="white-link" href="{{ url('/contact') }}">Contact us to request an itinerary.</a></p></noscript><form id="quote-form" hidden><label for="q-itinerary">Experience</label><select id="q-itinerary" name="experience"></select><label for="q-date">Preferred date (optional)</label><input type="date" id="q-date" name="date"><div class="form-two"><div><label for="q-guests">Travellers</label><input type="number" min="1" max="100" id="q-guests" value="2" name="guests" required></div><div><label for="q-stay">Stay preference</label><select id="q-stay"><option>Accommodation not required</option><option>Budget</option><option>Mid-range</option><option>Luxury</option></select></div></div><label for="q-notes">Other details (optional)</label><textarea id="q-notes" rows="3" maxlength="600" placeholder="Arrival airport, preferred activities or onward match city"></textarea><button type="submit" class="btn light">Open WhatsApp enquiry</button><p class="micro">An enquiry opens your WhatsApp draft. You decide whether to send it. Availability and rates are confirmed separately.</p></form></section>
<section class="section-pad faq" id="faq"><div class="section-heading"><p class="eyebrow">Frequently asked questions</p><h2>Before your adventure</h2></div>
<details><summary>Can I visit Arusha between AFCON 2027 matches?</summary><p>Yes, if your confirmed fixtures and actual travel times allow. Arusha's stadium is planned for the tournament, but match assignments and access must be confirmed by organizers. We are an independent travel company, not a ticket seller.</p></details>
<details><summary>{{ $guide->text('faq_2_question') }}</summary><p>{{ $guide->text('faq_2_answer') }}</p></details>
<details><summary>{{ $guide->text('faq_3_question') }}</summary><p>{{ $guide->text('faq_3_answer') }}</p></details>
<details><summary>{{ $guide->text('faq_4_question') }}</summary><p>{{ $guide->text('faq_4_answer') }}</p></details>
<details><summary>{{ $guide->text('faq_5_question') }}</summary><p>{{ $guide->text('faq_5_answer') }}</p></details>
<details><summary>{{ $guide->text('faq_6_question') }}</summary><p>{{ $guide->text('faq_6_answer') }}</p></details>
<details><summary>{{ $guide->text('faq_airport_q') }}</summary><p>{{ $guide->text('faq_airport_a') }}</p></details>
<details><summary>{{ $guide->text('faq_park_q') }}</summary><p>{{ $guide->text('faq_park_a') }}</p></details>
<details><summary>{{ $guide->text('faq_pack_q') }}</summary><p>{{ $guide->text('faq_pack_a') }}</p></details>
<details><summary>Is a stadium visit included?</summary><p>No. Stadium opening, visitor access and official match schedules must be confirmed. Football event admission and transfers are not automatically included.</p></details>
</section>
</div>
        <script type="application/json" id="arusha-plan-data">{!! json_encode($guide->planner(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) !!}</script>
    </main>
    @include('partials.footer')
</body>
</html>
