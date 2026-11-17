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
