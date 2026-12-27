import { reliefDEM } from './kilimanjaro-relief-data.js';

// Real sampled elevation geometry: the material is an illustrative shaded relief,
// not satellite imagery and not a snow survey. Route points remain approximate.
const raw=atob(reliefDEM.cells);
const heights=new Uint16Array(reliefDEM.width*reliefDEM.height);
for(let i=0;i<heights.length;i++)heights[i]=raw.charCodeAt(i*2)+raw.charCodeAt(i*2+1)*256;
const W=7.45,Z=6.10, PI=Math.PI, clamp=(v,a,b)=>Math.max(a,Math.min(b,v)), mix=(a,b,t)=>a+(b-a)*t;
const smooth=(a,b,v)=>{const t=clamp((v-a)/(b-a),0,1);return t*t*(3-2*t)};
const heightOf=m=>Math.max(-.25,(m-995)*.00105);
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
function shader(gl,type,code){const sh=gl.createShader(type);gl.shaderSource(sh,code);gl.compileShader(sh);if(!gl.getShaderParameter(sh,gl.COMPILE_STATUS))throw Error(gl.getShaderInfoLog(sh));return sh;}
export function createNaturalRelief(){
 const canvas=document.createElement('canvas');
 let gl=null,program=null,buffer=null,indices=null,count=0,indexType=0,initialized=false;
 try{
  gl=canvas.getContext('webgl',{alpha:true,antialias:true,preserveDrawingBuffer:true,powerPreference:'low-power'});
  if(gl){
   const vertex=shader(gl,gl.VERTEX_SHADER,`attribute vec3 a_point;attribute vec3 a_rgb; uniform vec2 u_size; uniform vec4 u_view; uniform vec4 u_other; varying vec3 v_rgb;varying vec2 v_ground;
   void main(){float cy=u_view.x,sy=u_view.y,ct=u_view.z,st=u_view.w;float rx=a_point.x*cy-a_point.y*sy;float d=a_point.x*sy+a_point.y*cy;float scale=u_other.x;
   float zoom=u_other.y>0.5?1.0:1.0+d*0.011;float sx=u_size.x*.5+rx*scale*zoom;float py=u_size.y*u_other.z+(d*st-a_point.z*ct)*scale*zoom;
   float ox=u_other.w>0.5?u_view.x*u_size.x*0.0:0.0; // focus supplied separately below
   gl_Position=vec4(2.0*(sx/u_size.x)-1.0,1.0-2.0*(py/u_size.y),-(d*ct+a_point.z*st)/35.0,1.0);v_rgb=a_rgb;v_ground=a_point.xy;}`.replace('uniform vec4 u_other;', 'uniform vec4 u_other;uniform vec2 u_offset;').replace('sx/u_size.x','(sx-u_offset.x)/u_size.x').replace('py/u_size.y','(py-u_offset.y)/u_size.y'));
   const frag=shader(gl,gl.FRAGMENT_SHADER,`precision mediump float;varying vec3 v_rgb;varying vec2 v_ground;void main(){float grain=sin(v_ground.x*179.0+v_ground.y*112.0)*cos(v_ground.y*156.0-v_ground.x*97.0);vec3 col=v_rgb*(1.0+grain*.022);float edge=min(1.0-abs(v_ground.x)/7.45,1.0-abs(v_ground.y)/6.10);gl_FragColor=vec4(col,smoothstep(0.0,0.08,edge));}`);
   program=gl.createProgram();gl.attachShader(program,vertex);gl.attachShader(program,frag);gl.linkProgram(program);if(!gl.getProgramParameter(program,gl.LINK_STATUS))throw Error(gl.getProgramInfoLog(program));
   const wide=!!gl.getExtension('OES_element_index_uint'), nx=wide?reliefDEM.width:260,nz=wide?reliefDEM.height:210;
   const data=new Float32Array(nx*nz*6),ix=wide?new Uint32Array((nx-1)*(nz-1)*6):new Uint16Array((nx-1)*(nz-1)*6);
   let n=0,jj=0;
   for(let j=0;j<nz;j++)for(let i=0;i<nx;i++){
    const x=mix(-W,W,i/(nx-1)),z=mix(-Z,Z,j/(nz-1)),m=material(x,z);
    data.set([x,z,m.y,...m.color],n);n+=6;
    if(i<nx-1&&j<nz-1){const k=j*nx+i;ix.set([k,k+1,k+nx+1,k,k+nx+1,k+nx],jj);jj+=6;}
   }
   buffer=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,buffer);gl.bufferData(gl.ARRAY_BUFFER,data,gl.STATIC_DRAW);
   indices=gl.createBuffer();gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,indices);gl.bufferData(gl.ELEMENT_ARRAY_BUFFER,ix,gl.STATIC_DRAW);
   count=ix.length;indexType=wide?gl.UNSIGNED_INT:gl.UNSIGNED_SHORT;gl.useProgram(program);gl.enable(gl.DEPTH_TEST);initialized=true;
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
   const a=material(x,z).color;d[i]=a[0]*255;d[i+1]=a[1]*255;d[i+2]=a[2]*255;d[i+3]=255;
  }
  rc.putImageData(img,0,0);return raster;
 }
 let softwareMesh;
 function smoothOblique(s){
  // Smooth, depth-tested software relief: interpolate vertex materials across
  // real elevation triangles instead of drawing conspicuous flat polygons.
  const {w,h,c,si,ct,st,scale,center,offsetX,offsetY}=s;
  const factor=Math.min(1,1050/w,900/h),rw=Math.max(1,Math.round(w*factor)),rh=Math.max(1,Math.round(h*factor));
  raster.width=rw;raster.height=rh;
  if(!softwareMesh){
   const nx=w<500?175:231,nz=w<500?143:189,data=new Float32Array(nx*nz*7);
   for(let j=0;j<nz;j++)for(let i=0;i<nx;i++){
    const x=mix(-W,W,i/(nx-1)),z=mix(-Z,Z,j/(nz-1)),m=material(x,z);
    const edge=Math.min(1-Math.abs(x)/W,1-Math.abs(z)/Z),a=smooth(0,.08,edge);
    data.set([x,z,m.y,...m.color,a],(j*nx+i)*7);
   }
   softwareMesh={nx,nz,data};
  }
  const {nx,nz,data}=softwareMesh,verts=new Float32Array(data.length), img=rc.createImageData(rw,rh), pixels=img.data;
  const depthBuffer=new Float32Array(rw*rh); depthBuffer.fill(-Infinity);
  for(let i=0;i<data.length;i+=7){
   const x=data[i],z=data[i+1],y=data[i+2],rx=x*c-z*si,d=x*si+z*c,zoom=1+d*.011;
   verts.set([(w*.5+rx*scale*zoom-offsetX)*rw/w,(h*center+(d*st-y*ct)*scale*zoom-offsetY)*rh/h,d*ct+y*st,data[i+3],data[i+4],data[i+5],data[i+6]],i);
  }
  function tri(ia,ib,ic){
   const a=ia*7,b=ib*7,c=ic*7,ax=verts[a],ay=verts[a+1],bx=verts[b],by=verts[b+1],cx=verts[c],cy=verts[c+1];
   const denom=(by-cy)*(ax-cx)+(cx-bx)*(ay-cy); if(Math.abs(denom)<.00001)return;
   const minX=Math.max(0,Math.floor(Math.min(ax,bx,cx))),maxX=Math.min(rw-1,Math.ceil(Math.max(ax,bx,cx)));
   const minY=Math.max(0,Math.floor(Math.min(ay,by,cy))),maxY=Math.min(rh-1,Math.ceil(Math.max(ay,by,cy)));
   for(let y=minY;y<=maxY;y++)for(let x=minX;x<=maxX;x++){
    const wa=((by-cy)*(x+.5-cx)+(cx-bx)*(y+.5-cy))/denom,wb=((cy-ay)*(x+.5-cx)+(ax-cx)*(y+.5-cy))/denom,wc=1-wa-wb;
    if(wa<-.00001||wb<-.00001||wc<-.00001)continue;
    const z=verts[a+2]*wa+verts[b+2]*wb+verts[c+2]*wc,idx=y*rw+x;
    if(z<depthBuffer[idx])continue;
    depthBuffer[idx]=z;const pos=idx*4;
    for(let band=0;band<3;band++)pixels[pos+band]=255*(verts[a+3+band]*wa+verts[b+3+band]*wb+verts[c+3+band]*wc);
    pixels[pos+3]=255*(verts[a+6]*wa+verts[b+6]*wb+verts[c+6]*wc);
   }
  }
  for(let j=0;j<nz-1;j++)for(let i=0;i<nx-1;i++){const k=j*nx+i;tri(k,k+1,k+nx+1);tri(k,k+nx+1,k+nx);}
  rc.putImageData(img,0,0);return raster;
 }
 return {
  render(s){
   if(!(initialized&&gl&&!gl.isContextLost()))return rc?(s.top?topRaster(s):smoothOblique(s)):null;
   const {w,h,dpr,c,si,ct,st,scale,center,top,offsetX,offsetY}=s;
   canvas.width=Math.round(w*dpr);canvas.height=Math.round(h*dpr);
   gl.viewport(0,0,canvas.width,canvas.height);gl.clearColor(0,0,0,0);gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);gl.useProgram(program);
   gl.bindBuffer(gl.ARRAY_BUFFER,buffer);gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,indices);
   const point=gl.getAttribLocation(program,'a_point'),rgb=gl.getAttribLocation(program,'a_rgb');
   gl.enableVertexAttribArray(point);gl.vertexAttribPointer(point,3,gl.FLOAT,false,24,0);
   gl.enableVertexAttribArray(rgb);gl.vertexAttribPointer(rgb,3,gl.FLOAT,false,24,12);
   gl.uniform2f(gl.getUniformLocation(program,'u_size'),w,h);gl.uniform4f(gl.getUniformLocation(program,'u_view'),c,si,ct,st);
   gl.uniform4f(gl.getUniformLocation(program,'u_other'),scale,top?1:0,center,0);
   gl.uniform2f(gl.getUniformLocation(program,'u_offset'),offsetX,offsetY);
   gl.drawElements(gl.TRIANGLES,count,indexType,0);return canvas;
  }
 };
}
