// pa.js - small helpers for active links or UI
document.addEventListener('DOMContentLoaded', ()=> {
  // highlight current link by pathname
  try {
    const path = window.location.pathname;
    document.querySelectorAll('.sidebar .nav-link').forEach(a=>{
      if(a.getAttribute('href') && path.endsWith(a.getAttribute('href').split('/').pop())) {
        document.querySelectorAll('.sidebar .nav-link').forEach(x=>x.classList.remove('active'));
        a.classList.add('active');
      }
    });
  } catch(e){}
});
