<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <priority>1.0</priority>
        <changefreq>daily</changefreq>
    </url>
    <url>
        <loc>{{ route('tours.all') }}</loc>
        <priority>0.9</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc>{{ route('safari') }}</loc>
        <priority>0.9</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc>{{ route('kilimanjaro') }}</loc>
        <priority>0.9</priority>
        <changefreq>weekly</changefreq>
    </url>
    {{-- Kilimanjaro sub-pages: high-intent commercial and research queries
         (route comparison, pricing, packing, group dates). Each has its own
         unique title/description, so they are worth indexing separately. --}}
    <url>
        <loc>{{ route('kilimanjaro.routes') }}</loc>
        <priority>0.9</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>{{ route('kilimanjaro.private-tours') }}</loc>
        <priority>0.9</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>{{ route('kilimanjaro.group-departures') }}</loc>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc>{{ route('kilimanjaro.packing-list') }}</loc>
        <priority>0.8</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>{{ route('kilimanjaro.why-us') }}</loc>
        <priority>0.7</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>{{ route('kilimanjaro.other-mountains') }}</loc>
        <priority>0.7</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>{{ route('kilimanjaro.articles') }}</loc>
        <priority>0.6</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc>{{ route('blog') }}</loc>
        <priority>0.8</priority>
        <changefreq>daily</changefreq>
    </url>
    <url>
        <loc>{{ route('contact') }}</loc>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('about') }}</loc>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('destinations') }}</loc>
        <priority>0.9</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc>{{ route('zanzibar') }}</loc>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc>{{ route('cultural.index') }}</loc>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc>{{ route('circuits.index') }}</loc>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc>{{ route('impact') }}</loc>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('packing-list.index') }}</loc>
        <priority>0.6</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>{{ route('testimonials') }}</loc>
        <priority>0.6</priority>
    </url>
    <url>
        <loc>{{ route('faq') }}</loc>
        <priority>0.5</priority>
    </url>
    <url>
        <loc>{{ route('how.works') }}</loc>
        <priority>0.5</priority>
    </url>
    {{-- Support and policy pages. Low priority, but they are real indexable
         pages and Google treats visible contact/policy pages as trust signals
         for a business that takes bookings and payments. --}}
    <url>
        <loc>{{ route('help.center') }}</loc>
        <priority>0.5</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>{{ route('privacy') }}</loc>
        <priority>0.3</priority>
        <changefreq>yearly</changefreq>
    </url>
    <url>
        <loc>{{ route('terms') }}</loc>
        <priority>0.3</priority>
        <changefreq>yearly</changefreq>
    </url>

    @foreach($packingCategories as $category)
    <url>
        <loc>{{ route('packing-list.category', $category) }}</loc>
        <priority>0.5</priority>
        <changefreq>monthly</changefreq>
    </url>
    @endforeach

    @foreach($packingLists as $packingList)
    <url>
        <loc>{{ route('packing-list.show', $packingList->slug) }}</loc>
        @if($packingList->updated_at)<lastmod>{{ $packingList->updated_at->tz('UTC')->toAtomString() }}</lastmod>@endif
        <priority>0.5</priority>
    </url>
    @endforeach

    @foreach($styles as $style)
    <url>
        <loc>{{ route('styles.' . $style) }}</loc>
        <priority>0.6</priority>
    </url>
    @endforeach

    @foreach($destinations as $destination)
    <url>
        <loc>{{ route('destinations.show', $destination->slug) }}</loc>
        @if($destination->updated_at)<lastmod>{{ $destination->updated_at->tz('UTC')->toAtomString() }}</lastmod>@endif
        <priority>0.8</priority>
    </url>
    @endforeach

    @foreach($cultural as $experience)
    <url>
        <loc>{{ route('cultural.show', $experience->slug) }}</loc>
        @if($experience->updated_at)<lastmod>{{ $experience->updated_at->tz('UTC')->toAtomString() }}</lastmod>@endif
        <priority>0.7</priority>
    </url>
    @endforeach

    @foreach($circuits as $circuit)
    <url>
        <loc>{{ route('circuits.show', $circuit) }}</loc>
        <priority>0.7</priority>
    </url>
    @endforeach

    @foreach($safaris as $safari)
    <url>
        <loc>{{ route('safari.show', $safari->slug) }}</loc>
        @if($safari->updated_at)<lastmod>{{ $safari->updated_at->tz('UTC')->toAtomString() }}</lastmod>@endif
        <priority>0.8</priority>
    </url>
    @endforeach

    @foreach($kilis as $kili)
    <url>
        <loc>{{ route('kilimanjaro.show', $kili->slug) }}</loc>
        @if($kili->updated_at)<lastmod>{{ $kili->updated_at->tz('UTC')->toAtomString() }}</lastmod>@endif
        <priority>0.8</priority>
    </url>
    @endforeach

    <url>
        <loc>{{ route('blog.show', 'discover-arusha') }}</loc>
        <priority>0.7</priority>
        <changefreq>monthly</changefreq>
    </url>

    @foreach($posts as $post)
    @continue($post->slug === 'discover-arusha')
    <url>
        <loc>{{ route('blog.show', $post->slug) }}</loc>
        @if($post->updated_at)<lastmod>{{ $post->updated_at->tz('UTC')->toAtomString() }}</lastmod>@endif
        <priority>0.7</priority>
    </url>
    @endforeach

    @foreach($routes as $route)
    <url>
        <loc>{{ route('kilimanjaro.route.show', $route) }}</loc>
        <priority>0.7</priority>
    </url>
    @endforeach
</urlset>
