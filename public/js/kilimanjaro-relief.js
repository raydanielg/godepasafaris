import { reliefDEM } from './kilimanjaro-relief-data.js';

// Real sampled elevation geometry: the material is an illustrative shaded relief,
// not satellite imagery and not a snow survey. Route points remain approximate.
const raw=atob(reliefDEM.cells);
const heights=new Uint16Array(reliefDEM.width*reliefDEM.height);
for(let i=0;i<heights.length;i++)heights[i]=raw.charCodeAt(i*2)+raw.charCodeAt(i*2+1)*256;
const W=7.45,Z=6.10, PI=Math.PI, clamp=(v,a,b)=>Math.max(a,Math.min(b,v)), mix=(a,b,t)=>a+(b-a)*t;
const smooth=(a,b,v)=>{const t=clamp((v-a)/(b-a),0,1);return t*t*(3-2*t)};
const heightOf=m=>Math.max(-.25,(m-995)*.00042);
export function sampleRelief(x,z){
 const gx=clamp((x+W)/(2*W),0,1)*(reliefDEM.width-1), gy=clamp((z+Z)/(2*Z),0,1)*(reliefDEM.height-1);
 const i=Math.min(reliefDEM.width-2,Math.floor(gx)),j=Math.min(reliefDEM.height-2,Math.floor(gy)), tx=gx-i,ty=gy-j,p=j*reliefDEM.width+i;
 return mix(mix(heights[p],heights[p+1],tx),mix(heights[p+reliefDEM.width],heights[p+reliefDEM.width+1],tx),ty);
}
const palette=[
 [850,[.39,.38,.25]],[1500,[.43,.43,.29]],[1900,[.24,.36,.24]],[2350,[.17,.30,.20]],[2950,[.25,.37,.24]],
 [3250,[.41,.43,.29]],[3750,[.46,.43,.31]],[4350,[.53,.46,.35]],[4900,[.48,.41,.35]],[5500,[.64,.58,.51]],[5895,[.72,.67,.59]]
];
const stepX=2*W/(reliefDEM.width-1),stepZ=2*Z/(reliefDEM.height-1);
function material(x,z){
 const m=sampleRelief(x,z), mN=sampleRelief(x,z-stepZ),mS=sampleRelief(x,z+stepZ),mE=sampleRelief(x+stepX,z),mW=sampleRelief(x-stepX,z);
 const dx=(heightOf(mE)-heightOf(mW))/(2*stepX),dz=(heightOf(mS)-heightOf(mN))/(2*stepZ), norm=Math.hypot(dx,1,dz);
 const tex=.48*Math.sin(x*43.7+z*16.1)*Math.sin(z*30.8-x*10.5)+.32*Math.sin(x*21.7-z*28.2)+.20*Math.sin(x*5.2+z*12.4);
 const alt=m+tex*135;let k=0;while(k<palette.length-2&&alt>palette[k+1][0])k++;
 const a=palette[k],b=palette[k+1],f=smooth(a[0],b[0],alt),color=a[1].map((v,n)=>mix(v,b[1][n],f));
 // Broad illustrative remnants near the northwestern and southern summit rim;
 // irregular patches instead of stripes. Not a glacier-polygons survey.
 const rx=x-.162,rz=z+.347;
 const ice1=1-smooth(.13,.46,Math.hypot((rx+.22)*1.08,(rz+.18)*1.5)+tex*.08);
 const ice2=1-smooth(.11,.49,Math.hypot((rx-.06)*1.25,(rz-.31)*1.55)+tex*.12);
 const ice3=1-smooth(.075,.28,Math.hypot((rx-.22)*1.6,(rz+.12)*1.25)+tex*.09);
 const glacial=smooth(5360,5755,m)*Math.max(ice1*.91,ice2*.72,ice3*.48)*smooth(-.48,.25,tex+.32);
 const light=clamp((-.55*dx+.78-.47*dz)/norm,-.10,1);
 const cavity=clamp((mN+mS+mE+mW-4*m)/190,-.10,.15);
 const shade=clamp(.51+.66*light-cavity+tex*.04,.40,1.23);
 return {y:heightOf(m),color:color.map((v,i)=>clamp(mix(v,[.89,.94,.94][i],glacial)*shade,0,1))};
}
export function reliefMaterialColor(x,z){return 'rgb('+material(x,z).color.map(v=>Math.round(v*255)).join(',')+')';}
// Registration: NASA Earth Observatory's associated GeoTIFF
// kilimanjaro_ali_2017020_geo.tif, EPSG:32737, UTM zone 37S / WGS84.
// GeoTIFF dimensions 3000 x 5000, 10 m/pixel, tiepoint 300045E 9683695N.
// The local natural-color JPEG is the same 3:5 image resized by NASA.
const imageryBounds={x:300045,y:9683695,width:30000,height:50000};
export function satelliteUV(x,z){
 const lon=reliefDEM.west+(x+W)/(2*W)*(reliefDEM.east-reliefDEM.west),lat=reliefDEM.north-(z+Z)/(2*Z)*(reliefDEM.north-reliefDEM.south);
 const a=6378137,e2=.00669437999014,ep2=e2/(1-e2),k0=.9996,phi=lat*PI/180,lam=(lon-39)*PI/180;
 const sn=Math.sin(phi),cs=Math.cos(phi),tn=Math.tan(phi),N=a/Math.sqrt(1-e2*sn*sn),T=tn*tn,C=ep2*cs*cs,A=cs*lam;
 const e4=e2*e2,e6=e4*e2;
 const M=a*((1-e2/4-3*e4/64-5*e6/256)*phi-(3*e2/8+3*e4/32+45*e6/1024)*Math.sin(2*phi)+(15*e4/256+45*e6/1024)*Math.sin(4*phi)-(35*e6/3072)*Math.sin(6*phi));
 const E=500000+k0*N*(A+(1-T+C)*A**3/6+(5-18*T+T*T+72*C-58*ep2)*A**5/120);
 const north=10000000+k0*(M+N*tn*(A*A/2+(5-T+9*C+4*C*C)*A**4/24+(61-58*T+T*T+600*C-330*ep2)*A**6/720));
 return [(E-imageryBounds.x)/imageryBounds.width,(imageryBounds.y-north)/imageryBounds.height];
}
let satellite=null, satellitePromise=null;
export function prepareSatelliteTexture(){
 if(satellitePromise)return satellitePromise;
 satellitePromise=new Promise(resolve=>{
  if(typeof Image==='undefined'||typeof document==='undefined'){resolve(null);return;}
  const img=new Image();let settled=false;
  const finish=value=>{if(!settled){settled=true;satellite=value;resolve(value)}};
  const timer=setTimeout(()=>finish(null),6500);
  img.onerror=()=>{clearTimeout(timer);finish(null);};
  img.onload=()=>{
   clearTimeout(timer);if(settled)return;
   try {
    // Exact original aspect. Mask only border-connected black nodata, never
    // actual interior shadow or glacier; fade the last few pixels at swath edge.
    const cv=document.createElement('canvas');cv.width=img.naturalWidth;cv.height=img.naturalHeight;
    if(Math.abs(cv.width/cv.height-.6)>.003)throw Error('Unexpected NASA image aspect');
    const ctx=cv.getContext('2d',{willReadFrequently:true});ctx.drawImage(img,0,0);
    const frame=ctx.getImageData(0,0,cv.width,cv.height),d=frame.data,w=cv.width,h=cv.height,n=w*h,seen=new Uint8Array(n),queue=new Int32Array(n);let head=0,tail=0;
    const add=i=>{if(!seen[i]&&Math.max(d[4*i],d[4*i+1],d[4*i+2])<=13){seen[i]=1;queue[tail++]=i;}};
    for(let i=0;i<w;i++){add(i);add((h-1)*w+i);}for(let j=0;j<h;j++){add(j*w);add(j*w+w-1);}
    while(head<tail){const i=queue[head++],x=i%w;if(x>0)add(i-1);if(x<w-1)add(i+1);if(i>=w)add(i-w);if(i<n-w)add(i+w);}
    const dist=new Uint16Array(n);dist.fill(65535);
    for(let j=0;j<h;j++)for(let i=0;i<w;i++){const k=j*w+i;if(seen[k]||i===0||j===0||i===w-1||j===h-1)dist[k]=0;else {if(i>0)dist[k]=Math.min(dist[k],dist[k-1]+1);if(j>0)dist[k]=Math.min(dist[k],dist[k-w]+1);}}
    for(let j=h-1;j>=0;j--)for(let i=w-1;i>=0;i--){const k=j*w+i;if(i<w-1)dist[k]=Math.min(dist[k],dist[k+1]+1);if(j<h-1)dist[k]=Math.min(dist[k],dist[k+w]+1);d[k*4+3]=Math.round(255*clamp(dist[k]/Math.max(22,w*.055),0,1));}
    ctx.putImageData(frame,0,0);finish({canvas:cv,width:w,height:h,pixels:d});
   }catch(e){finish(null);}
  };
  img.src=new URL('../images/maps/kilimanjaro-nasa-drape-2017.jpg',import.meta.url).href;
 });
 return satellitePromise;
}
export function satelliteTextureAvailable(){return !!satellite;}
function blendSatellite(out,pos,u,v,r,g,b){
 let wr=r*255,wg=g*255,wb=b*255;
 if(satellite&&u>=0&&u<=1&&v>=0&&v<=1){
  const {width,height,pixels}=satellite,x=u*(width-1),y=v*(height-1),ix=Math.floor(x),iy=Math.floor(y),jx=Math.min(width-1,ix+1),jy=Math.min(height-1,iy+1),fx=x-ix,fy=y-iy;
  const p00=(iy*width+ix)*4,p10=(iy*width+jx)*4,p01=(jy*width+ix)*4,p11=(jy*width+jx)*4;
  const sample=k=>mix(mix(pixels[p00+k],pixels[p10+k],fx),mix(pixels[p01+k],pixels[p11+k],fx),fy);
  const a=sample(3)/255;wr=mix(wr,sample(0),a);wg=mix(wg,sample(1),a);wb=mix(wb,sample(2),a);
 }
 out[pos]=wr;out[pos+1]=wg;out[pos+2]=wb;
}

function shader(gl,type,code){const sh=gl.createShader(type);gl.shaderSource(sh,code);gl.compileShader(sh);if(!gl.getShaderParameter(sh,gl.COMPILE_STATUS))throw Error(gl.getShaderInfoLog(sh));return sh;}
export function createNaturalRelief(){
 const canvas=document.createElement('canvas');
 let gl=null,program=null,buffer=null,indices=null,satTexture=null,count=0,indexType=0,initialized=false;
 try{
  gl=canvas.getContext('webgl',{alpha:true,antialias:true,preserveDrawingBuffer:true,powerPreference:'low-power'});
  if(gl){
   const vertex=shader(gl,gl.VERTEX_SHADER,`attribute vec3 a_point;attribute vec3 a_rgb;attribute vec2 a_uv; uniform vec2 u_size; uniform vec4 u_view; uniform vec4 u_other;uniform vec4 u_focus; varying vec3 v_rgb;varying vec2 v_ground;varying vec2 v_uv;
   void main(){float cy=u_view.x,sy=u_view.y,ct=u_view.z,st=u_view.w;vec3 p=a_point-u_focus.xyz;float rx=p.x*cy-p.y*sy;float d=p.x*sy+p.y*cy;float scale=u_other.x;
   float zoom=u_other.y>0.5?1.0:(u_focus.w>0.0?u_focus.w/max(u_focus.w*.27,u_focus.w-d):1.0+d*0.011);float sx=u_size.x*.5+rx*scale*zoom;float py=u_size.y*u_other.z+(d*st-p.z*ct)*scale*zoom;
   float ox=u_other.w>0.5?u_view.x*u_size.x*0.0:0.0; // focus supplied separately below
   gl_Position=vec4(2.0*(sx/u_size.x)-1.0,1.0-2.0*(py/u_size.y),-(d*ct+p.z*st)/35.0,1.0);v_rgb=a_rgb;v_ground=a_point.xy;v_uv=a_uv;}`.replace('uniform vec4 u_other;', 'uniform vec4 u_other;uniform vec2 u_offset;').replace('sx/u_size.x','(sx-u_offset.x)/u_size.x').replace('py/u_size.y','(py-u_offset.y)/u_size.y'));
   const frag=shader(gl,gl.FRAGMENT_SHADER,`precision mediump float;varying vec3 v_rgb;varying vec2 v_ground;varying vec2 v_uv;uniform sampler2D u_sat;uniform float u_hasSatellite;void main(){float grain=sin(v_ground.x*179.0+v_ground.y*112.0)*cos(v_ground.y*156.0-v_ground.x*97.0);vec3 base=v_rgb*(1.0+grain*.022); vec4 tex=texture2D(u_sat,clamp(v_uv,0.0,1.0));float inside=step(0.0,v_uv.x)*step(v_uv.x,1.0)*step(0.0,v_uv.y)*step(v_uv.y,1.0);vec3 col=mix(base,tex.rgb,tex.a*inside*u_hasSatellite);float edge=min(1.0-abs(v_ground.x)/7.45,1.0-abs(v_ground.y)/6.10);gl_FragColor=vec4(col,smoothstep(0.0,0.08,edge));}`);
   program=gl.createProgram();gl.attachShader(program,vertex);gl.attachShader(program,frag);gl.linkProgram(program);if(!gl.getProgramParameter(program,gl.LINK_STATUS))throw Error(gl.getProgramInfoLog(program));
   const wide=!!gl.getExtension('OES_element_index_uint'), nx=wide?reliefDEM.width:260,nz=wide?reliefDEM.height:210;
   const data=new Float32Array(nx*nz*8),ix=wide?new Uint32Array((nx-1)*(nz-1)*6):new Uint16Array((nx-1)*(nz-1)*6);
   let n=0,jj=0;
   for(let j=0;j<nz;j++)for(let i=0;i<nx;i++){
    const x=mix(-W,W,i/(nx-1)),z=mix(-Z,Z,j/(nz-1)),m=material(x,z);
    data.set([x,z,m.y,...m.color,...satelliteUV(x,z)],n);n+=8;
    if(i<nx-1&&j<nz-1){const k=j*nx+i;ix.set([k,k+1,k+nx+1,k,k+nx+1,k+nx],jj);jj+=6;}
   }
   buffer=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,buffer);gl.bufferData(gl.ARRAY_BUFFER,data,gl.STATIC_DRAW);
   indices=gl.createBuffer();gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,indices);gl.bufferData(gl.ELEMENT_ARRAY_BUFFER,ix,gl.STATIC_DRAW);
   count=ix.length;indexType=wide?gl.UNSIGNED_INT:gl.UNSIGNED_SHORT;gl.useProgram(program);gl.enable(gl.DEPTH_TEST);
   satTexture=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,satTexture);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_S,gl.CLAMP_TO_EDGE);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_T,gl.CLAMP_TO_EDGE);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,gl.LINEAR);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MAG_FILTER,gl.LINEAR);
   if(satellite){gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,gl.RGBA,gl.UNSIGNED_BYTE,satellite.canvas);}else{gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,1,1,0,gl.RGBA,gl.UNSIGNED_BYTE,new Uint8Array([0,0,0,0]));}
   initialized=true;
  }
 }catch(e){gl=null;initialized=false;}
 const raster=document.createElement('canvas'),rc=raster.getContext('2d');
 function topRaster(s){
  // Continuous hillshade fallback for older phones and browsers with WebGL disabled.
  const {w,h,scale,center,c,si,offsetX,offsetY}=s, rw=Math.max(200,Math.round(w)),rh=Math.max(180,Math.round(h));
  raster.width=rw;raster.height=rh;const img=rc.createImageData(rw,rh),d=img.data;
  for(let yy=0;yy<rh;yy++)for(let xx=0;xx<rw;xx++){
   const rx=(xx*w/rw-w*.5+offsetX)/scale,depth=(yy*h/rh-h*center+offsetY)/scale;
   const x=rx*c+depth*si,z=-rx*si+depth*c, i=(yy*rw+xx)*4;
   if(x< -W||x>W||z< -Z||z>Z)continue;
   const a=material(x,z).color,uv=satelliteUV(x,z);blendSatellite(d,i,uv[0],uv[1],a[0],a[1],a[2]);d[i+3]=255;
  }
  rc.putImageData(img,0,0);return raster;
 }
 let softwareMesh;
 function smoothOblique(s){
  // Smooth, depth-tested software relief: interpolate vertex materials across
  // real elevation triangles instead of drawing conspicuous flat polygons.
  const {w,h,c,si,ct,st,scale,center,offsetX,offsetY,focusX=0,focusZ=0,focusY=0,distance=0}=s;
  const factor=Math.min(1,1050/w,900/h),rw=Math.max(1,Math.round(w*factor)),rh=Math.max(1,Math.round(h*factor));
  raster.width=rw;raster.height=rh;
  if(!softwareMesh){
   const nx=w<500?175:231,nz=w<500?143:189,data=new Float32Array(nx*nz*9);
   for(let j=0;j<nz;j++)for(let i=0;i<nx;i++){
    const x=mix(-W,W,i/(nx-1)),z=mix(-Z,Z,j/(nz-1)),m=material(x,z);
    const edge=Math.min(1-Math.abs(x)/W,1-Math.abs(z)/Z),a=smooth(0,.08,edge);
    data.set([x,z,m.y,...m.color,a,...satelliteUV(x,z)],(j*nx+i)*9);
   }
   softwareMesh={nx,nz,data};
  }
  const {nx,nz,data}=softwareMesh,verts=new Float32Array(data.length), img=rc.createImageData(rw,rh), pixels=img.data;
  const depthBuffer=new Float32Array(rw*rh); depthBuffer.fill(-Infinity);
  for(let i=0;i<data.length;i+=9){
   const x=data[i]-focusX,z=data[i+1]-focusZ,y=data[i+2]-focusY,rx=x*c-z*si,d=x*si+z*c,zoom=distance?distance/Math.max(distance*.27,distance-d):1+d*.011;
   verts.set([(w*.5+rx*scale*zoom-offsetX)*rw/w,(h*center+(d*st-y*ct)*scale*zoom-offsetY)*rh/h,d*ct+y*st,data[i+3],data[i+4],data[i+5],data[i+6],data[i+7],data[i+8]],i);
  }
  function tri(ia,ib,ic){
   const a=ia*9,b=ib*9,c=ic*9,ax=verts[a],ay=verts[a+1],bx=verts[b],by=verts[b+1],cx=verts[c],cy=verts[c+1];
   const denom=(by-cy)*(ax-cx)+(cx-bx)*(ay-cy); if(Math.abs(denom)<.00001)return;
   const minX=Math.max(0,Math.floor(Math.min(ax,bx,cx))),maxX=Math.min(rw-1,Math.ceil(Math.max(ax,bx,cx)));
   const minY=Math.max(0,Math.floor(Math.min(ay,by,cy))),maxY=Math.min(rh-1,Math.ceil(Math.max(ay,by,cy)));
   for(let y=minY;y<=maxY;y++)for(let x=minX;x<=maxX;x++){
    const wa=((by-cy)*(x+.5-cx)+(cx-bx)*(y+.5-cy))/denom,wb=((cy-ay)*(x+.5-cx)+(ax-cx)*(y+.5-cy))/denom,wc=1-wa-wb;
    if(wa<-.00001||wb<-.00001||wc<-.00001)continue;
    const z=verts[a+2]*wa+verts[b+2]*wb+verts[c+2]*wc,idx=y*rw+x;
    if(z<depthBuffer[idx])continue;
    depthBuffer[idx]=z;const pos=idx*4;
    const interpolate=band=>verts[a+band]*wa+verts[b+band]*wb+verts[c+band]*wc;
    blendSatellite(pixels,pos,interpolate(7),interpolate(8),interpolate(3),interpolate(4),interpolate(5));
    pixels[pos+3]=255*(verts[a+6]*wa+verts[b+6]*wb+verts[c+6]*wc);
   }
  }
  for(let j=0;j<nz-1;j++)for(let i=0;i<nx-1;i++){const k=j*nx+i;tri(k,k+1,k+nx+1);tri(k,k+nx+1,k+nx);}
  rc.putImageData(img,0,0);return raster;
 }
 return {
  render(s){
   if(!(initialized&&gl&&!gl.isContextLost()))return rc?(s.top?topRaster(s):smoothOblique(s)):null;
   const {w,h,dpr,c,si,ct,st,scale,center,top,offsetX,offsetY,focusX=0,focusZ=0,focusY=0,distance=0}=s;
   canvas.width=Math.round(w*dpr);canvas.height=Math.round(h*dpr);
   gl.viewport(0,0,canvas.width,canvas.height);gl.clearColor(0,0,0,0);gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);gl.useProgram(program);
   gl.bindBuffer(gl.ARRAY_BUFFER,buffer);gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,indices);
   const point=gl.getAttribLocation(program,'a_point'),rgb=gl.getAttribLocation(program,'a_rgb'),uv=gl.getAttribLocation(program,'a_uv');
   gl.enableVertexAttribArray(point);gl.vertexAttribPointer(point,3,gl.FLOAT,false,32,0);
   gl.enableVertexAttribArray(rgb);gl.vertexAttribPointer(rgb,3,gl.FLOAT,false,32,12);
   gl.enableVertexAttribArray(uv);gl.vertexAttribPointer(uv,2,gl.FLOAT,false,32,24);
   gl.activeTexture(gl.TEXTURE0);gl.bindTexture(gl.TEXTURE_2D,satTexture);gl.uniform1i(gl.getUniformLocation(program,'u_sat'),0);gl.uniform1f(gl.getUniformLocation(program,'u_hasSatellite'),satellite?1:0);
   gl.uniform2f(gl.getUniformLocation(program,'u_size'),w,h);gl.uniform4f(gl.getUniformLocation(program,'u_view'),c,si,ct,st);
   gl.uniform4f(gl.getUniformLocation(program,'u_other'),scale,top?1:0,center,0);
   gl.uniform2f(gl.getUniformLocation(program,'u_offset'),offsetX,offsetY);
   gl.uniform4f(gl.getUniformLocation(program,'u_focus'),focusX,focusZ,focusY,distance);
   gl.drawElements(gl.TRIANGLES,count,indexType,0);return canvas;
  }
 };
}
