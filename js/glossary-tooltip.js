(function (Drupal, once) {

  function closeAll() {
    document.querySelectorAll('.glossary-term.is-open').forEach(function (term) {
      term.classList.remove('is-open');
    });
  }

  // Shift the tooltip so it stays inside the screen.
  function keepInViewport(term) {
    var tooltip = term.querySelector('.glossary-term__tooltip');
    var gap = 8;
    var area = term.closest('div') || document.documentElement;
    var areaRect = area.getBoundingClientRect();
    var left = Math.max(gap, areaRect.left);
    var right = Math.min(document.documentElement.clientWidth - gap, areaRect.right);

    term.classList.remove('is-below');
    tooltip.style.setProperty('--shift', '0px');
    var rect = tooltip.getBoundingClientRect();

    if (rect.top < gap) {
      term.classList.add('is-below');
    }
    if (rect.left < left) {
      tooltip.style.setProperty('--shift', (left - rect.left) + 'px');
    }
    else if (rect.right > right) {
      tooltip.style.setProperty('--shift', (right - rect.right) + 'px');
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
            keepInViewport(term);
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