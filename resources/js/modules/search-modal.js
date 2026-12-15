/**
 * Global Command Palette Search Modal Controller (/ or Ctrl+K)
 */
export function initSearchModal() {
  initSearchOverlay();
}

export function initSearch() {
  // Backward-compatible noop export
}

export function initSearchOverlay() {
  const searchButtons = document.querySelectorAll('#nav-search-open, #mobile-search-open');
  const overlay = document.getElementById('search-overlay');
  const closeBtn = document.getElementById('search-close');
  const input = document.getElementById('search-overlay-input');

  if (!searchButtons.length || !overlay || !closeBtn || !input) return;

  function focusSearchInput() {
    if (!input) return;
    input.focus({ preventScroll: true });
    if (typeof input.select === 'function') {
      input.select();
    }
  }

  function openOverlay(e) {
    if (e) {
      e.preventDefault();
      if (e.currentTarget && typeof e.currentTarget.blur === 'function') {
        e.currentTarget.blur();
      }
    }
    overlay.classList.add('active');
    overlay.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';

    const currentSearch = new URLSearchParams(window.location.search).get('search')
      || new URLSearchParams(window.location.search).get('q')
      || new URLSearchParams(window.location.search).get('s')
      || '';
    if (currentSearch && !input.value) {
      input.value = currentSearch;
    }

    focusSearchInput();
    requestAnimationFrame(focusSearchInput);
    setTimeout(focusSearchInput, 50);
    setTimeout(focusSearchInput, 150);
  }

  function closeOverlay() {
    overlay.classList.remove('active');
    overlay.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  searchButtons.forEach(function (btn) {
    btn.addEventListener('click', openOverlay);
  });
  closeBtn.addEventListener('click', closeOverlay);

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && overlay.classList.contains('active')) {
      closeOverlay();
      return;
    }

    const activeEl = document.activeElement;
    const isTyping = activeEl && (['INPUT', 'TEXTAREA', 'SELECT'].includes(activeEl.tagName) || activeEl.isContentEditable);

    if (!isTyping && !overlay.classList.contains('active')) {
      if (e.key === '/' || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k')) {
        e.preventDefault();
        openOverlay();
      }
    }
  });

  const backdrop = document.getElementById('search-close-backdrop');
  if (backdrop) {
    backdrop.addEventListener('click', closeOverlay);
  }

  overlay.addEventListener('click', function (e) {
    if (e.target === overlay || e.target === backdrop) closeOverlay();
  });
}