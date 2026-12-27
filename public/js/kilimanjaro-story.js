const clamp=n=>Math.max(0,Math.min(1,n));
const smooth=(a,b,t)=>{const n=clamp((t-a)/(b-a));return n*n*(3-2*n)};
export function journeyState(scrollFraction,reducedMotion=false){
 const t=clamp(scrollFraction);
 if(reducedMotion)return {light:1,photo:0,route:1,others:1,showLabels:1};
 return {light:smooth(0,.17,t),photo:1-smooth(.015,.135,t),route:clamp((t-.74)/.23),others:smooth(.96,1,t),showLabels:smooth(.73,.77,t)};
}
