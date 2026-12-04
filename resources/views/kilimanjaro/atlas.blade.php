@php($atlasRoutes = config('kilimanjaro'))
<section class="bg-white p-4 p-md-5 rounded-4 shadow-sm mb-5" aria-labelledby="route-comparison-title">
    <h2 id="route-comparison-title" class="fw-bold mb-4">Compare Kilimanjaro routes</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th scope="col">Route</th><th scope="col">What to expect</th></tr></thead>
            <tbody>
                @foreach ($atlasRoutes as $slug => [$name, $description, $color])
                    <tr>
                        <th scope="row">
                            <a href="{{ route('kilimanjaro.route.show', $slug) }}">{{ $name }}</a>

                        </th>
                        <td>{{ $description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <form id="kili-atlas-form" class="mt-4" hidden data-module="{{ asset('js/kilimanjaro-atlas.js') }}">
        <label for="kili-atlas-route" class="form-label">Route to highlight</label>
        <div class="d-flex gap-2 flex-wrap">
            <select class="form-select w-auto" id="kili-atlas-route">
                @foreach ($atlasRoutes as $slug => [$name, $description, $color])
                    <option value="{{ $slug }}" data-color="{{ $color }}" @selected(request()->query('atlas') === $slug)>{{ $name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-earth" id="kili-atlas-open" aria-expanded="false" aria-controls="kili-atlas">Explore Kilimanjaro in 3D</button>
        </div>
        <p class="mt-2 mb-0" id="kili-atlas-status" role="status"></p>
    </form>

    <div id="kili-atlas" class="mt-4" hidden>
        <div class="d-flex flex-wrap gap-2 mb-2" role="group" aria-label="Atlas controls">
            <button type="button" class="btn btn-outline-dark" data-atlas-action="oblique">Oblique</button>
            <button type="button" class="btn btn-outline-dark" data-atlas-action="side">Side profile</button>
            <button type="button" class="btn btn-outline-dark" data-atlas-action="top">Top-down</button>
            <button type="button" class="btn btn-outline-dark" data-atlas-action="left" aria-label="Rotate left">↶</button>
            <button type="button" class="btn btn-outline-dark" data-atlas-action="right" aria-label="Rotate right">↷</button>
            <button type="button" class="btn btn-outline-dark" data-atlas-action="in" aria-label="Zoom in">+</button>
            <button type="button" class="btn btn-outline-dark" data-atlas-action="out" aria-label="Zoom out">−</button>
            <button type="button" class="btn btn-outline-dark" data-atlas-action="reset">Reset view</button>
            <button type="button" class="btn btn-outline-dark" id="kili-atlas-close">Close map</button>
        </div>
        <p id="kili-atlas-help" class="small text-muted">Drag to rotate or tilt. With the map focused, use the arrow keys, +, − or Home. Touchscreen users can drag and use the zoom buttons.</p>
        <canvas class="w-100 rounded-3 d-block" style="height: clamp(280px, 55vw, 520px); touch-action: none;"
            tabindex="0" aria-label="Illustrative 3D mountain atlas" aria-describedby="kili-atlas-help kili-atlas-note">Use the route comparison above to explore each approach.</canvas>
        <ul class="list-inline small mt-2 mb-1" aria-label="Route colours">
            @foreach ($atlasRoutes as $slug => [$name, $description, $color])
                <li class="list-inline-item px-2 rounded text-dark" style="background: {{ $color }}" data-atlas-route="{{ $slug }}">{{ $name }}</li>
            @endforeach
        </ul>
        <p id="kili-atlas-note" class="small text-muted mb-0">Illustrative terrain, trails and vegetation, for trip planning. Green indicates montane forest, olive indicates heath and moorland. Use official maps and your guide for navigation.</p>
    </div>
</section>
<script>
(() => {
    const form = document.getElementById('kili-atlas-form');
    const route = document.getElementById('kili-atlas-route');
    const open = document.getElementById('kili-atlas-open');
    const panel = document.getElementById('kili-atlas');
    const status = document.getElementById('kili-atlas-status');
    const canvas = panel.querySelector('canvas');
    let atlas;

    form.hidden = false;
    form.addEventListener('submit', async event => {
        event.preventDefault();
        open.disabled = true;
        status.textContent = 'Loading atlas…';
        try {
            const { createAtlas } = await import(form.dataset.module);
            panel.hidden = false;
            atlas ??= createAtlas(panel, route);
            atlas.update();
            open.setAttribute('aria-expanded', 'true');
            status.textContent = '';
            canvas.focus();
        } catch {
            panel.hidden = true;
            status.textContent = 'The 3D atlas is unavailable. You can still compare routes or enquire below.';
        } finally {
            open.disabled = false;
        }
    });
    route.addEventListener('change', () => {
        if (!panel.hidden) atlas.update();
    });
    document.getElementById('kili-atlas-close').addEventListener('click', () => {
        panel.hidden = true;
        open.setAttribute('aria-expanded', 'false');
        open.focus();
    });
})();
</script>
