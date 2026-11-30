/**
 * Custom JavaScript
 *
 * Add your custom JS here
 */

document.addEventListener('DOMContentLoaded', function() {
	console.log('Besta theme loaded');

	// Add your custom JavaScript here
});

document.addEventListener('DOMContentLoaded', function () {
  const header = document.querySelector('.bsh-header');
  if (!header) return;

  const THRESHOLD = 30;

  function updateHeader() {
    const scrolled = window.scrollY > THRESHOLD;
    header.classList.toggle('bsh-has-bg', scrolled);
  }

  window.addEventListener('scroll', updateHeader, { passive: true });
  updateHeader();
});

// Expose the real header height as --gg-header-h so .gg-below-header can
// push page content below the fixed (overlay) sticky header.
document.addEventListener('DOMContentLoaded', function () {
  const header = document.querySelector('.bsh-header, header.wp-block-template-part');
  if (!header || !('ResizeObserver' in window)) return;

  const setHeight = () =>
    document.documentElement.style.setProperty('--gg-header-h', header.offsetHeight + 'px');

  new ResizeObserver(setHeight).observe(header);
  setHeight();
});
