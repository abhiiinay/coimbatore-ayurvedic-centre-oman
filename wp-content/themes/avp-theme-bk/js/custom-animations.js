document.addEventListener("DOMContentLoaded", function () {

  if (window.innerWidth < 768) return;

  // ----------------------------
  // Restore saved scroll position (if any)
  // ----------------------------
  const savedScroll = sessionStorage.getItem("scroll-position");
  if (savedScroll) {
    window.scrollTo(0, parseFloat(savedScroll));
  }

  window.addEventListener("beforeunload", () => {
    sessionStorage.setItem("scroll-position", window.scrollY);
  });

  // ----------------------------
  // Scroll-triggered text animation (fade in + move up)
  // Replaces the Locomotive `data-scroll-call="text-animate"` trigger
  // with an IntersectionObserver on elements containing .animate-e
  // ----------------------------
  const animatedTitles = document.querySelectorAll('.animate-e');
  if (animatedTitles.length) {
    const titleObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          anime({
            targets: entry.target,
            opacity: [0, 1],
            translateY: [150, 0],
            easing: 'easeOutExpo',
            duration: 1200
          });
          titleObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });

    animatedTitles.forEach(title => titleObserver.observe(title));
  }

  // ----------------------------
  // Video scroll transform
  // ----------------------------
  function updateVideoTransform() {
    const videoSection = document.querySelector('.clients-say-section');
    if (!videoSection) return;

    const video = videoSection.querySelector('.inner-video');
    if (!video) return;

    const rect = videoSection.getBoundingClientRect();
    const windowHeight = window.innerHeight;

    if (rect.top < windowHeight && rect.bottom > 0) {
      const progress = (windowHeight - rect.top) / (windowHeight + rect.height);
      const zValue = -50 + (150 + 150) * progress; // starts at -175
      video.style.transform = `matrix3d(1,0,0,0, 0,1,0,0, 0,0,1,0, 0,${zValue},0,1)`;
    } else {
      video.style.transform = 'matrix3d(1,0,0,0, 0,1,0,0, 0,0,1,0, 0,-50,0,1)'; // reset
    }
  }

  // ----------------------------
  // Counter animation
  // ----------------------------
  function animateCounter(element, endValue) {
    anime({
      targets: element,
      innerHTML: [0, endValue],
      duration: 2000,
      easing: 'easeOutExpo',
      round: 1,
      update: function (anim) {
        const val = Math.floor(anim.animations[0].currentValue);
        element.innerHTML = val.toLocaleString();
      }
    });
  }

  let counterPlayed = false;

  function checkCounterTrigger() {
    const aboutBlock = document.querySelector('.about-content-block');
    if (!aboutBlock || counterPlayed) return;

    const rect = aboutBlock.getBoundingClientRect();

    if (rect.top < window.innerHeight * 0.8) {
      counterPlayed = true;
      document.querySelectorAll('.count.digits').forEach(counter => {
        const text = counter.textContent.replace(/[^\d]/g, '');
        const suffix = counter.textContent.replace(/\d|,/g, '');
        animateCounter(counter, parseInt(text));
        setTimeout(() => counter.innerHTML += suffix, 2200);
      });
    }
  }

  // ----------------------------
  // Native scroll listener (throttled via rAF)
  // ----------------------------
  let ticking = false;
  function onScroll() {
    if (!ticking) {
      window.requestAnimationFrame(() => {
        updateVideoTransform();
        checkCounterTrigger();
        ticking = false;
      });
      ticking = true;
    }
  }

  window.addEventListener('scroll', onScroll);
  window.addEventListener('load', () => {
    updateVideoTransform();
    checkCounterTrigger();
  });

  // Run once on init too, in case content is already in view
  updateVideoTransform();
  checkCounterTrigger();

  // ----------------------------
  // Reset transforms and text on window resize below 768px
  // ----------------------------
  window.addEventListener('resize', () => {
    if (window.innerWidth < 768) {
      const video = document.querySelector('.clients-say-section .inner-video');
      if (video) video.style.transform = 'matrix3d(1,0,0,0, 0,1,0,0, 0,0,1,0, 0,-175,0,1)';

      document.querySelectorAll('.section-title .title').forEach(t => {
        t.style.opacity = 1;
        t.style.transform = 'translateY(0)';
      });
    }
  });

});