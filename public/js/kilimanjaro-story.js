const clamp=n=>Math.max(0,Math.min(1,n));
const smooth=(a,b,t)=>{const n=clamp((t-a)/(b-a));return n*n*(3-2*n)};
export function journeyState(scrollFraction,reducedMotion=false){
 const t=clamp(scrollFraction);
 if(reducedMotion)return {light:1,photo:0,route:1,others:1,showLabels:1};
 return {light:smooth(0,.31,t),photo:1-smooth(.035,.235,t),route:clamp((t-.32)/.48),others:smooth(.82,.98,t),showLabels:smooth(.30,.37,t)};
}
