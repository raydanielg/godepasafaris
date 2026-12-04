import { readFileSync, writeFileSync } from 'node:fs';
import { resolve } from 'node:path';
import { gunzipSync } from 'node:zlib';

// Mapzen Terrain Tiles HGT input. Download the two gzip tiles named below,
// then run: node scripts/build-kilimanjaro-terrain.mjs <tile-directory>
const input = process.argv[2];
if (!input) throw new Error('Supply the directory containing S04E037.hgt.gz and S03E037.hgt.gz.');

const bounds = { west: 37.055, east: 37.545, north: -2.945, south: -3.245 };
const columns = 145;
const rows = 89;
const tileName = south => 'S0' + Math.abs(south) + 'E037';
const tiles = new Map([-4, -3].map(south => {
    const data = gunzipSync(readFileSync(resolve(input, tileName(south) + '.hgt.gz')));
    const size = Math.sqrt(data.length / 2);
    if (size !== 3601 && size !== 1201) throw new Error('Unexpected grid size for ' + tileName(south));
    return [south, { data, size }];
}));

const encoded = Buffer.alloc(columns * rows * 2);
let min = Infinity;
let max = -Infinity;
for (let row = 0; row < rows; row++) {
    const latitude = bounds.north + (bounds.south - bounds.north) * row / (rows - 1);
    const south = Math.floor(latitude);
    const { data, size } = tiles.get(south);
    const sourceRow = Math.round((south + 1 - latitude) * (size - 1));
    for (let column = 0; column < columns; column++) {
        const longitude = bounds.west + (bounds.east - bounds.west) * column / (columns - 1);
        const sourceColumn = Math.round((longitude - 37) * (size - 1));
        const height = data.readInt16BE((sourceRow * size + sourceColumn) * 2);
        if (height < 0 || height > 6100) throw new Error('Unexpected elevation at ' + latitude + ', ' + longitude);
        min = Math.min(min, height);
        max = Math.max(max, height);
        encoded.writeUInt16BE(height, (row * columns + column) * 2);
    }
}

const chunks = encoded.toString('base64').match(/.{1,100}/g);
const output = [
    '// Generated from Mapzen Terrain Tiles. SRTM data courtesy of the U.S. Geological Survey.',
    '// North-to-south rows and west-to-east columns, unsigned big-endian elevations in metres.',
    'export const DEM = {',
    '    bounds: ' + JSON.stringify(bounds) + ',',
    '    columns: ' + columns + ',',
    '    rows: ' + rows + ',',
    '    samples: [',
    ...chunks.map(chunk => "        '" + chunk + "',"),
    "    ].join(''),",
    '};',
    '',
].join('\n');

writeFileSync(new URL('../public/js/kilimanjaro-elevation.js', import.meta.url), output);
console.log(columns + ' × ' + rows + ' measured elevations, ' + min + ' to ' + max + ' m.');
