document.addEventListener('DOMContentLoaded',()=>{
 const toggle=document.querySelector('.nav-toggle'),nav=document.querySelector('.nav');
 toggle.addEventListener('click',()=>{const open=nav.classList.toggle('open');toggle.setAttribute('aria-expanded',String(open));toggle.textContent=open?'×':'☰';});
 nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{nav.classList.remove('open');toggle.setAttribute('aria-expanded','false');toggle.textContent='☰';}));
 document.getElementById('year').textContent=new Date().getFullYear();
 const date=document.querySelector('input[name="date"]'),now=new Date();date.min=new Date(now-now.getTimezoneOffset()*60000).toISOString().slice(0,10);
 const form=document.querySelector('.reservation-form');form.addEventListener('submit',e=>{if(!form.checkValidity()){e.preventDefault();form.reportValidity();}});
});