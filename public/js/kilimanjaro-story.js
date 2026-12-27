const story=document.querySelector('[data-kili-story]');
if(story){
 const mq=matchMedia('(prefers-reduced-motion: reduce)'), wide=matchMedia('(min-width: 992px)');
 let pending=0;
 function update(){
  pending=0;
  if(mq.matches||!wide.matches){story.removeAttribute('data-scroll-ready');story.style.setProperty('--reveal','1');story.style.setProperty('--drift','0px');return;}
  story.setAttribute('data-scroll-ready','');
  const box=story.getBoundingClientRect();
  const distance=Math.max(1,box.height-innerHeight);
  const raw=Math.max(0,Math.min(1,-box.top/distance)), eased=raw*raw*(3-2*raw);
  story.style.setProperty('--reveal',String(eased));
  story.style.setProperty('--drift',String(Math.round(raw*38))+'px');
 }
 function request(){if(!pending)pending=requestAnimationFrame(update);}
 window.addEventListener('scroll',request,{passive:true});
 wide.addEventListener?.('change',request);mq.addEventListener?.('change',request);
 window.addEventListener('resize',request,{passive:true});
 update();
}
