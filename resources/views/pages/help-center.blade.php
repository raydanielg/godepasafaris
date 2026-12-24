<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo', [
        'seoTitle' => 'Tanzania Travel Help Center | Booking & Trip Preparation',
        'seoDescription' => 'Practical help for travellers heading to Tanzania: booking support, payments, travel documents, health advice and what to expect on safari.',
        'seoKeywords' => 'Tanzania travel help, safari support, Tanzania travel advice',
    ])
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">
    @include('partials.header')
    <div class="container py-5 mt-5">
        <h1 class="display-4 fw-bold text-center mb-5">Tanzania Travel Help Center</h1>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">
                    <i class="fas fa-book-open fa-3x text-earth mb-3"></i>
                    <h4>Booking Guide</h4>
                    <p class="text-muted">Find out what details to send, how to compare a written quote and when your Tanzania safari is confirmed.</p><a href="{{ route('how.works') }}">Read booking steps</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">
                    <i class="fas fa-shield-alt fa-3x text-earth mb-3"></i>
                    <h4>Safety & Insurance</h4>
                    <p class="text-muted">Check current official travel advice, discuss the itinerary with us and arrange appropriate medical and evacuation insurance before departure.</p><a href="{{ route('faq') }}">Read travel FAQs</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">
                    <i class="fas fa-headset fa-3x text-earth mb-3"></i>
                    <h4>Support</h4>
                    <p class="text-muted">Need help with your dates, airport pickup, an accommodation tier or an existing inquiry? Contact our Arusha team.</p><a href="{{ route('contact') }}">Contact Go Deep Africa</a>
                </div>
            </div>
        </div>
    </div>
    <section class="container pb-5"><h2 class="h4 fw-bold">Before you fly</h2><p>US travelers can check current <a href="https://travel.state.gov/en/international-travel/travel-advisories/tanzania.html">State Department travel advice</a>, <a href="https://visa.immigration.go.tz/guidelines">Tanzania visa requirements</a> and <a href="https://wwwnc.cdc.gov/travel/destinations/traveler/none/tanzania">CDC health guidance</a>. Use our <a href="{{ route('packing-list.index') }}">Tanzania packing list</a> for departure planning.</p></section>
    @include('partials.footer')
    <style>.text-earth { color: #8b4513; }</style>
</body>
</html>
