(function(){var d=document,R=matchMedia('(prefers-reduced-motion: reduce)').matches;d.documentElement.classList.add('js');
function io(el,fn,th){if(!('IntersectionObserver' in window)){fn(true);return}new IntersectionObserver(function(e){e.forEach(function(v){fn(v.isIntersecting)})},{threshold:th||.25}).observe(el)}
/* article: steps slide in, then 1-2-3 plays */
[].forEach.call(d.querySelectorAll('.how'),function(h){var li=[].slice.call(h.querySelectorAll('.steps li')),t=null,k=-1;
 li.forEach(function(x,i){x.style.setProperty('--i',i)});
 function tick(){li.forEach(function(x){x.classList.remove('act')});k=(k+1)%li.length;li[k].classList.add('act')}
 io(h,function(on){if(on){h.classList.add('in');if(!R&&li.length>1&&!t){t=setTimeout(function(){tick();t=setInterval(tick,1500)},1100)}}else{clearTimeout(t);clearInterval(t);t=null;k=-1;li.forEach(function(x){x.classList.remove('act')})}},.3)});
/* index: each card plays its situations */
[].forEach.call(d.querySelectorAll('.stage'),function(s,idx){var q;try{q=JSON.parse(s.getAttribute('data-seq'))}catch(e){return}if(!q||!q.length)return;
 var a=[d.createElement('img'),d.createElement('img')],ph=d.createElement('div'),pi=d.createElement('img'),n=d.createElement('span'),t=d.createElement('span'),dots=d.createElement('span'),cur=0,si=0,sc=-1,timer=null,live=false;
 a.forEach(function(x){x.className='st-art';x.alt='';x.decoding='async';s.appendChild(x)});ph.className='st-ph';pi.alt='';ph.appendChild(pi);n.className='st-n';t.className='st-t';dots.className='st-d';
 q.forEach(function(){dots.appendChild(d.createElement('i'))});s.appendChild(ph);s.appendChild(n);s.appendChild(t);s.appendChild(dots);
 function re(el){el.classList.remove('on');void el.offsetWidth;el.classList.add('on')}
 function art(){var it=q[si];cur=1-cur;a[cur].src=it.a;a[cur].classList.add('on');a[1-cur].classList.remove('on');t.classList.remove('on');setTimeout(function(){t.textContent=it.t;t.classList.add('on')},250);
  [].forEach.call(dots.children,function(x,i){x.classList.toggle('on',i===si)});var nx=q[(si+1)%q.length];(new Image()).src=nx.a;it.s.forEach(function(u){(new Image()).src=u})}
 function step(){var it=q[si];sc++;if(sc>=it.s.length){sc=-1;si=(si+1)%q.length;ph.classList.remove('on');n.classList.remove('on');art();timer=setTimeout(step,it.s.length?1300:2600);return}
  pi.src=it.s[sc];n.textContent=sc+1;re(ph);re(n);timer=setTimeout(step,1700)}
 function start(){if(live)return;live=true;art();if(R){if(q[0].s[0]){pi.src=q[0].s[0];ph.style.transform='none';n.textContent='1';n.style.transform='none'}return}timer=setTimeout(step,900+idx%3*350)}
 function stop(){live=false;clearTimeout(timer)}
 io(s,function(on){on?start():(R||stop())},.35)});
})();