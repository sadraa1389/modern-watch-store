document.addEventListener('DOMContentLoaded',()=>{
 AOS.init({duration:1100,once:true,offset:70,easing:'ease-out-cubic'});
 const header=document.querySelector('.site-header'); window.addEventListener('scroll',()=>header?.classList.toggle('scrolled',scrollY>30));
 const menuToggle=document.querySelector('.menu-toggle'); const overlay=document.querySelector('.mobile-menu-overlay');
 function closeMenu(){document.body.classList.remove('menu-open');menuToggle?.setAttribute('aria-expanded','false');}
 menuToggle?.addEventListener('click',()=>{const open=document.body.classList.toggle('menu-open');menuToggle.setAttribute('aria-expanded',open?'true':'false');}); overlay?.addEventListener('click',closeMenu);
 document.querySelectorAll('.main-nav a').forEach(a=>a.addEventListener('click',closeMenu));
 const slides=[...document.querySelectorAll('.hero-slide')],dots=[...document.querySelectorAll('.dots i')]; let n=0;
 function show(i){n=(i+slides.length)%slides.length;slides.forEach((s,j)=>s.classList.toggle('active',j===n));dots.forEach((d,j)=>d.classList.toggle('active',j===n))}
 document.querySelector('.next')?.addEventListener('click',()=>show(n+1));document.querySelector('.prev')?.addEventListener('click',()=>show(n-1));dots.forEach((d,i)=>d.onclick=()=>show(i));if(slides.length>1)setInterval(()=>show(n+1),8500);
 const reviewTrack=document.querySelector('.review-track');const reviewDots=[...document.querySelectorAll('.review-dots i')];let reviewPage=0;
 function reviews(i){if(!reviewTrack)return;const per=innerWidth<768?1:3,pages=Math.max(1,Math.ceil(reviewTrack.children.length/per));reviewPage=(i+pages)%pages;reviewTrack.style.transform=`translateX(${reviewPage*100}%)`;reviewDots.forEach((d,j)=>d.classList.toggle('active',j===reviewPage));}
 document.querySelector('.review-next')?.addEventListener('click',()=>reviews(reviewPage+1));document.querySelector('.review-prev')?.addEventListener('click',()=>reviews(reviewPage-1));reviewDots.forEach((d,i)=>d.onclick=()=>reviews(i));
 const productTrack=document.querySelector('.product-scroll'); let productPage=0;
 function productStep(dir){if(!productTrack)return;const card=productTrack.querySelector('.product-card');const step=(card?.getBoundingClientRect().width||260)+14;productTrack.scrollBy({left:dir*step*2,behavior:'smooth'});}
 document.querySelector('.product-next')?.addEventListener('click',()=>productStep(-1));document.querySelector('.product-prev')?.addEventListener('click',()=>productStep(1));
 const discountTrack=document.querySelector('.discount-scroll'); function discountStep(dir){if(!discountTrack)return;const card=discountTrack.querySelector('.discount-card');const step=(card?.getBoundingClientRect().width||260)+14;discountTrack.scrollBy({left:dir*step*2,behavior:'smooth'});} document.querySelector('.discount-next')?.addEventListener('click',()=>discountStep(-1));document.querySelector('.discount-prev')?.addEventListener('click',()=>discountStep(1));
 const discountTrack=document.querySelector('.discount-scroll');
 function discountStep(dir){if(!discountTrack)return;const card=discountTrack.querySelector('.discount-card');const gap=14;const step=(card?.getBoundingClientRect().width||260)+gap;discountTrack.scrollBy({left:dir*step*2,behavior:'smooth'});}
 document.querySelector('.discount-next')?.addEventListener('click',()=>discountStep(-1));document.querySelector('.discount-prev')?.addEventListener('click',()=>discountStep(1));
 if(new URLSearchParams(location.search).get('sent')) alert('نظر شما با موفقیت ثبت شد و پس از تأیید نمایش داده می‌شود.');
});