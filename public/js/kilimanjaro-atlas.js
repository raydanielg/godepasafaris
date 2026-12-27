import { atlasDEM } from './kilimanjaro-elevation.js';
import { createNaturalRelief, sampleRelief, reliefMaterialColor, prepareSatelliteTexture, satelliteTextureAvailable } from './kilimanjaro-relief.js';
import { journeyState } from './kilimanjaro-story.js';

'use strict';
const nodes={
 startMar:['Marangu Gate',4.6,4.4],mand:['Mandara Huts',4.0,3.4],horo:['Horombo Huts',3.3,2.2],saddle:['The Saddle',2.9,1.03],kibo:['Kibo Hut',1.53,.45],gil:['Gilman’s Point',.62,.28],uhuru:['Uhuru Peak',-.53,.22],
 startMach:['Machame Gate',-4.5,4.5],mach:['Machame Camp',-4.33,3.09],sh2:['Shira 2 area',-3.78,-.52],lava:['Lava Tower area',-2.55,.12],bar:['Barranco Camp',-1.93,2.07],kar:['Karanga Camp',-.7,2.28],barafu:['Barafu Camp',.38,1.52],stella:['Stella Point',.06,.54],
 startLem:['Lemosho trailhead',-6.15,-1.5],mti:['Mti Mkubwa Camp',-5.34,-.95],sh1:['Shira 1 area',-4.52,-.52],
 startRon:['Rongai trailhead',2.1,-4.9],simba:['Simba Camp',2.0,-3.62],second:['Second Cave area',2.03,-2.43],maw:['Mawenzi Tarn',3.6,-.72],
 startUmb:['Umbwe Gate',-1.85,5.1],umb:['Umbwe Cave Camp',-1.91,3.5],
 moir:['Moir Hut area',-3.56,-1.83],buffalo:['Buffalo Camp',-1.27,-2.9],third:['Third Cave Camp',.81,-2.1],school:['School Hut',1.37,-.46],
 startShi:['Shira Plateau start',-5.37,-2.65]
};
const routes=[
 {name:'Marangu',side:'Southeast · mountain huts',color:'#ffc574',ids:'startMar mand horo saddle kibo gil uhuru',desc:'A southeastern approach with mountain huts, rising through forest and moorland before the upper Saddle.'},
 {name:'Machame',side:'Southwest · camping',color:'#f8a188',ids:'startMach mach sh2 lava bar kar barafu stella uhuru',desc:'A southwestern forest approach that joins the southern traverse before climbing the crater rim.'},
 {name:'Lemosho',side:'West · camping',color:'#d0ed96',ids:'startLem mti sh1 sh2 lava bar kar barafu stella uhuru',desc:'Start in the western forest, cross the Shira Plateau, then join a southern approach to the summit.'},
 {name:'Rongai',side:'North · camping',color:'#a1ddd1',ids:'startRon simba second maw kibo gil uhuru',desc:'A northern entry; this example takes in Mawenzi Tarn before crossing toward Kibo Hut.'},
 {name:'Umbwe',side:'South · camping',color:'#f1aeca',ids:'startUmb umb bar kar barafu stella uhuru',desc:'A steep southern approach through forest, connecting with the southern trail system at Barranco.'},
 {name:'Northern Circuit',side:'West to north · camping',color:'#bed5ff',ids:'startLem mti sh1 sh2 moir buffalo third school gil uhuru',desc:'Begin on the western side, then traverse the quieter northern slopes rather than following the southern circuit.'},
 {name:'Shira',side:'West · high starting point',color:'#ececb0',ids:'startShi sh1 sh2 lava bar kar barafu stella uhuru',desc:'A higher western start on the Shira side. Ask how your actual itinerary handles the early altitude gain.'}
];
routes.forEach((r,i)=>{r.points=r.ids.split(' ').map(k=>nodes[k]);r.slug=['marangu','machame','lemosho','rongai','umbwe','northern','shira'][i];});
const root=document.querySelector('[data-kili-atlas]');
const sequence=root.querySelector('[data-kili-scroll-sequence]');
let scrollStory=journeyState(0), manualOverride=false, pendingScroll=0, viewpoint=null, currentZone=-1;
const zoneViews=[{name:"Cultivated foothills",at:0,route:.0,pitch:10,yaw:-.95,zoom:1.27,distance:13,shift:.40,offset:.055,center:.68},{name:"Montane rainforest",at:.215,route:.12,pitch:11,yaw:-.94,zoom:1.58,distance:12,shift:.30,offset:.075,center:.66},{name:"Heath and moorland",at:.357,route:.35,pitch:13,yaw:-.82,zoom:1.95,distance:11,shift:.19,offset:.085,center:.63},{name:"Alpine desert",at:.5,route:.67,pitch:12,yaw:-.69,zoom:2.5,distance:10,shift:.11,offset:.10,center:.58},{name:"Arctic summit",at:.642,route:.89,pitch:17,yaw:-.48,zoom:2.5,distance:9.5,shift:.06,offset:.11,center:.57},{name:"Route journey",at:.74,route:.38,pitch:25,yaw:-.70,zoom:1.13,distance:18,shift:.22,offset:.085,center:.64}];
const $=id=>root.querySelector('#kili-atlas-'+id);
const rt=$('routes'), cv=$('terrain'), ctx=cv.getContext('2d'), mq=matchMedia('(prefers-reduced-motion: reduce)');
const routeSelect=$('route');
for(const r of routes){const opt=[...routeSelect.options].find(o=>o.value===r.slug);if(opt){r.color=opt.dataset.color;r.name=opt.textContent;r.side=opt.dataset.approach+' | '+opt.dataset.stay+' | '+opt.dataset.duration;r.desc=opt.dataset.overview;r.href=opt.dataset.guide;}}
if(!ctx)throw new Error('Canvas is not available');
let active=0,yaw=-.17,progress=0,playing=false,frame=0,stage=-1,pointer=null,dpr=1,w=680,h=420,labels=[];
const peakGeo=[37.35250,-3.07583], shiraGeo=[37.226,-3.056], mawenziGeo=[37.454,-3.094];
const raw=atob(atlasDEM.cells), samples=new Uint16Array(atlasDEM.width*atlasDEM.height);
for(let i=0;i<samples.length;i++)samples[i]=raw.charCodeAt(i*2)+256*raw.charCodeAt(i*2+1);
const W=7.45,Z=6.10,terrain=[], PI=Math.PI;
const clamp=(x,lo,hi)=>Math.max(lo,Math.min(hi,x)), lerp=(a,b,t)=>a+(b-a)*t;
const ease=(lo,hi,v)=>{const t=clamp((v-lo)/(hi-lo),0,1);return t*t*(3-2*t)};
const geo=(lon,lat)=>[lerp(-W,W,(lon-atlasDEM.west)/(atlasDEM.east-atlasDEM.west)),lerp(-Z,Z,(atlasDEM.north-lat)/(atlasDEM.north-atlasDEM.south))];
const peak=geo(...peakGeo),shira=geo(...shiraGeo),mawenzi=geo(...mawenziGeo);
// Rounded illustration anchors, not GPS waypoints. The drawn links are not surveyed trail geometry.
const notePositions={
 startMar:[37.517,-3.243],mand:[37.513,-3.182],horo:[37.439,-3.140],saddle:[37.415,-3.100],kibo:[37.389,-3.082],gil:[37.368,-3.075],uhuru:peakGeo,
 startMach:[37.239,-3.173],mach:[37.266,-3.096],sh2:[37.281,-3.063],lava:[37.327,-3.069],bar:[37.330,-3.096],kar:[37.353,-3.111],barafu:[37.379,-3.100],stella:[37.363,-3.078],
 startLem:[37.166,-2.973],mti:[37.176,-2.997],sh1:[37.231,-3.016],startRon:[37.424,-2.936],simba:[37.420,-2.970],second:[37.414,-3.001],maw:[37.446,-3.081],
 startUmb:[37.301,-3.191],umb:[37.312,-3.130],moir:[37.310,-3.047],buffalo:[37.373,-3.019],third:[37.405,-3.040],school:[37.394,-3.063],
 startShi:[37.188,-2.998]
};
Object.entries(notePositions).forEach(([key,loc])=>{[nodes[key][1],nodes[key][2]]=geo(...loc);});
const views={
 oblique:{name:'Oblique',pitch:57,yaw:-.21,f:1.24},
 profile:{name:'Side profile',pitch:15,yaw:-.12,f:1.04},
 top:{name:'Top-down',pitch:90,yaw:0,f:.85}
};
let summitFocus=false; let preset='oblique',pitch=views.oblique.pitch,cameraScale=1,sceneDirty=true;
yaw=views.oblique.yaw;
let naturalRelief=null, readyToPaint=false;
const behind=document.createElement('canvas'),ground=behind.getContext('2d');
const hgt=(m)=>Math.max(-.25,(m-995)*.00042);
function elevation(x,z){
 const gx=clamp((x+W)/(2*W),0,1)*(atlasDEM.width-1),gy=clamp((z+Z)/(2*Z),0,1)*(atlasDEM.height-1);
 const i=Math.min(atlasDEM.width-2,Math.floor(gx)),j=Math.min(atlasDEM.height-2,Math.floor(gy)),tx=gx-i,ty=gy-j,p=j*atlasDEM.width+i;
 return lerp(lerp(samples[p],samples[p+1],tx),lerp(samples[p+atlasDEM.width],samples[p+atlasDEM.width+1],tx),ty);
}
const colors=[
 [850,[143,139,92]],[1300,[126,130,79]],[1660,[70,102,56]],[2020,[41,83,51]],[2400,[49,95,56]],
 [2800,[64,102,59]],[3160,[98,112,70]],[3650,[131,124,83]],[4110,[141,113,87]],
 [4650,[124,106,89]],[5200,[159,136,114]],[5895,[171,146,127]]
];
function surface(x,z,m,dx,dz){
 const slope=Math.hypot(dx,dz),coarse=Math.sin(x*3.6+z*.9)*Math.cos(z*4.9-x*1.3),
  detail=Math.cos(x*32.9-z*21)*Math.sin(z*25+x*19.7),south=ease(-3,2,z),
  alt=m+(coarse*116+detail*44)+(1-south)*140;
 let i=0;while(i<colors.length-2&&alt>colors[i+1][0])i++;
 const a=colors[i],b=colors[i+1],t=ease(a[0],b[0],alt);
 let rgb=a[1].map((v,k)=>lerp(v,b[1][k],t));
 const exposed=ease(.40,1.60,slope)*ease(2600,4900,m)*.20;
 rgb=rgb.map((n,k)=>lerp(n,[154,119,95][k],exposed));
 const rx=x-peak[0],rz=z-peak[1], iceRadius=Math.hypot(rx*1.16,rz),
  iceContour=Math.sin(rx*12.6+rz*8.2)*.12+Math.cos(rz*15.3-rx*4.9)*.11+detail*.075,
  ice=ease(5460,5770,m)*(1-ease(.25,.89,iceRadius+iceContour))*
   ease(-.18,.30,Math.sin(rz*6.4-rx*2.1)+.49*Math.cos(rx*9.05+rz*5.1)+detail*.22);
 rgb=rgb.map((n,k)=>lerp(n,[210,225,226][k],ice*.98));
 const normalLen=Math.hypot(dx,1,dz);
 const sun=clamp((dx*.56+.69+dz*.45)/normalLen,-.14,1);
 const shade=.63+sun*.41+detail*.05+coarse*.033;
 const haze=ease(3,-3,z)*.047;
 return 'rgb('+rgb.map((v,k)=>Math.round(clamp(v*shade+haze*[117,153,164][k],0,255))).join(',')+')';
}
function prepareSoftwareMesh(){
 if(terrain.length)return;
 // Lower-density mesh with genuine high-detail elevations and natural material
 // for machines without WebGL. Use a smaller grid on narrow screens.
 const nx=w<500?145:193,nz=w<500?119:159;
 for(let j=0;j<nz-1;j++)for(let i=0;i<nx-1;i++){
  const x=lerp(-W,W,i/(nx-1)),z=lerp(-Z,Z,j/(nz-1)),xp=lerp(-W,W,(i+1)/(nx-1)),zp=lerp(-Z,Z,(j+1)/(nz-1));
  const corners=[[x,z,hgt(sampleRelief(x,z))],[xp,z,hgt(sampleRelief(xp,z))],[xp,zp,hgt(sampleRelief(xp,zp))],[x,zp,hgt(sampleRelief(x,zp))]];
  terrain.push({t:[corners[0],corners[1],corners[2]],color:reliefMaterialColor(x+(xp-x)*.66,z+(zp-z)*.33)});
  terrain.push({t:[corners[0],corners[2],corners[3]],color:reliefMaterialColor(x+(xp-x)*.33,z+(zp-z)*.66)});
 }
}
function cameraGeometry(){
 const c=Math.cos(yaw),si=Math.sin(yaw),ct=Math.cos(pitch*PI/180),st=Math.sin(pitch*PI/180),top=preset==='top';
 const scale=(viewpoint?Math.min(w/16,h/8):Math.min(w/18.65,h/(top?12.9:9.2)))*cameraScale;
 const center=viewpoint?(viewpoint.center??.67):(top?.51:(preset==='profile'?.64:.61));
 const offsetX=summitFocus?(peak[0]*c-peak[1]*si)*scale:(viewpoint&&w>=900?-w*viewpoint.offset:(sequence&&w>=900?-w*.09:0));
 const offsetY=summitFocus?(peak[0]*si+peak[1]*c)*scale:0;
 return {w,h,dpr,c,si,ct,st,scale,center,top,offsetX,offsetY,focusX:viewpoint?.x||0,focusZ:viewpoint?.z||0,focusY:viewpoint?.y||0,distance:viewpoint?.distance||0};
}
function projection(X,Z,Y){
 const g=cameraGeometry(),x=X-g.focusX,z=Z-g.focusZ,y=Y-g.focusY,rx=x*g.c-z*g.si,depth=x*g.si+z*g.c;
 const groundDepth=depth*g.st-y*g.ct, zoom=g.top?1:(g.distance?g.distance/Math.max(g.distance*.27,g.distance-depth):1+depth*.011);
 return [w*.5+rx*g.scale*zoom-g.offsetX,h*g.center+groundDepth*g.scale*zoom-g.offsetY,depth*g.ct+y*g.st];
}
function onTerrain(x,z){return projection(x,z,hgt(sampleRelief(x,z))+.018);}
function projectTrail(x,z){return onTerrain(x,z);}
function drawTerrain(){
 ground.setTransform(dpr,0,0,dpr,0,0);
 const sky=ground.createLinearGradient(0,0,0,h);
 if(preset==='top'){sky.addColorStop(0,'#23322c');sky.addColorStop(1,'#151f1b');}
 else{sky.addColorStop(0,'#7195bf');sky.addColorStop(.31,'#a8b9d4');sky.addColorStop(.61,'#dadee4');sky.addColorStop(1,'#8699a1');}
 ground.fillStyle=sky;ground.fillRect(0,0,w,h);
 if(preset!=='top'){
  for(const [x,y,rx,ry,a] of [[.12,.22,.28,.11,.17],[.65,.19,.28,.10,.12],[.40,.35,.58,.13,.22],[.88,.40,.38,.09,.11]]){
   ground.save();ground.translate(x*w,y*h);ground.scale(rx*w,ry*h);
   const cl=ground.createRadialGradient(0,0,0,0,0,1);cl.addColorStop(0,'rgba(255,237,202,'+a+')');cl.addColorStop(1,'rgba(255,237,202,0)');
   ground.fillStyle=cl;ground.fillRect(-1,-1,2,2);ground.restore();
  }
 }
 if(!naturalRelief)naturalRelief=createNaturalRelief();
 const relief=naturalRelief.render(cameraGeometry());
 if(relief){ground.drawImage(relief,0,0,w,h);sceneDirty=false;return;}
 prepareSoftwareMesh();
 const projected=terrain.map(({t,color})=>{const p=t.map(a=>projection(...a));return {p,color,d:(p[0][2]+p[1][2]+p[2][2])/3};}).sort((a,b)=>a.d-b.d);
 for(const {p,color} of projected){
  ground.beginPath();ground.moveTo(p[0][0],p[0][1]);ground.lineTo(p[1][0],p[1][1]);ground.lineTo(p[2][0],p[2][1]);ground.closePath();ground.fillStyle=color;ground.strokeStyle=color;ground.lineWidth=.64;ground.fill();ground.stroke();
 }
 sceneDirty=false;
}
function landmark(point,name,dy,dx){
 const [x,y]=onTerrain(...point),dir=dx<0?'right':'left';ctx.font=(name==='Uhuru Peak · Kibo'?'750':'650')+' 13px system-ui';
 const tw=ctx.measureText(name).width, tx=clamp(x+dx,dir==='right'?tw+7:7,dir==='right'?w-7:w-tw-7),ty=clamp(y+dy,44,h-17);
 ctx.textAlign=dir;ctx.lineWidth=3.4;ctx.strokeStyle='#182317';ctx.strokeText(name,tx,ty);ctx.fillStyle='#fff7e1';ctx.fillText(name,tx,ty);
 ctx.textAlign='left';
}

function poly(points,style,width,alpha=1){
 if(points.length<2)return;ctx.globalAlpha=alpha;ctx.lineWidth=width;ctx.strokeStyle=style;ctx.lineCap='round';ctx.lineJoin='round';ctx.beginPath();ctx.moveTo(points[0][0],points[0][1]);for(let j=1;j<points.length;j++)ctx.lineTo(points[j][0],points[j][1]);ctx.stroke();ctx.globalAlpha=1;
}
function trail(rr,n=1){
 const p=rr.points,result=[],v=clamp(n,0,1)*(p.length-1);
 for(let j=0;j<=Math.ceil(v*10);j++){
  const u=Math.min(v,j/10),k=Math.min(p.length-2,Math.floor(u)),q=u-k;
  const aa=p[k],bb=p[k+1],bend=Math.sin(q*PI)*.09*(k%2?1:-1);
  result.push(projectTrail(aa[1]+(bb[1]-aa[1])*q+bend,aa[2]+(bb[2]-aa[2])*q));
 }
 return result;
}
function dot([x,y],color,rad,stroke='#15241b'){ctx.beginPath();ctx.arc(x,y,rad,0,PI*2);ctx.fillStyle=color;ctx.fill();ctx.strokeStyle=stroke;ctx.lineWidth=1.5;ctx.stroke();}
function paint(){
 if(!ctx||!ground||!readyToPaint)return;
 if(sceneDirty)drawTerrain();
 ctx.setTransform(dpr,0,0,dpr,0,0);ctx.clearRect(0,0,w,h);ctx.drawImage(behind,0,0,w,h);
 const inStory=sequence&&!manualOverride, showRoute=inStory?scrollStory.showLabels:1;
 const otherReveal=inStory?scrollStory.others:.75;
 if(otherReveal>.001){
  for(let j=0;j<routes.length;j++)if(j!==active){
   const path=trail(routes[j],inStory?otherReveal:1);
   poly(path,'#15251e',2.3,.35*otherReveal);poly(path,routes[j].color,1.45,.74*otherReveal);
  }
 }
 const rr=routes[active],lived=trail(rr,progress);
 if(!inStory){const line=trail(rr);poly(line,'#10221b',4,.65);poly(line,rr.color,2.1,.7);}
 if(showRoute>.001){
  poly(lived,'#fff4da',7.2,.58*showRoute);poly(lived,'#162a20',5.2,.82*showRoute);poly(lived,rr.color,3.7,showRoute);
 }
 labels=rr.points.map(([label,x,z])=>({label,p:projectTrail(x,z)}));
 if(showRoute>.02)labels.forEach(({p,label},j)=>{
  if((inStory&&j>stage)||p[0]<10||p[0]>w-10||p[1]<32||p[1]>h-18)return;
  const current=j===stage;
  dot(p,current?'#fff3cf':rr.color,current?9:5.6);
  ctx.font=(current?'800':'700')+' '+(current?10:9)+'px system-ui';
  ctx.textAlign='center';ctx.textBaseline='middle';ctx.fillStyle='#19291f';
  ctx.fillText(String(j+1),p[0],p[1]+.4);
  ctx.textAlign='left';ctx.textBaseline='alphabetic';
 });
 if(showRoute>.02){
  const marker=lived[lived.length-1];
  if(marker)dot(marker,rr.color,4.2,'#fff9df');
  if(stage>=0 && stage<rr.points.length-1){const point=rr.points[stage];landmark([point[1],point[2]],point[0],-22,12);}
 }
 if(!inStory||scrollStory.light>.75){
  const end=onTerrain(...peak);dot(end,'#fff6df',4.8);
  landmark(shira,'Shira Plateau',-17,-11);landmark(mawenzi,'Mawenzi',-19,12);landmark(peak,'Uhuru Peak · Kibo',-18,-9);
 }
 if(inStory&&scrollStory.light<.55)return;
 const n=onTerrain(0,-5.46);ctx.font='750 13px system-ui';ctx.strokeStyle='#142118';ctx.lineWidth=3;ctx.fillStyle='#fff1ce';
 ctx.strokeText('N',n[0]-4,n[1]-13);ctx.fillText('N',n[0]-4,n[1]-13);
}
function fit(){const box=cv.getBoundingClientRect();w=box.width||680;h=box.height||420;dpr=Math.min(1.6,devicePixelRatio||1);cv.width=Math.round(w*dpr);cv.height=Math.round(h*dpr);behind.width=cv.width;behind.height=cv.height;sceneDirty=true;paint();}
function stop(){playing=false;if(frame)cancelAnimationFrame(frame);frame=0;$('play').textContent=progress>=1?'Replay ascent':'Play ascent';}
function set(n, force=false){
 progress=clamp(n,0,1);if(manualOverride)root.style.setProperty('--kili-route-progress',String(progress));const rr=routes[active],at=Math.min(rr.points.length-1,Math.floor(progress*(rr.points.length-1)+.00001));$('scrub').value=Math.round(progress*100);$('pct').value=Math.round(progress*100)+'%'; $('station-meter').value=Math.round(progress*100);
 if(at!==stage||force){stage=at;
 const liveRoute=root.querySelector('[data-kili-live-route]'),liveName=root.querySelector('[data-kili-live-name]'),liveProgress=root.querySelector('[data-kili-live-progress]');
 if(liveRoute)liveRoute.textContent=rr.name.toUpperCase()+' · SELECTED ROUTE';
 if(liveName)liveName.textContent=rr.points[stage][0];
 if(liveProgress)liveProgress.textContent='Station '+(stage+1)+' of '+rr.points.length;
 $('station-progress').textContent='Station '+(stage+1)+' of '+rr.points.length;$('stage-caption').textContent=(stage===rr.points.length-1?'Summit: ':'Checkpoint: ')+rr.points[stage][0];$('stages').querySelectorAll('button').forEach((b,j)=>{b.dataset.completed=String(j<stage);if(j===stage)b.setAttribute('aria-current','true');else b.removeAttribute('aria-current');});}
 paint();
}
function select(i){stop();active=i;const rr=routes[i];routeSelect.value=rr.slug;$('guide').href=rr.href;rt.querySelectorAll('button').forEach((b,j)=>b.setAttribute('aria-pressed',String(i===j)));
 $('approach').textContent=rr.side;$('route-name').textContent=rr.name;$('desc').textContent=rr.desc; $('stages').replaceChildren();
 rr.points.forEach(([label],index)=>{const li=document.createElement('li'),b=document.createElement('button');b.type='button';const number=document.createElement('span'),caption=document.createElement('span');number.className='stage-number';number.setAttribute('aria-hidden','true');number.textContent=String(index+1).padStart(2,'0');caption.className='stage-text';caption.textContent=label;b.setAttribute('aria-label','Station '+(index+1)+': '+label);b.append(number,caption);if(index===rr.points.length-1){const elev=document.createElement('span');elev.className='stage-elevation';elev.textContent='5,895 m';b.append(elev);}b.onclick=()=>{stop();set(index/(rr.points.length-1));};li.append(b);$('stages').append(li);});
 set(0,true);stop();
}
routes.forEach((r,i)=>{
 const b=document.createElement('button'),sw=document.createElement('span');b.type='button';sw.className='swatch';sw.setAttribute('aria-hidden','true');b.append(sw,document.createTextNode(r.name));b.style.setProperty('--rc',r.color);b.onclick=()=>select(i);rt.append(b);
 const row=document.createElement('div'),head=document.createElement('strong');head.textContent=r.name+': ';row.append(head,document.createTextNode(r.points.map(p=>p[0]).join(' → ')));$('legend').append(row);
});
$('play').onclick=()=>{
 if(mq.matches){stop();set(progress>=1?0:1);stop();return;}
 if(playing){stop();return;}if(progress>=1)set(0);
 let prev=null;playing=true;$('play').textContent='Pause ascent';
 const tick=now=>{if(!playing)return;if(prev!==null)set(progress+Math.min(50,now-prev)/10500);prev=now;if(progress>=1)stop();else frame=requestAnimationFrame(tick);};frame=requestAnimationFrame(tick);
};
$('summit').onclick=()=>{stop();set(1);stop();};
$('scrub').addEventListener('input',()=>{stop();set(Number($('scrub').value)/100);stop();});
function rotate(d){yaw+=d;sceneDirty=true;paint();}
function zoom(mult){cameraScale=clamp(cameraScale*mult,.65,2.6);sceneDirty=true;paint();}
$('zoom-in').onclick=()=>zoom(1.2);
$('zoom-out').onclick=()=>zoom(1/1.2);
cv.addEventListener('keydown',e=>{if(e.key==='ArrowLeft'){e.preventDefault();rotate(-PI/8);}else if(e.key==='ArrowRight'){e.preventDefault();rotate(PI/8);}else if(e.key==='+'||e.key==='='){e.preventDefault();zoom(1.2);}else if(e.key==='-'){e.preventDefault();zoom(1/1.2);}else if(e.key==='Home'){e.preventDefault();camera('oblique');}});
routeSelect.addEventListener('change',()=>{const i=routes.findIndex(r=>r.slug===routeSelect.value);if(i!==-1)select(i);});
function camera(key){
 viewpoint=null; summitFocus=false; $('above-summit').setAttribute('aria-pressed','false'); preset=key;const v=views[key];yaw=v.yaw;pitch=v.pitch;cameraScale=v.f;
 Object.keys(views).forEach(k=>$(k).setAttribute('aria-pressed',String(k===key)));
 sceneDirty=true;paint();motionStatus();
}
Object.keys(views).forEach(k=>$(k).onclick=()=>camera(k));
$('above-summit').onclick=()=>{stop();camera('top');summitFocus=true;$('above-summit').setAttribute('aria-pressed','true');$('top').setAttribute('aria-pressed','false');cameraScale=2.2;sceneDirty=true;set(1,true);stop();motionStatus();};
$('left').onclick=()=>rotate(-PI/8);$('right').onclick=()=>rotate(PI/8);
$('reset').onclick=()=>{stop();camera('oblique');set(0,true);stop();};
cv.addEventListener('pointerdown',e=>{pointer={id:e.pointerId,x:e.clientX,y:e.clientY,drag:false};});
cv.addEventListener('pointermove',e=>{if(!pointer||pointer.id!==e.pointerId)return;const dx=e.clientX-pointer.x,dy=e.clientY-pointer.y;if(!pointer.drag&&Math.abs(dx)<6&&Math.abs(dy)<6)return;if(!pointer.drag&&Math.abs(dy)>Math.abs(dx)){pointer=null;return;}if(!pointer.drag){pointer.drag=true;cv.setPointerCapture?.(e.pointerId);}rotate(dx*.012);pointer.x=e.clientX;pointer.y=e.clientY;});
cv.addEventListener('pointerup',e=>{
 const was=pointer;pointer=null;
 if(!was||was.drag||was.id!==e.pointerId)return;
 const box=cv.getBoundingClientRect(),x=e.clientX-box.left,y=e.clientY-box.top;
 let hit=-1,best=16;
 labels.forEach(({p},i)=>{const d=Math.hypot(p[0]-x,p[1]-y);if(d<best){best=d;hit=i;}});
 if(hit>=0){stop();set(hit/(routes[active].points.length-1),true);stop();}
});cv.addEventListener('pointercancel',()=>pointer=null);
function motionStatus(){$('view-status').textContent=(summitFocus?'Above Uhuru Peak':views[preset].name)+(mq.matches?' · Reduced motion':' · Drag to rotate');}
function motion(){stop();motionStatus();}
let initialized=false;
function setZoneCamera(i){
 if(i===currentZone)return false;
 const prior=currentZone;currentZone=i;const zone=zoneViews[i],rr=routes[active],point=rr.points[Math.min(rr.points.length-1,Math.floor(zone.route*(rr.points.length-1)))];
 const x=point[1]+(peak[0]-point[1])*zone.shift,z=point[2]+(peak[1]-point[2])*zone.shift;
 const fade=root.querySelector('[data-kili-camera-transition]');
 if(prior>=0&&readyToPaint&&fade&&!mq.matches){
  fade.style.transition='none';fade.width=cv.width;fade.height=cv.height;fade.getContext('2d').drawImage(cv,0,0);fade.style.opacity='1';
 }
 viewpoint={x,z,y:hgt(sampleRelief(x,z))+.04,distance:zone.distance,offset:zone.offset,center:zone.center};summitFocus=false;preset='oblique';pitch=zone.pitch;yaw=zone.yaw;cameraScale=zone.zoom;sceneDirty=true;
 root.dataset.terrainZone=String(i+1);
 root.querySelectorAll('[data-kili-zone]').forEach((b,j)=>b.setAttribute('aria-pressed',String(i===j)));
 const tag=root.querySelector('[data-kili-zone-name]');if(tag)tag.textContent=zone.name;
 if(prior>=0&&readyToPaint&&fade&&!mq.matches)requestAnimationFrame(()=>{fade.style.transition='opacity 720ms ease';fade.style.opacity='0';});
 return true;
}
function updateStory(force=false){
 if(!sequence||!initialized)return;
 const box=sequence.getBoundingClientRect(),view=sequence.querySelector('.kili-mountain-stage').getBoundingClientRect().height;
 const t=clamp(-box.top/Math.max(1,box.height-view),0,1);
 const next=manualOverride?journeyState(1,true):journeyState(t,mq.matches);
 root.style.setProperty('--kili-light',String(next.light));
 root.style.setProperty('--kili-photo-opacity',String(next.photo));
 root.dataset.photoOpacity=String(Math.round(next.photo*100));
 root.dataset.kiliDaylight=String(next.photo<.34);
 root.style.setProperty('--kili-route-label',String(next.showLabels));
 root.style.setProperty('--kili-route-progress',String(manualOverride?progress:next.route));
 if(manualOverride){if(force)paint();return;}
 let zoneChanged=false;if(!mq.matches){let selected=0;zoneViews.forEach((zone,i)=>{if(t>=zone.at)selected=i});zoneChanged=setZoneCamera(selected);}else if(viewpoint){viewpoint=null;camera('oblique');}
 const changed=zoneChanged||Math.abs(next.route-scrollStory.route)>.001||Math.abs(next.light-scrollStory.light)>.01||Math.abs(next.others-scrollStory.others)>.005||force;
 scrollStory=next;
 if(changed)set(next.route,force);
 root.dataset.journeyProgress=String(Math.round(t*100));
 root.dataset.routeReveal=String(Math.round(next.route*100));
}
function requestStory(){if(!pendingScroll)pendingScroll=requestAnimationFrame(()=>{pendingScroll=0;updateStory();});}
async function begin(){
 if(initialized)return; initialized=true;
 await prepareSatelliteTexture();
 root.dataset.satelliteTexture=satelliteTextureAvailable()?'2017-nasa':'shaded-fallback';
 if(!satelliteTextureAvailable()){const credit=root.querySelector('.kili-immersive-terrain-credit');if(credit)credit.textContent='SRTM shaded elevation relief · approximate routes · texture unavailable';}
 $('interactive').hidden=false;$('fallback').hidden=true;
 select(Math.max(0,routes.findIndex(r=>r.slug===routeSelect.value)));camera('oblique');motion();
 if(new URLSearchParams(location.search).get('view')==='summit'){manualOverride=true;$('above-summit').click();}
 updateStory(true);
 readyToPaint=true;fit();root.setAttribute('data-kili-map-ready','');
 window.addEventListener('scroll',requestStory,{passive:true});

}
mq.addEventListener?.('change',()=>{if(initialized){motion();updateStory(true);}});
window.addEventListener('resize',()=>{if(initialized){fit();updateStory(true);}},{passive:true});
const explorer=root.querySelector('.kili-explorer-controls');
if(explorer){
 const manual=e=>{if(e.target.matches('button,select,input')||e.target.closest('button')){manualOverride=true;updateStory(true);}};
 explorer.addEventListener('click',manual,true);
 explorer.addEventListener('change',manual,true);
 explorer.addEventListener('input',manual,true);
}
root.querySelector('[data-kili-return-to-map]')?.addEventListener('click',()=>{manualOverride=true;updateStory(true);});
root.querySelectorAll('[data-kili-zone]').forEach((b,i)=>b.addEventListener('click',()=>{
 if(!sequence)return;manualOverride=false;currentZone=-1;
 const box=sequence.getBoundingClientRect(),stage=sequence.querySelector('.kili-mountain-stage').getBoundingClientRect().height;
 const target=(i+1)/7;
 window.scrollTo({top:box.top+scrollY+Math.max(1,box.height-stage)*target,behavior:mq.matches?'instant':'smooth'});
}));

if('IntersectionObserver' in window){
 const observer=new IntersectionObserver(entries=>{if(entries.some(e=>e.isIntersecting)){observer.disconnect();begin();}},{rootMargin:'240px'});
 observer.observe(root);
}else begin();
