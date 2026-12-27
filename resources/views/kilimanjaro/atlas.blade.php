@php $atlasRoutes = config('kilimanjaro'); @endphp
<link rel="stylesheet" href="{{ asset('css/kilimanjaro-atlas.css') }}">
<link rel="stylesheet" href="{{ asset('css/kilimanjaro-journey.css') }}">
<section id="route-comparison-title" class="kili-immersive" data-kili-atlas data-kili-scroll-atlas aria-labelledby="kili-atlas-title">
    <div class="kili-scroll-sequence" data-kili-scroll-sequence>
        <div class="kili-mountain-stage">
            <div class="kili-map-bg">
                <img class="kili-map-fallback" src="{{ asset('images/maps/kilimanjaro-nasa-zones-2017.jpg') }}" alt="" fetchpriority="high">
                <canvas id="kili-atlas-terrain" class="kili-background-terrain" tabindex="0" role="img" aria-label="Kilimanjaro three-dimensional elevation relief and approximate ascent routes. Scroll to reveal each route stage.">The complete route comparison and route guides follow this interactive journey.</canvas>
                <canvas class="kili-camera-transition" data-kili-camera-transition aria-hidden="true"></canvas>
                <img class="kili-map-intro-photo" src="{{ asset('images/maps/kilimanjaro-aerial-raidarmax.jpg') }}" alt="Mount Kilimanjaro rising above cloud, seen from the air" width="1280" height="853" fetchpriority="high">
                <div class="kili-map-veil" aria-hidden="true"></div>
                <div class="kili-map-haze" aria-hidden="true"></div>
            </div>
            <div class="kili-mountain-labels" aria-hidden="true">
                <span>KILIMANJARO NATIONAL PARK · TANZANIA</span>
                <span>5,895 m / 19,340 ft</span><span data-kili-zone-name>Cultivated foothills</span>
            </div>
            <div class="kili-live-station" data-kili-live-station aria-hidden="true">
                <span data-kili-live-route>LEMOSHO</span>
                <strong data-kili-live-name>Western trailhead</strong>
                <span data-kili-live-progress>Station 1</span>
                <div class="kili-live-bar"><i></i></div>
            </div>
            <nav class="kili-zone-tabs" aria-label="Explore five mountain vegetation zones">
                <button type="button" data-kili-zone aria-pressed="true">01 · Cultivated foothills</button>
                <button type="button" data-kili-zone aria-pressed="false">02 · Montane rainforest</button>
                <button type="button" data-kili-zone aria-pressed="false">03 · Heath &amp; moorland</button>
                <button type="button" data-kili-zone aria-pressed="false">04 · Alpine desert</button>
                <button type="button" data-kili-zone aria-pressed="false">05 · Arctic summit</button>
            </nav>
            <div class="kili-immersive-credit kili-immersive-terrain-credit">NASA EO-1 image · 20 Jan 2017 · SRTM elevation · approximate routes</div>
            <div class="kili-immersive-credit kili-immersive-photo-credit">Photo: <a href="https://commons.wikimedia.org/wiki/File:Mount_Kilimanjaro_Aerial_View_on_a_Cloudy_Background.JPG">Raidarmax</a> · <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a> (cropped/shaded for display)</div>
        </div>
        <div class="kili-scroll-chapters">
            <article class="kili-scroll-chapter kili-intro-chapter">
                <div class="kili-scroll-copy">
                    <p class="kili-scroll-eyebrow">Go Deep Africa Safari · Expedition journal 01</p>
                    <h1 id="kili-atlas-title">Climb Mount<br>Kilimanjaro.</h1>
                    <p class="kili-scroll-lead">A mountain above the clouds. A journey from Tanzania’s forests to Africa’s highest point. Beneath this real view, explore the mountain itself as the terrain emerges with every scroll.</p>
                    <a class="kili-scroll-down" href="#kili-mountain-awakens"><span aria-hidden="true">↓</span> Scroll to begin the ascent</a>
                    <a class="kili-skip-link" href="#kili-route-guide">Skip to routes and itineraries</a>
                </div>
            </article>
            <article class="kili-scroll-chapter" id="kili-mountain-awakens">
                <div class="kili-scroll-copy">
                    <p class="kili-scroll-eyebrow">01 / Cultivated foothills</p>
                    <h2>The mountain begins among people.</h2>
                    <p>On Kilimanjaro's lower slopes, farms, homes and Chagga communities share a landscape shaped by volcanic soil. Coffee and bananas grow beneath scattered trees. Many climbers travel through these foothills on the way to the trailhead, where the walking journey begins.</p>
                    <p class="kili-zone-elevation">Lower slopes · beneath the forest belt</p>
                </div>
            </article>
            <article class="kili-scroll-chapter">
                <div class="kili-scroll-copy">
                    <p class="kili-scroll-eyebrow">02 / Montane rainforest</p>
                    <h2>Into the green heart of Kilimanjaro.</h2>
                    <p>As you climb into the forest belt, the air becomes cooler and trees shelter the rocky path. Mosses, ferns and dripping leaves line the trail. The dark-green ring seen from the air is the forest that embraces the mountain's lower slopes.</p>
                    <p class="kili-zone-elevation">Approx. 1,800–2,800 m · varies by slope</p>
                </div>
            </article>
            <article class="kili-scroll-chapter">
                <div class="kili-scroll-copy">
                    <p class="kili-scroll-eyebrow">03 / Heath and moorland</p>
                    <h2>Above the trees, room to breathe.</h2>
                    <p>The forest opens into heaths, ridges and windswept moorland. Giant groundsels and lobelias are characteristic of the higher terrain. Farther uphill, the volcanic shapes of Shira, Mawenzi and Kibo become easier to appreciate.</p>
                    <p class="kili-zone-elevation">Approx. 2,800–4,000 m · varying boundaries</p>
                </div>
            </article>
            <article class="kili-scroll-chapter">
                <div class="kili-scroll-copy">
                    <p class="kili-scroll-eyebrow">04 / Alpine desert</p>
                    <h2>The quieter world of rock and wind.</h2>
                    <p>Vegetation thins into exposed rock, ash and scree. The landscape can look almost lifeless, and weather can shift quickly. With less oxygen and long days on the trail, steady pacing and acclimatization matter more than how fast you can walk.</p>
                    <p class="kili-zone-elevation">Above roughly 4,000 m · exposed high slopes</p>
                </div>
            </article>
            <article class="kili-scroll-chapter">
                <div class="kili-scroll-copy">
                    <p class="kili-scroll-eyebrow">05 / Arctic summit zone</p>
                    <h2>Where rock meets ice and sky.</h2>
                    <p>Kibo's crater and the final ridge towards Uhuru Peak rise above the surrounding slopes. At Africa's highest point, thin air, cold and wind are part of the experience. Snow and ice conditions change, and every summit attempt depends on health, weather and the guide's judgment.</p>
                    <p class="kili-zone-elevation">Uhuru Peak · 5,895 m / 19,340 ft</p>
                </div>
            </article>
            <article class="kili-scroll-chapter kili-route-chapter">
                <div class="kili-scroll-copy">
                    <p class="kili-scroll-eyebrow">06 / Find your path</p>
                    <h2>The climb begins below the clouds.</h2>
                    <p>Follow the selected route as it appears on the terrain. Every numbered point marks a named trailhead, camp, hut or landmark. Scroll slowly to see each checkpoint reveal itself as the path moves upwards.</p>
                </div>
            </article>
            <article class="kili-scroll-chapter kili-route-chapter">
                <div class="kili-scroll-copy">
                    <p class="kili-scroll-eyebrow">07 / Where the sky begins</p>
                    <h2>Seven paths to one summit.</h2>
                    <p>Seven approaches lead towards the crater rim, each with a different rhythm and character. Walking time, sleeping elevations and rest depend on the chosen itinerary. The summit is never guaranteed; a safe descent is part of every successful expedition.</p>
                    <a class="kili-scroll-primary" href="#kili-route-guide">Compare seven climbing routes <span aria-hidden="true">↗</span></a>
                </div>
            </article>
        </div>
    </div>
    <div class="container kili-route-reading py-5" id="kili-route-guide">
        <div class="kili-route-guide-intro">
            <span class="kili-editorial-kicker">06 / Explore the mountain</span>
            <h2 class="kili-editorial-heading">Seven paths to one summit</h2>
            <p>Explore Kilimanjaro in 3D and compare the seven approaches. Choose a route and use the optional map controls to study specific stages, or read its detailed route guide.</p>
            <p id="kili-atlas-fallback">The interactive mountain is an elevation model. If JavaScript or canvas is unavailable, use the route comparison and individual guides below.</p>
        </div>
        <div id="kili-atlas-interactive" class="kili-optional-explorer" hidden>
            <details>
                <summary>Explore a different route or camera view</summary>
                <div class="kili-explorer-controls">
                    <label for="kili-atlas-route">Route</label>
                    <select class="form-select" id="kili-atlas-route">
                    @foreach ($atlasRoutes as $slug => $routeInfo)
                    <option value="{{ $slug }}" data-color="{{ $routeInfo['color'] }}" @selected(request()->query('atlas','lemosho') === $slug) data-approach="{{ $routeInfo['approach'] }}" data-stay="{{ $routeInfo['stay'] }}" data-duration="{{ $routeInfo['duration'] }}" data-overview="{{ $routeInfo['overview'] }}" data-guide="{{ route('kilimanjaro.route.show', $slug) }}">{{ $routeInfo['name'] }}</option>
                    @endforeach
                    </select>
                    <span class="micro" id="kili-atlas-approach"></span>
                    <div class="route-controls" id="kili-atlas-routes" hidden></div>
                    <div class="kili-camera-actions" role="group" aria-label="Camera preset">
                        <button id="kili-atlas-oblique" type="button" aria-pressed="true">Oblique</button><button id="kili-atlas-profile" type="button" aria-pressed="false">Side profile</button><button id="kili-atlas-top" type="button" aria-pressed="false">Top-down</button><button id="kili-atlas-above-summit" type="button" aria-pressed="false">Above Uhuru Peak</button>
                    </div>
                    <div class="kili-camera-actions"><button id="kili-atlas-play" type="button">Play ascent</button><button id="kili-atlas-summit" type="button">Jump to summit</button><button id="kili-atlas-left" type="button">Rotate left</button><button id="kili-atlas-right" type="button">Rotate right</button><button id="kili-atlas-zoom-in" type="button">Zoom +</button><button id="kili-atlas-zoom-out" type="button">Zoom −</button><button id="kili-atlas-reset" type="button">Reset view</button></div>
                    <label for="kili-atlas-scrub">Ascent <input type="range" id="kili-atlas-scrub" min="0" max="100" step="1" value="0"><output id="kili-atlas-pct" for="kili-atlas-scrub">0%</output></label>
                    <p id="kili-atlas-view-status"></p>
                    <h3 id="kili-atlas-route-name">Lemosho</h3><p id="kili-atlas-desc"></p>
                    <p id="kili-atlas-station-progress"></p><progress id="kili-atlas-station-meter" value="0" max="100" aria-label="Approximate ascent progress"></progress><p id="kili-atlas-stage-caption" aria-live="polite"></p>
                    <ol id="kili-atlas-stages" class="kili-minimal-stages" aria-label="Illustrative checkpoints"></ol><a id="kili-atlas-guide" href="{{ route('kilimanjaro.routes') }}">Read the detailed route guide</a>
                    <p><a href="#route-comparison-title" data-kili-return-to-map>Return to the mountain view</a></p>
                </div>
            </details>
        </div>
        <p class="small text-muted"><strong>Planning preview only.</strong> Real SRTM elevation data with 451 × 369 samples and approximately 1.4× vertical scale (highest sampled cell 5,883 m; accepted summit elevation 5,895 m). The central 30 × 50 km swath uses the natural-color EO-1 ALI satellite acquisition dated January 20, 2017, registered in UTM zone 37S; outside that coverage the surface is shaded elevation relief. This is a historical scene, not current ice or vegetation mapping. Route geometry is approximate. Station names refer to real places, but their mapped positions and connecting trails are approximate. Follow your guide and confirmed itinerary, not this preview.</p>
        <p class="small text-muted">Terrain: <a href="https://registry.opendata.aws/terrain-tiles/">Mapzen Terrain Tiles on AWS</a> (USGS SRTM); <a href="https://volcano.si.edu/volcano.cfm?vn=222150">volcanic landmarks</a> and <a href="https://www.tanzaniaparks.go.tz/uploads/publications/en-1633027058-KI.pdf#page=2">Tanzania National Parks trail map</a>. Static fallback (2017): <a href="https://science.nasa.gov/earth/earth-observatory/the-zones-of-kilimanjaro-89605/">NASA Earth Observatory / Jesse Allen using EO-1 ALI data</a>, not current snow conditions.</p>
        <div id="kili-atlas-legend" hidden></div>
        <div class="kili-route-table-wrap table-responsive" tabindex="0" role="region" aria-label="Route comparison table">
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
