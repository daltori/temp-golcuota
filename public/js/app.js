(function(){
  function panels(n){return document.querySelectorAll('[data-panel="'+n+'"]');}
  document.querySelectorAll('[data-toggle]').forEach(function(b){b.addEventListener('click',function(e){e.preventDefault();var n=b.getAttribute('data-toggle');
    panels(n).forEach(function(p){p.hidden=!p.hidden;});
    document.querySelectorAll('[data-toggle="'+n+'"][aria-expanded]').forEach(function(x){x.setAttribute('aria-expanded',String(!panels(n)[0].hidden));});
    var pp=panels(n)[0];if(pp&&!pp.hidden){var ip=pp.querySelector('input');if(ip)ip.focus();}
    var l=document.querySelector('[data-label="'+n+'"]');if(l){l.textContent=panels(n)[0].hidden?l.getAttribute('data-open'):l.getAttribute('data-close');}});});
  document.querySelectorAll('[data-chipgroup]').forEach(function(g){g.querySelectorAll('.chip').forEach(function(c){c.addEventListener('click',function(){g.querySelectorAll('.chip').forEach(function(x){x.setAttribute('aria-pressed','false')});c.setAttribute('aria-pressed','true');});});});
  document.querySelectorAll('[data-scroll]').forEach(function(b){b.addEventListener('click',function(){var r=document.querySelector('.live-rail.desk');if(r)r.scrollBy({left:(+b.getAttribute('data-scroll'))*Math.round(r.clientWidth*0.8),behavior:'smooth'});});});
  document.addEventListener('keydown',function(e){if(e.key==='Escape'){['menu','search'].forEach(function(n){panels(n).forEach(function(p){p.hidden=true;});document.querySelectorAll('[data-toggle="'+n+'"][aria-expanded]').forEach(function(x){x.setAttribute('aria-expanded','false')});});}});
})();
