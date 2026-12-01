/**
 * Hero Slideshow — supports legacy .hero-bg-slide and Soft Neo .nb-hero-slide
 */
import { prefersReducedMotion } from './utils.js';

export function initHeroSlideshow() {
  initHeroBgSlideshow();
  initPrincipalSlider();
  initMarqueeVisibility();
  initHeroSinkParallax();
}

export function initHeroBgSlideshow() {
  const slides = document.querySelectorAll('.nb-hero-slide, .hero-bg-slide');
  if (slides.length <= 1) return;

  const SLIDE_DURATION = 5;
  const ACTIVE = slides[0].classList.contains('is-active') || slides[0].classList.contains('nb-hero-slide')
    ? 'is-active'
    : 'active';

  const prefersReduced = prefersReducedMotion();
  const motionOff = document.documentElement.classList.contains('no-motion');

  let current = 0;
  let autoTimer = null;
  let isPaused = false;

  function goTo(next) {
    if (next === current) return;
    const outSlide = slides[current];
    const inSlide = slides[next];

    // Smooth cinematic crossfade & trigger Ken-Burns zoom
    slides.forEach(function (s, i) {
      if (i !== current && i !== next) {
        s.style.zIndex = '1';
        s.style.opacity = '0';
        s.classList.remove('active', 'is-active');
      }
    });

    outSlide.style.zIndex = '2';
    outSlide.style.opacity = '0';

    inSlide.style.zIndex = '3';
    inSlide.classList.remove('active', 'is-active');
    void inSlide.offsetWidth; // re-trigger Ken-Burns CSS animation from scale 1.0
    inSlide.classList.add(ACTIVE);
    inSlide.style.opacity = '1';

    setTimeout(() => {
      outSlide.classList.remove('active', 'is-active');
      outSlide.style.zIndex = '1';
      inSlide.style.zIndex = '2';
    }, 850);

    current = next;
    resetAutoTimer();
  }

  function advance() {
    if (!isPaused) {
      goTo((current + 1) % slides.length);
    }
  }

  function resetAutoTimer() {
    if (autoTimer) clearInterval(autoTimer);
    autoTimer = setInterval(advance, SLIDE_DURATION * 1000);
  }

  resetAutoTimer();
}

export function initHeroKineticGrid() {
  const canvas = document.getElementById('hero-kinetic-canvas');
  if (!canvas || prefersReducedMotion()) return;

  const ctx = canvas.getContext('2d');
  if (!ctx) return;

  let width = 0;
  let height = 0;
  const mouse = { x: -1000, y: -1000, active: false };
  const particles = [];
  const spacing = 45;
  let cols = 0;
  let rows = 0;

  function resize() {
    const parent = canvas.parentElement;
    width = canvas.width = parent ? parent.offsetWidth : window.innerWidth;
    height = canvas.height = parent ? parent.offsetHeight : window.innerHeight;
    cols = Math.ceil(width / spacing) + 1;
    rows = Math.ceil(height / spacing) + 1;

    particles.length = 0;
    for (let r = 0; r < rows; r++) {
      for (let c = 0; c < cols; c++) {
        particles.push({
          baseX: c * spacing,
          baseY: r * spacing,
          x: c * spacing,
          y: r * spacing,
          vx: 0,
          vy: 0,
        });
      }
    }
  }

  function onMouseMove(e) {
    const rect = canvas.getBoundingClientRect();
    mouse.x = e.clientX - rect.left;
    mouse.y = e.clientY - rect.top;
    mouse.active = true;
  }

  function onMouseLeave() {
    mouse.active = false;
    mouse.x = -1000;
    mouse.y = -1000;
  }

  const heroContainer = document.querySelector('.nb-hero, .typo-hero') || window;
  window.addEventListener('resize', resize);
  if (heroContainer.addEventListener) {
    heroContainer.addEventListener('mousemove', onMouseMove);
    heroContainer.addEventListener('mouseleave', onMouseLeave);
  }
  resize();

  function render() {
    ctx.clearRect(0, 0, width, height);
    for (let i = 0; i < particles.length; i++) {
      const p = particles[i];
      const dx = mouse.x - p.x;
      const dy = mouse.y - p.y;
      const dist = Math.sqrt(dx * dx + dy * dy);

      if (dist < 120 && mouse.active) {
        const angle = Math.atan2(dy, dx);
        const force = (120 - dist) / 120;
        p.vx -= Math.cos(angle) * force * 1.5;
        p.vy -= Math.sin(angle) * force * 1.5;
      }

      p.vx += (p.baseX - p.x) * 0.05;
      p.vy += (p.baseY - p.y) * 0.05;
      p.vx *= 0.85;
      p.vy *= 0.85;
      p.x += p.vx;
      p.y += p.vy;

      ctx.fillStyle = 'rgba(166, 23, 28, 0.35)';
      ctx.beginPath();
      ctx.arc(p.x, p.y, 1.5, 0, Math.PI * 2);
      ctx.fill();
    }
    requestAnimationFrame(render);
  }

  render();
}

export function initPrincipalSlider() {}
export function initMarqueeVisibility() {
  if (typeof IntersectionObserver === 'undefined') return;

  const containers = document.querySelectorAll('.marquee-container, .nb-principals-track, .nb-principals');
  if (containers.length > 0) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        const contents = entry.target.querySelectorAll('.marquee-content, .marquee-content-single');
        contents.forEach(el => {
          if (!entry.isIntersecting) {
            el.style.animationPlayState = 'paused';
          } else {
            el.style.removeProperty('animation-play-state');
          }
        });
      });
    }, { rootMargin: '80px 0px' });

    containers.forEach(el => observer.observe(el));
  } else {
    const marquees = document.querySelectorAll('.marquee-content, .marquee-content-single');
    if (!marquees.length) return;

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) {
          entry.target.style.animationPlayState = 'paused';
        } else {
          entry.target.style.removeProperty('animation-play-state');
        }
      });
    }, { rootMargin: '80px 0px' });

    marquees.forEach(el => observer.observe(el));
  }
}

export function initHeroSinkParallax() {
  if (prefersReducedMotion()) return;

  const hero = document.querySelector('.nb-hero--immersive');
  if (!hero) return;

  const backdrop = hero.querySelector('.nb-hero-backdrop');
  const content = hero.querySelector('.nb-hero-immersive-content');
  if (!backdrop) return;

  backdrop.style.willChange = 'transform, opacity';
  if (content) {
    content.style.willChange = 'transform, opacity';
  }

  let ticking = false;

  function updateSink() {
    ticking = false;
    const rect = hero.getBoundingClientRect();
    const height = rect.height || window.innerHeight;

    // Hanya aktif selama hero masih terlihat di viewport
    if (rect.bottom <= 0) return;

    const scrolled = Math.max(0, -rect.top);
    const progress = Math.min(1, scrolled / height);

    // Backdrop tertahan ke bawah (0.45x) sehingga tampak tenggelam ke balik lengkungan bawah hero
    const backdropOffset = scrolled * 0.45;
    backdrop.style.transform = `translate3d(0, ${backdropOffset.toFixed(1)}px, 0)`;
    backdrop.style.opacity = (1 - progress * 0.35).toFixed(3);

    // Teks hero ikut turun halus dan memudar perlahan
    if (content) {
      const contentOffset = scrolled * 0.22;
      content.style.transform = `translate3d(0, ${contentOffset.toFixed(1)}px, 0)`;
      content.style.opacity = (1 - progress * 0.85).toFixed(3);
    }
  }

  function onScroll() {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(updateSink);
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll, { passive: true });
  updateSink();
}