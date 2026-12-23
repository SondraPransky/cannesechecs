const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
const cl=x=>Math.min(1,Math.max(0,x)),lin=(t,a,b)=>cl((t-a)/(b-a)),eo=x=>1-Math.pow(1-x,3);
const back=x=>{const c=1.7;return 1+(c+1)*Math.pow(x-1,3)+c*Math.pow(x-1,2)};
const D=113/30,BEAT=60/128;
// éclair blanc à l'entrée, fondu bleu marine à la sortie (comme les autres scènes)
function cadre(t){ $('#fl').style.opacity=.62*(1-lin(t,0,.42)); $('#out').style.opacity=lin(t,D-.1,D); }
