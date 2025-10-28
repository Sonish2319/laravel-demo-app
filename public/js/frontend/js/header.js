document.getElementById('lang-toggle').addEventListener('click', function(e){
    e.preventDefault();
    $(this).parent().toggleClass('is-open');
  });
  