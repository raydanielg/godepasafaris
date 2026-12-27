import assert from 'node:assert/strict';
import fs from 'node:fs';
import {satelliteUV} from '../public/js/kilimanjaro-relief.js';
const x=lon=>-7.45+(lon-37.118)/.459*14.9,z=lat=>-6.10+(-2.899-lat)/.375*12.2;
// Real geographic registration to NASA's EPSG:32737 30 x 50 km swath.
const uhuru=satelliteUV(x(37.3525),z(-3.07583));
assert.ok(Math.abs(uhuru[0]-.5622)<.001&&Math.abs(uhuru[1]-.4762)<.001);
const kibo=satelliteUV(x(37.36),z(-3.067));
assert.ok(Math.abs(kibo[0]-.59)<.001&&Math.abs(kibo[1]-.4567)<.001);
const farWest=satelliteUV(x(37.166),z(-2.973));
assert.ok(farWest[0]<0,'Outside source image must use fallback shaded relief');
const b=fs.readFileSync(new URL('../public/images/maps/kilimanjaro-nasa-drape-2017.jpg',import.meta.url));
let i=2,width=0,height=0;while(i+9<b.length){if(b[i++]!==0xff)continue;while(b[i]===0xff)i++;const m=b[i++];if(m===0xd8||m===0xd9||m===0x01)continue;if(i+2>b.length)break;const n=b.readUInt16BE(i);if([0xc0,0xc1,0xc2,0xc3].includes(m)){height=b.readUInt16BE(i+3);width=b.readUInt16BE(i+5);break;}if(n<2)break;i+=n;}
assert.ok(width>800&&height>1400);assert.ok(Math.abs(width/height-.6)<.003);
console.log('Registered satellite texture:',width+'×'+height,';',b.length,'bytes; Kibo and Uhuru fall within correct NASA swath; far-west gap falls outside.');
