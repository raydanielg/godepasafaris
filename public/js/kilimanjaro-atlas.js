import { DEM } from './kilimanjaro-elevation.js';

const bounds = DEM.bounds;
const kmPerDegree = 111.2;
const kmPerLongitude = kmPerDegree * Math.cos(bounds.north * Math.PI / 180);
const eastSpan = (bounds.east - bounds.west) * kmPerLongitude;
const southSpan = (bounds.north - bounds.south) * kmPerDegree;
const verticalScale = 1.35;
const background = [28, 39, 41];
const clamp = (value, min, max) => Math.max(min, Math.min(max, value));
const mix = (start, end, fraction) => start + (end - start) * fraction;
const toWorld = ([longitude, latitude]) => [
    (longitude - bounds.west) * kmPerLongitude - eastSpan / 2,
    (bounds.north - latitude) * kmPerDegree - southSpan / 2,
];

// Approximate corridors traced from the park route map and published itinerary stages.
// These points are an illustration for comparing approaches, not a record of GPS tracks.
const uhuru = [37.3556, -3.0674];
const shira2 = [37.282, -3.068];
const barranco = [37.332, -3.095];
const kiboHut = [37.395, -3.080];
const southernTraverse = [[37.305, -3.066], [37.320, -3.068], [37.321, -3.083], barranco];
const barafuApproach = [[37.343, -3.099], [37.355, -3.106], [37.367, -3.106], [37.380, -3.099], [37.372, -3.086], [37.362, -3.071], uhuru];
const easternRim = [[37.383, -3.074], [37.371, -3.065], [37.363, -3.069], uhuru];
const westernForest = [[37.102, -3.037], [37.140, -3.047], [37.167, -3.059], [37.213, -3.061], [37.246, -3.061], shira2];
const paths = {
    machame: [[37.241, -3.169], [37.243, -3.140], [37.245, -3.113], [37.252, -3.091], [37.245, -3.075], shira2, ...southernTraverse, ...barafuApproach],
    lemosho: [...westernForest, ...southernTraverse, ...barafuApproach],
    marangu: [[37.518, -3.224], [37.502, -3.200], [37.510, -3.180], [37.494, -3.166], [37.466, -3.158], [37.436, -3.137], [37.424, -3.110], [37.411, -3.091], kiboHut, ...easternRim],
    rongai: [[37.488, -2.975], [37.467, -2.995], [37.447, -3.019], [37.444, -3.033], [37.455, -3.047], [37.450, -3.077], [37.429, -3.084], kiboHut, ...easternRim],
    umbwe: [[37.309, -3.193], [37.311, -3.170], [37.315, -3.142], [37.318, -3.123], [37.325, -3.107], barranco, ...barafuApproach],
    northern: [...westernForest, [37.290, -3.055], [37.299, -3.040], [37.307, -3.020], [37.333, -3.010], [37.365, -3.010], [37.394, -3.019], [37.411, -3.035], [37.399, -3.054], [37.385, -3.061], ...easternRim],
    shira: [[37.162, -3.019], [37.195, -3.027], [37.216, -3.041], [37.242, -3.052], [37.263, -3.059], shira2, ...southernTraverse, ...barafuApproach],
};
const landmarks = [
    ['Shira Plateau', [37.230, -3.066]],
    ['Kibo · Uhuru Peak', uhuru],
    ['Mawenzi', [37.455, -3.093]],
];
const palette = [
    [1000, [139, 142, 104]],
    [1550, [111, 128, 85]],
    [1900, [58, 101, 67]],
    [2500, [48, 87, 57]],
    [3100, [113, 116, 75]],
    [3700, [153, 135, 97]],
    [4500, [145, 128, 110]],
    [5350, [151, 140, 128]],
    [5800, [198, 191, 179]],
];

function unpackTerrain() {
    const bytes = Uint8Array.from(atob(DEM.samples), character => character.charCodeAt(0));
    if (bytes.length !== DEM.columns * DEM.rows * 2) throw new Error('Incomplete elevation data');
    return new DataView(bytes.buffer);
}

function terrainSurface() {
    const data = unpackTerrain();
    const { columns, rows } = DEM;
    const stepX = eastSpan / (columns - 1);
    const stepZ = southSpan / (rows - 1);
    const heightAt = (column, row) => data.getUint16((row * columns + column) * 2);

    function elevation(x, z) {
        const column = clamp((x + eastSpan / 2) / stepX, 0, columns - 1);
        const row = clamp((z + southSpan / 2) / stepZ, 0, rows - 1);
        const left = Math.min(columns - 2, Math.floor(column));
        const top = Math.min(rows - 2, Math.floor(row));
        const north = mix(heightAt(left, top), heightAt(left + 1, top), column - left);
        const south = mix(heightAt(left, top + 1), heightAt(left + 1, top + 1), column - left);
        return mix(north, south, row - top);
    }

    const surfaceHeight = (metres) => (metres - 1150) * verticalScale / 1000;
    const vertices = [];
    const faces = [];
    for (let row = 0; row < rows; row++) {
        for (let column = 0; column < columns; column++) {
            const x = column * stepX - eastSpan / 2;
            const z = row * stepZ - southSpan / 2;
            const corner = row * columns + column;
            const height = heightAt(column, row);
            vertices.push([x, surfaceHeight(height), z]);
            if (column === columns - 1 || row === rows - 1) continue;

            const east = heightAt(column + 1, row);
            const south = heightAt(column, row + 1);
            const southeast = heightAt(column + 1, row + 1);
            const average = (height + east + south + southeast) / 4;
            const nx = surfaceHeight((height + south - east - southeast) / 2 + 1150) / stepX;
            const nz = surfaceHeight((height + east - south - southeast) / 2 + 1150) / stepZ;
            const northWestLight = (-0.56 * nx + 0.76 - 0.32 * nz) / Math.hypot(nx, 1, nz);
            const shade = 0.53 + 0.60 * Math.max(0, northWestLight);
            const edgeDistance = Math.min(eastSpan / 2 - Math.abs(x + stepX / 2), southSpan / 2 - Math.abs(z + stepZ / 2));
            const fade = clamp(edgeDistance / 3.2, 0, 1);
            const vegetationShift = 135 * Math.sin(x * 0.41) * Math.cos(z * 0.35);
            const color = terrainColor(average + vegetationShift * (average < 3500), shade, fade);
            faces.push({ index: [corner, corner + 1, corner + columns + 1, corner + columns], color });
        }
    }

    const toSurface = ([x, z], lift = 0) => [x, surfaceHeight(elevation(x, z)) + lift, z];
    return { vertices, faces, toSurface };
}

function terrainColor(height, shade, opacity) {
    const boundary = palette.findIndex(([altitude]) => altitude >= height);
    const upper = boundary < 0 ? palette.length - 1 : Math.max(1, boundary);
    const [low, start] = palette[upper - 1];
    const [high, end] = palette[upper];
    const fraction = clamp((height - low) / (high - low), 0, 1);
    const channels = start.map((channel, i) => Math.round(mix(background[i], mix(channel, end[i], fraction) * shade, opacity)));
    return 'rgb(' + channels.join(',') + ')';
}

function makeRouteSegments(toSurface) {
    return Object.entries(paths).flatMap(([route, coordinates]) => {
        const points = coordinates.map(toWorld);
        return points.slice(1).flatMap(([x, z], index) => {
            const [fromX, fromZ] = points[index];
            const count = Math.max(1, Math.ceil(Math.hypot(x - fromX, z - fromZ) / 0.22));
            const interpolate = fraction => toSurface([mix(fromX, x, fraction), mix(fromZ, z, fraction)], 0.19);
            return Array.from({ length: count }, (_, i) => ({
                route,
                points: [interpolate(i / count), interpolate((i + 1) / count)],
            }));
        });
    });
}

export function createAtlas(panel, select) {
    const canvas = panel.querySelector('canvas');
    const ctx = canvas.getContext('2d', { alpha: false });
    if (!ctx) throw new Error('Canvas unavailable');

    const { vertices, faces, toSurface } = terrainSurface();
    const segments = makeRouteSegments(toSurface);
    const labels = landmarks.map(([label, coordinate]) => [label, toSurface(toWorld(coordinate), 0.28)]);
    const colors = Object.fromEntries([...select.options].map(option => [option.value, option.dataset.color]));
    const initial = { yaw: -0.12, pitch: 0.58, zoom: 1 };
    const view = { ...initial };
    let frame;
    let drag;

    function draw() {
        if (panel.hidden) return;
        const { width, height } = canvas.getBoundingClientRect();
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        const pixelWidth = Math.round(width * ratio);
        const pixelHeight = Math.round(height * ratio);
        if (canvas.width !== pixelWidth || canvas.height !== pixelHeight) {
            canvas.width = pixelWidth;
            canvas.height = pixelHeight;
        }
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        ctx.fillStyle = 'rgb(' + background.join(',') + ')';
        ctx.fillRect(0, 0, width, height);

        const scale = Math.min(width / 61, height / 32) * view.zoom;
        const sinYaw = Math.sin(view.yaw);
        const cosYaw = Math.cos(view.yaw);
        const sinPitch = Math.sin(view.pitch);
        const cosPitch = Math.cos(view.pitch);
        function project([x, y, z]) {
            const across = x * cosYaw - z * sinYaw;
            const forward = x * sinYaw + z * cosYaw;
            return [
                width / 2 + across * scale,
                height * 0.56 + (forward * sinPitch - y * cosPitch) * scale,
                forward * cosPitch + y * sinPitch,
            ];
        }

        const projected = vertices.map(project);
        const selected = select.value;
        const objects = faces.map(({ index, color }) => {
            const points = index.map(vertex => projected[vertex]);
            const depth = (points[0][2] + points[1][2] + points[2][2] + points[3][2]) / 4;
            return { points, depth, color };
        });
        for (const { route, points } of segments) {
            const [from, to] = points.map(project);
            const depth = (from[2] + to[2]) / 2;
            objects.push({ points: [from, to], depth, route, color: colors[route] });
        }
        objects.sort((a, b) => a.depth - b.depth || Number(a.route === selected) - Number(b.route === selected));

        for (const item of objects) {
            const [[x, y], ...remaining] = item.points;
            ctx.beginPath();
            ctx.moveTo(x, y);
            for (const [px, py] of remaining) ctx.lineTo(px, py);
            if (item.route) {
                const highlighted = item.route === selected;
                ctx.globalAlpha = highlighted ? 1 : 0.65;
                ctx.strokeStyle = item.color;
                ctx.lineWidth = highlighted ? 3.4 : 1.7;
                ctx.lineCap = 'round';
                ctx.stroke();
                ctx.globalAlpha = 1;
            } else {
                ctx.closePath();
                ctx.fillStyle = item.color;
                ctx.strokeStyle = item.color;
                ctx.lineWidth = 0.65;
                ctx.fill();
                ctx.stroke();
            }
        }

        ctx.textAlign = 'center';
        ctx.lineJoin = 'round';
        ctx.font = '600 ' + (width < 500 ? 10 : 13) + 'px system-ui';
        ctx.lineWidth = 3.5;
        ctx.strokeStyle = '#20282a';
        ctx.fillStyle = '#fff9ec';
        for (const [label, position] of labels) {
            const [x, y] = project(position);
            ctx.strokeText(label, x, y - 9);
            ctx.fillText(label, x, y - 9);
        }
        const northX = width - 30;
        const northY = 34;
        ctx.beginPath();
        ctx.moveTo(northX - sinYaw * 9, northY + cosYaw * 9);
        ctx.lineTo(northX + sinYaw * 10, northY - cosYaw * 10);
        ctx.strokeStyle = '#fff9ec';
        ctx.lineWidth = 1.5;
        ctx.stroke();
        ctx.fillText('N', northX + sinYaw * 17, northY - cosYaw * 17 + 4);
    }


    function update() {
        for (const label of panel.querySelectorAll('[data-atlas-route]')) {
            const active = label.dataset.atlasRoute === select.value;
            label.classList.toggle('fw-bold', active);
            label.setAttribute('aria-current', active ? 'true' : 'false');
        }
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(draw);
    }

    const actions = {
        oblique: () => { view.pitch = initial.pitch; },
        side: () => { view.pitch = 0.11; },
        top: () => { view.pitch = Math.PI / 2; view.yaw = 0; },
        left: () => { view.yaw -= 0.24; },
        right: () => { view.yaw += 0.24; },
        up: () => { view.pitch = clamp(view.pitch + 0.12, 0.08, Math.PI / 2); },
        down: () => { view.pitch = clamp(view.pitch - 0.12, 0.08, Math.PI / 2); },
        in: () => { view.zoom = clamp(view.zoom * 1.18, 0.75, 3); },
        out: () => { view.zoom = clamp(view.zoom / 1.18, 0.75, 3); },
        reset: () => Object.assign(view, initial),
    };
    panel.querySelectorAll('[data-atlas-action]').forEach(button => {
        button.addEventListener('click', () => {
            actions[button.dataset.atlasAction]();
            update();
        });
    });

    const keys = { ArrowLeft: 'left', ArrowRight: 'right', ArrowUp: 'up', ArrowDown: 'down', '+': 'in', '=': 'in', '-': 'out', Home: 'reset' };
    canvas.addEventListener('keydown', event => {
        if (!Object.hasOwn(keys, event.key)) return;
        event.preventDefault();
        actions[keys[event.key]]();
        update();
    });
    canvas.addEventListener('pointerdown', event => {
        if (drag || event.button !== 0) return;
        drag = { id: event.pointerId, x: event.clientX, y: event.clientY };
        canvas.setPointerCapture(drag.id);
    });
    canvas.addEventListener('pointermove', event => {
        if (drag?.id !== event.pointerId) return;
        view.yaw += (event.clientX - drag.x) * 0.012;
        view.pitch = clamp(view.pitch + (event.clientY - drag.y) * 0.01, 0.08, Math.PI / 2);
        drag.x = event.clientX;
        drag.y = event.clientY;
        update();
    });
    canvas.addEventListener('lostpointercapture', () => { drag = undefined; });
    new ResizeObserver(update).observe(canvas);
    return { update };
}
