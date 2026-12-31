document.addEventListener('DOMContentLoaded',()=>{
 const toggle=document.querySelector('.menu-toggle'),nav=document.querySelector('.nav nav');
 if(toggle&&nav){toggle.addEventListener('click',()=>{const open=nav.classList.toggle('open');toggle.textContent=open?'×':'☰';toggle.setAttribute('aria-expanded',String(open));});nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{nav.classList.remove('open');toggle.textContent='☰';toggle.setAttribute('aria-expanded','false')}));}
 const items=document.querySelectorAll('.reveal');
 if('IntersectionObserver'in window){const io=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');io.unobserve(e.target)}}),{threshold:.12,rootMargin:'0px 0px -35px 0px'});items.forEach((el,i)=>{el.style.transitionDelay=(i%4)*65+'ms';io.observe(el)});}else items.forEach(el=>el.classList.add('visible'));
 // Subtle pointer parallax on the hero visual; automatically disabled for touch/reduced-motion.
 const visual=document.querySelector('.visual-frame');
 if(visual&&matchMedia('(pointer:fine)').matches&&!matchMedia('(prefers-reduced-motion: reduce)').matches){
  const parent=visual.parentElement;
  parent.addEventListener('pointermove',e=>{const r=parent.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;visual.style.transform=`perspective(1000px) rotateY(${x*5-2}deg) rotateX(${-y*4}deg) translateY(-3px)`});
  parent.addEventListener('pointerleave',()=>visual.style.transform='perspective(1000px) rotateY(-5deg)');
 }
 // Smooth anchor navigation for service detail links.
 document.querySelectorAll('a[href*="#"]').forEach(a=>a.addEventListener('click',()=>{const id=a.getAttribute('href').split('#')[1];if(id){const target=document.getElementById(id);if(target)target.classList.add('anchor-arrive')}}));
});
