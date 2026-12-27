@php $atlasRoutes = config('kilimanjaro'); @endphp
<link rel="stylesheet" href="{{ asset('css/kilimanjaro-atlas.css') }}">
<section id="route-comparison-title" aria-labelledby="kili-atlas-title" class="kili-chapter mb-5">
    <div class="kili-visual-atlas" data-kili-atlas>
        <div class="atlas-heading">
            <span class="eyebrow">04 / Find your path</span>
            <h2 id="kili-atlas-title">Kilimanjaro Trail Atlas</h2>
            <p>Explore Kilimanjaro in 3D: seven approaches to Uhuru Peak, 5,895 m. Select a route, rotate the terrain and see illustrated checkpoints through forest, heath, moorland and rocky summit terrain.</p>
        </div>
        <p id="kili-atlas-fallback" class="notes">The interactive terrain requires JavaScript and a supported canvas. The route table and detailed guides below are available on every device.</p>
<div class="visuals" id="kili-atlas-interactive" hidden>
<section class="viewer" aria-label="Interactive route map"><div class="map-title"><b>Kilimanjaro elevation model</b><span class="key" style="--key:#467148"><i aria-hidden="true"></i>Forest</span><span class="key" style="--key:#7b8254"><i aria-hidden="true"></i>Moorland</span><span class="key" style="--key:#a48b76"><i aria-hidden="true"></i>Rock &amp; scree</span><span class="key" style="--key:#d1e4e7"><i aria-hidden="true"></i>Summit ice, illustrative</span></div><div class="camera camera-top" role="group" aria-label="Camera preset"><span class="camera-label">View</span><button id="kili-atlas-oblique" type="button" aria-pressed="true">Oblique</button><button id="kili-atlas-profile" type="button" aria-pressed="false">Side profile</button><button id="kili-atlas-top" type="button" aria-pressed="false">Top-down</button><button id="kili-atlas-above-summit" type="button" aria-pressed="false">Above Uhuru Peak</button></div><div class="scene"><canvas class="canvas" id="kili-atlas-terrain" tabindex="0" role="img" aria-label="Three-dimensional elevation relief with schematic climbing routes. Select numbered route points, use arrow keys to rotate, and plus or minus to zoom.">A text guide to all routes follows the map.</canvas><span class="map-label">Real terrain · approximate trails</span><span class="map-status" id="kili-atlas-view-status"></span></div>
<div class="controls"><div class="actions"><button id="kili-atlas-play" class="primary" type="button">Play ascent</button><button id="kili-atlas-summit" type="button">Jump to summit</button><button id="kili-atlas-left" type="button" aria-label="Rotate map left">Rotate left</button><button id="kili-atlas-right" type="button" aria-label="Rotate map right">Rotate right</button><button id="kili-atlas-zoom-in" type="button" aria-label="Zoom in">Zoom +</button><button id="kili-atlas-zoom-out" type="button" aria-label="Zoom out">Zoom -</button><button id="kili-atlas-reset" type="button">Reset view</button></div><label class="scrub" for="kili-atlas-scrub">Ascent <input id="kili-atlas-scrub" type="range" min="0" max="100" step="1" value="0"><output id="kili-atlas-pct" for="kili-atlas-scrub">0%</output></label></div><figure class="kili-satellite-card mb-0"><img src="{{ asset('images/maps/kilimanjaro-nasa-summit-2004.jpg') }}" alt="Historical photograph of Kibo crater and surrounding summit glaciers from space" loading="lazy"><figcaption><strong>See the real summit from above</strong> NASA ISS photograph of Kilimanjaro, 28 June 2004. <a href="https://science.nasa.gov/earth/mount-kilimanjaro-closeup/">Original image and context</a>. Historic reference; no current ice extent or GPS positions are inferred.</figcaption></figure></section>
<section class="panel" aria-label="Climbing approaches"><div class="micro">Choose an approach</div><label class="micro mt-2" for="kili-atlas-route">Select route</label>
<select class="form-select" id="kili-atlas-route">
@foreach ($atlasRoutes as $slug => $routeInfo)
<option value="{{ $slug }}" data-color="{{ $routeInfo['color'] }}" @selected(request()->query('atlas') === $slug) data-approach="{{ $routeInfo['approach'] }}" data-stay="{{ $routeInfo['stay'] }}" data-duration="{{ $routeInfo['duration'] }}" data-overview="{{ $routeInfo['overview'] }}" data-guide="{{ route('kilimanjaro.route.show', $slug) }}">{{ $routeInfo['name'] }}</option>
@endforeach
</select><div class="route-controls" id="kili-atlas-routes"></div><div class="panel-info"><span class="micro" id="kili-atlas-approach">Southeast approaches</span><h2 id="kili-atlas-route-name">Marangu</h2><p id="kili-atlas-desc"></p><p class="atlas-station-progress" id="kili-atlas-station-progress"></p><progress class="stage-meter" id="kili-atlas-station-meter" value="0" max="100" aria-label="Selected ascent checkpoint progress"></progress><p id="kili-atlas-stage-caption" aria-live="polite"></p><ol class="stages" id="kili-atlas-stages" aria-label="Illustrative checkpoints"></ol><a class="guide-link" id="kili-atlas-guide" href="{{ route('kilimanjaro.routes') }}">Read the detailed route guide</a></div></section>
</div>

        <p class="notes"><strong>Planning preview only.</strong> Real SRTM elevation data with 451 × 369 samples (highest measured grid cell 5,883 m), smoothly shaded with vertical exaggeration. The summit label remains the accepted 5,895 m elevation.  The vegetation and summit ice are illustrative, not satellite or glacier surveys. Station names identify actual camps, huts, gates and summit landmarks, but their mapped positions and connecting trails are approximate; ascent progress does not represent time, elevation or distance. Follow your guide and the confirmed itinerary, not this map.</p>
        <p class="notes sources mb-0">Terrain: <a href="https://registry.opendata.aws/terrain-tiles/">Mapzen Terrain Tiles on AWS</a> (two Skadi HGT tiles, December 2026); SRTM data courtesy of the U.S. Geological Survey. <a href="https://volcano.si.edu/volcano.cfm?vn=222150">Volcanic landmarks</a> and <a href="https://www.tanzaniaparks.go.tz/uploads/publications/en-1633027058-KI.pdf#page=2">Tanzania National Parks trail map</a>.</p>
        <div id="kili-atlas-legend" hidden></div>
    </div>
    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm mt-4">
        <h2 class="fw-bold mb-3">Compare all seven climbing routes</h2>
        <p class="text-muted">Typical ranges, not a confirmed itinerary. Choose a guide for its stages and practical planning notes.</p>
        <div class="table-responsive kili-route-table-wrap" tabindex="0" role="region" aria-label="Route comparison table">
            <table class="table align-middle mb-0">
                <thead><tr><th scope="col">Route</th><th scope="col">Approach</th><th scope="col">Overnights</th><th scope="col">Typical duration</th></tr></thead>
                <tbody>@foreach ($atlasRoutes as $slug => $routeInfo)
                    <tr><th scope="row"><a href="{{ route('kilimanjaro.route.show', $slug) }}">{{ $routeInfo['name'] }}</a></th><td>{{ $routeInfo['approach'] }}</td><td>{{ $routeInfo['stay'] }}</td><td>{{ $routeInfo['duration'] }}</td></tr>
                @endforeach</tbody>
            </table>
        </div>
    </div>
</section>
<script type="module" src="{{ asset('js/kilimanjaro-atlas.js') }}"></script>
