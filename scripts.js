/* js/script.js
   - Back to top button
   - IntersectionObserver for animations
   - Graceful fallback if IntersectionObserver absent
*/

// Wrap in DOMContentLoaded to ensure elements are present
document.addEventListener('DOMContentLoaded', () => {

  /* ---------- BACK TO TOP ---------- */
  let backToTop = document.getElementById('backToTop');

  // If button not present in HTML, create it and append
  if (!backToTop) {
    backToTop = document.createElement('button');
    backToTop.id = 'backToTop';
    backToTop.title = 'Retour en haut';
    backToTop.innerHTML = '↑';
    document.body.appendChild(backToTop);
  }

  // show/hide logic
  const showAfter = 400; // px
  const handleScrollVisibility = () => {
    if (window.scrollY > showAfter) {
      backToTop.style.display = 'flex';
      backToTop.style.alignItems = 'center';
      backToTop.style.justifyContent = 'center';
    } else {
      backToTop.style.display = 'none';
    }
  };
  window.addEventListener('scroll', handleScrollVisibility, { passive: true });
  handleScrollVisibility(); // initial check

  // click to scroll top
  backToTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  /* ---------- ANIMATIONS AU SCROLL ---------- */
  // Elements we want to animate
  const elementsToObserve = [
    ...document.querySelectorAll('section'),
    ...document.querySelectorAll('.skill-box'),
    ...document.querySelectorAll('.project'),
    ...document.querySelectorAll('.certif-card'),
    ...document.querySelectorAll('.about-text')
  ];

  // Prevent duplicates
  const uniq = Array.from(new Set(elementsToObserve));

  // Add a class to indicate they can be animated
  uniq.forEach(el => {
    // Only add fade-up if not already present
    if (!el.classList.contains('fade-up')) {
      el.classList.add('fade-up');
    }
  });

  // If IntersectionObserver is supported -> use it
  if ('IntersectionObserver' in window) {
    const ioOptions = { threshold: 0.18, rootMargin: '0px 0px -10% 0px' };
    const io = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target); // animate once
        }
      });
    }, ioOptions);

    uniq.forEach(el => io.observe(el));
  } else {
    // Fallback: simple scroll event
    const revealOnScroll = () => {
      const h = window.innerHeight;
      uniq.forEach(el => {
        const r = el.getBoundingClientRect();
        if (r.top < h - 80) el.classList.add('visible');
      });
    };
    window.addEventListener('scroll', revealOnScroll, { passive: true });
    // trigger once
    revealOnScroll();
  }

  /* ---------- small accessibility: handle "reduced motion" ---------- */
  const mq = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (mq.matches) {
    // Remove transitions and force visible state
    uniq.forEach(el => {
      el.classList.add('visible');
      el.style.transition = 'none';
    });
  }

});
