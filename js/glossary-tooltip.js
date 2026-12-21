(function (Drupal, once) {

  function closeAll() {
    document.querySelectorAll('.glossary-term.is-open').forEach(function (term) {
      term.classList.remove('is-open');
    });
  }

  // Shift the tooltip so it stays inside the screen.
  function keepInViewport(tooltip) {
    tooltip.style.marginLeft = '0px';
    var rect = tooltip.getBoundingClientRect();
    var gap = 8;
    if (rect.left < gap) {
      tooltip.style.marginLeft = (gap - rect.left) + 'px';
    }
    else if (rect.right > window.innerWidth - gap) {
      tooltip.style.marginLeft = (window.innerWidth - gap - rect.right) + 'px';
    }
  }

  Drupal.behaviors.glossaryTooltip = {
    attach: function (context) {
      once('glossary-tooltip', '.glossary-term', context).forEach(function (term) {
        term.addEventListener('click', function (event) {
          if (event.target.closest('a')) {
            return;
          }
          var wasOpen = term.classList.contains('is-open');
          closeAll();
          if (!wasOpen) {
            term.classList.add('is-open');
            keepInViewport(term.querySelector('.glossary-term__tooltip'));
          }
        });
      });
    }
  };

  document.addEventListener('click', function (event) {
    if (!event.target.closest('.glossary-term')) {
      closeAll();
    }
  });

})(Drupal, once);