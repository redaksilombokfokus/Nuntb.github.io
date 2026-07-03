// Minimal JS for demo static
document.addEventListener('DOMContentLoaded', function(){
  document.querySelectorAll('.count').forEach(function(el){
    var val = parseInt(el.textContent,10) || 0;
    el.textContent = '0';
    var start = 0;
    var step = Math.ceil(val / 40);
    var interval = setInterval(function(){
      start += step;
      if(start >= val){ el.textContent = val; clearInterval(interval); }
      else { el.textContent = start; }
    }, 30);
  });
});
