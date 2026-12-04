// Generalized peak elevations and approach corridors. Coordinates are illustrative.
const peak = [0, 0];
const paths = {
    machame: [[-36, 79], [-35, 51], [-49, 34], [-25, 24], [-9, 34], [5, 21], [8, 11], peak],
    lemosho: [[-97, 23], [-74, 10], [-52, 7], [-28, 14], [-15, 25], [-2, 31], [11, 20], [12, 10], peak],
    marangu: [[78, 78], [60, 55], [45, 35], [37, 12], [25, 3], [12, 2], peak],
    rongai: [[65, -77], [49, -54], [43, -31], [53, -12], [36, -3], [19, -3], peak],
    umbwe: [[-12, 85], [-10, 63], [-9, 49], [-6, 38], [8, 27], [16, 16], [13, 7], peak],
    northern: [[-98, 11], [-76, 0], [-56, -7], [-33, -14], [-29, -29], [-13, -37], [12, -34], [33, -20], [23, -12], [13, -7], peak],
    shira: [[-81, -16], [-63, -12], [-50, -3], [-31, 3], [-20, 17], [-12, 29], [2, 28], [15, 21], [14, 12], peak],
};

function elevation(x, z) {
    const distance = Math.hypot(x, z);
    const ridge = Math.sin(x / 11) * Math.sin(z / 13) * Math.min(1, distance / 25);
    const kibo = 4395 * Math.exp(-((distance / 45) ** 1.25));
    const shira = 2120 * Math.exp(-((Math.hypot(x + 55, z + 5) / 22) ** 2));
    const mawenzi = 2250 * Math.exp(-((Math.hypot(x - 51, z - 4) / 14) ** 2));
    return 1500 + Math.max(kibo, shira, mawenzi + kibo * 0.82) + 125 * ridge;
}

function terrainColor(height, shade) {
    let color = [108, 119, 69];
    if (height > 1800) color = [52, 100, 66];
    if (height > 2800) color = [145, 145, 75];
    if (height > 4000) color = [149, 119, 92];
    if (height > 5100) color = [196, 181, 159];
    if (height > 5600) color = [229, 230, 224];
    return 'rgb(' + color.map(channel => Math.round(channel * shade)).join(',') + ')';
}

function makeTerrain() {
    const faces = [];
    const step = 5;
    for (let x = -110; x < 110; x += step) {
        for (let z = -95; z < 95; z += step) {
            const points = [[x, z], [x + step, z], [x + step, z + step], [x, z + step]];
            const heights = points.map(([east, south]) => elevation(east, south));
            const shade = Math.max(0.64, Math.min(1.24, 0.96 + (heights[0] - heights[2]) / 850));
            faces.push({ points, color: terrainColor(heights.reduce((a, b) => a + b) / 4, shade) });
        }
    }
    return faces;
}

export function createAtlas(panel, select) {
    const canvas = panel.querySelector('canvas');
    const ctx = canvas.getContext('2d', { alpha: false });
    if (!ctx) throw new Error('Canvas unavailable');
    const terrain = makeTerrain();
    const colors = Object.fromEntries([...select.options].map(option => [option.value, option.dataset.color]));
    const segments = Object.entries(paths).flatMap(([route, points]) => points.slice(1).flatMap(([x, z], index) => {
        const [fromX, fromZ] = points[index];
        const count = Math.ceil(Math.hypot(x - fromX, z - fromZ) / 2);
        const interpolate = fraction => [fromX + (x - fromX) * fraction, fromZ + (z - fromZ) * fraction];
        return Array.from({ length: count }, (_, i) => ({
            route,
            points: [interpolate(i / count), interpolate((i + 1) / count)],
        }));
    }));
    const initial = { yaw: -0.28, pitch: 0.69, zoom: 1 };
    const view = { ...initial };
    let frame;
    let drag;

    function draw() {
        if (panel.hidden) return;
        const { width, height } = canvas.getBoundingClientRect();
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.round(width * ratio);
        canvas.height = Math.round(height * ratio);
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        ctx.fillStyle = '#172925';
        ctx.fillRect(0, 0, width, height);

        const scale = Math.min(width / 300, height / 237) * view.zoom;
        const sinYaw = Math.sin(view.yaw);
        const cosYaw = Math.cos(view.yaw);
        const sinPitch = Math.sin(view.pitch);
        const cosPitch = Math.cos(view.pitch);
        function project([x, z], lift) {
            const horizontal = x * cosYaw - z * sinYaw;
            const forward = x * sinYaw + z * cosYaw;
            const y = (elevation(x, z) - 1500) / 61 + lift;
            return [width / 2 + horizontal * scale, height * 0.56 + (forward * sinPitch - y * cosPitch) * scale,
                forward * cosPitch + y * sinPitch];
        }

        const selected = select.value;
        const objects = [...terrain, ...segments].map(item => {
            const points = item.points.map(point => project(point, item.route ? 3.5 : 0));
            return { ...item, points, depth: points.reduce((sum, point) => sum + point[2], 0) / points.length };
        }).sort((a, b) => a.depth - b.depth);

        for (const item of objects) {
            ctx.beginPath();
            item.points.forEach(([x, y], index) => index ? ctx.lineTo(x, y) : ctx.moveTo(x, y));
            if (item.route) {
                const highlighted = item.route === selected;
                ctx.lineCap = 'round';
                ctx.globalAlpha = highlighted ? 1 : 0.86;
                ctx.strokeStyle = '#172925';
                ctx.lineWidth = highlighted ? 6.5 : 4;
                ctx.stroke();
                ctx.strokeStyle = colors[item.route];
                ctx.lineWidth = highlighted ? 3.8 : 2;
                ctx.stroke();
                ctx.globalAlpha = 1;
            } else {
                ctx.closePath();
                ctx.fillStyle = item.color;
                ctx.strokeStyle = item.color;
                ctx.lineWidth = 0.75;
                ctx.fill();
                ctx.stroke();
            }
        }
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

    const clamp = (value, min, max) => Math.max(min, Math.min(max, value));
    const actions = {
        oblique: () => { view.pitch = initial.pitch; },
        side: () => { view.pitch = 0.11; },
        top: () => { view.pitch = Math.PI / 2; },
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
