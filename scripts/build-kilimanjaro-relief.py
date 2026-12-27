from pathlib import Path
import gzip, math, struct, base64, json, sys
# SRTM source via Mapzen's public Skadi HGT tiles, USGS source.
# Fetch https://s3.amazonaws.com/elevation-tiles-prod/skadi/S03/S03E037.hgt.gz
# and https://s3.amazonaws.com/elevation-tiles-prod/skadi/S04/S04E037.hgt.gz,
# then supply their containing directory.
folder=Path(sys.argv[1])
bounds=dict(west=37.118,east=37.577,north=-2.899,south=-3.274)
width,height=451,369
grids={}
for south in (-4,-3):
    b=gzip.open(folder/f'S0{-south}E037.hgt.gz','rb').read()
    n=math.isqrt(len(b)//2)
    if n*n*2!=len(b) or n not in (1201,3601): raise ValueError('Unexpected tile dimensions')
    grids[south]=(b,n)
out=bytearray(width*height*2); minv,maxv=9000,0
for y in range(height):
    lat=bounds['north']+(bounds['south']-bounds['north'])*y/(height-1)
    south=math.floor(lat); b,n=grids[south]
    sy=round((south+1-lat)*(n-1))
    for x in range(width):
        lon=bounds['west']+(bounds['east']-bounds['west'])*x/(width-1)
        sx=round((lon-37)*(n-1))
        el=struct.unpack_from('>h',b,2*(sy*n+sx))[0]
        if el<0 or el>6100: raise ValueError(f'Invalid measured elevation {el} at {lon},{lat}')
        struct.pack_into('<H',out,2*(y*width+x),el)
        minv,maxv=min(minv,el),max(maxv,el)
record=dict(width=width,height=height,**bounds,cells=base64.b64encode(out).decode())
target=Path('public/js/kilimanjaro-relief-data.js')
target.write_text('// Real 30 m SRTM source resampled to this regional relief grid; Mapzen/USGS.\nexport const reliefDEM = '+json.dumps(record,separators=(',',':'))+';\n',encoding='utf-8')
print(f'{width} x {height}, {minv} to {maxv} m, {target.stat().st_size} bytes')
