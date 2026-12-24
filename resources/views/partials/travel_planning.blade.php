@php $planning = is_array($planning ?? null) ? $planning : config('travel_planning.' . ($planningKey ?? ''), []); @endphp
@if(!empty($planning['heading']))
<section class="py-5" style="background:#fdfaf5;color:#3e2723;" aria-label="{{ $planning['heading'] }}">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <h2 class="h3 fw-bold mb-3">{{ $planning['heading'] }}</h2>
                <p class="mb-4 text-muted">{{ $planning['intro'] }}</p>
                <a href="{{ route('contact') }}" class="btn rounded-pill fw-bold text-white px-4 py-2" style="background:#8b4513;">Request an itinerary and quote</a>
            </div>
            <div class="col-lg-8">
                @foreach($planning['items'] as $item)
                    <article class="p-3 p-md-4 mb-3 rounded-4 bg-white border">
                        <h3 class="h5 fw-bold">{{ $item[0] }}</h3>
                        <p class="mb-0 text-muted">{{ $item[1] }}</p>
                    </article>
                @endforeach
                <div class="d-flex flex-wrap gap-3">
                    <a class="fw-semibold" style="color:#8b4513;" href="{{ route('safari') }}">Compare safari packages</a>
                    <a class="fw-semibold" style="color:#8b4513;" href="{{ route('destinations') }}">Explore Tanzania destinations</a>
                    <a class="fw-semibold" style="color:#8b4513;" href="{{ route('zanzibar') }}">Safari and Zanzibar</a>
                    <a class="fw-semibold" style="color:#8b4513;" href="{{ route('faq') }}">Travel FAQs</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
