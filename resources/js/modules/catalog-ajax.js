/**
 * Catalog AJAX pagination, live search for 4-level drill-down catalog, and Grid/Table view switcher
 */
import { ajaxHeaders } from './utils.js';

export function initCatalogAjax() {
  const catalogSection = document.getElementById('catalog-section');
  if (!catalogSection) return;

  let currentFetchController = null;
  let searchDebounceTimer = null;

  function setProductLoading(on) {
    const wrap = document.getElementById('product-ajax-wrap');
    if (!wrap) return;
    wrap.classList.toggle('is-loading', !!on);
    wrap.setAttribute('aria-busy', on ? 'true' : 'false');
    const overlay = wrap.querySelector('.ajax-loading-overlay');
    if (overlay) overlay.setAttribute('aria-hidden', on ? 'false' : 'true');
  }

  function applyCatalogViewMode(mode) {
    const gridPanel = document.querySelector('.catalog-grid-panel');
    const tablePanel = document.querySelector('.catalog-table-panel');
    const btnGrid = document.getElementById('btn-view-grid');
    const btnTable = document.getElementById('btn-view-table');

    if (mode === 'table') {
      if (gridPanel) gridPanel.classList.add('d-none');
      if (tablePanel) tablePanel.classList.remove('d-none');
      if (btnGrid) btnGrid.classList.remove('active');
      if (btnTable) btnTable.classList.add('active');
    } else {
      if (gridPanel) gridPanel.classList.remove('d-none');
      if (tablePanel) tablePanel.classList.add('d-none');
      if (btnGrid) btnGrid.classList.add('active');
      if (btnTable) btnTable.classList.remove('active');
    }

    try {
      localStorage.setItem('prolabios_catalog_view', mode);
    } catch (e) {
      // LocalStorage unavailable
    }

    if (window.lucide && window.lucide.createIcons) {
      window.lucide.createIcons();
    }
  }

  function loadCatalogUrlAjax(url, updateHistory = true, isLiveSearch = false) {
    if (currentFetchController) {
      currentFetchController.abort();
    }
    currentFetchController = new AbortController();

    setProductLoading(true);

    fetch(url, {
      signal: currentFetchController.signal,
      headers: ajaxHeaders(null, 'text/html')
    })
      .then(response => {
        if (!response.ok) {
          throw new Error('HTTP ' + response.status);
        }
        return response.text();
      })
      .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');

        const currentContainer = document.querySelector('#catalog-section > .container');
        const newContainer = doc.querySelector('#catalog-section > .container');

        if (currentContainer && newContainer) {
          // Preserve active search input focus & cursor position during live search
          const activeInput = document.activeElement;
          const isSearchFocused = activeInput && activeInput.matches('#catalog-section input[name="search"]');
          const savedValue = isSearchFocused ? activeInput.value : null;
          const selStart = isSearchFocused ? activeInput.selectionStart : null;
          const selEnd = isSearchFocused ? activeInput.selectionEnd : null;

          currentContainer.innerHTML = newContainer.innerHTML;
          applyCatalogViewMode(localStorage.getItem('prolabios_catalog_view') || 'grid');

          if (isSearchFocused) {
            const restoredInput = currentContainer.querySelector('input[name="search"]');
            if (restoredInput) {
              restoredInput.value = savedValue;
              restoredInput.focus({ preventScroll: true });
              if (typeof restoredInput.setSelectionRange === 'function' && selStart !== null) {
                restoredInput.setSelectionRange(selStart, selEnd);
              }
            }
          }
        }

        setProductLoading(false);

        if (window.lucide && window.lucide.createIcons) {
          window.lucide.createIcons();
        }

        if (updateHistory) {
          const cleanHistoryUrl = url.split('#')[0];
          if (isLiveSearch) {
            window.history.replaceState({ url: cleanHistoryUrl }, '', cleanHistoryUrl);
          } else {
            window.history.pushState({ url: cleanHistoryUrl }, '', cleanHistoryUrl);
          }
        }

        if (!isLiveSearch) {
          if (typeof window.initScrollAnimations === 'function') window.initScrollAnimations();
          const catalogSec = document.getElementById('catalog-section');
          if (catalogSec) catalogSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      })
      .catch(error => {
        if (error.name === 'AbortError') return;
        setProductLoading(false);
        console.error('Catalog AJAX Load Failed, falling back to full reload:', error);
        window.location.href = url;
      });
  }

  // 1. AJAX Pagination only (do NOT intercept drill-down Principal / Category / Subcategory cards)
  document.addEventListener('click', function (e) {
    const pagLink = e.target.closest('#catalog-section .pagination a');
    if (pagLink && pagLink.getAttribute('href') && !pagLink.getAttribute('href').startsWith('#')) {
      e.preventDefault();
      loadCatalogUrlAjax(pagLink.href, true, false);
    }
  });

  // 2. Live Search on the global catalog search bar inside #catalog-section
  document.addEventListener('input', function (e) {
    const searchInput = e.target.closest('#catalog-section input[name="search"]');
    if (!searchInput) return;

    clearTimeout(searchDebounceTimer);
    const query = searchInput.value.trim();

    searchDebounceTimer = setTimeout(() => {
      const targetUrl = new URL('/produk', window.location.origin);
      if (query !== '') {
        targetUrl.searchParams.set('search', query);
      }
      loadCatalogUrlAjax(targetUrl.toString(), true, true);
    }, 300);
  });

  // 3. Browser Back / Forward navigation sync
  window.addEventListener('popstate', function () {
    if (window.location.pathname.startsWith('/produk')) {
      loadCatalogUrlAjax(window.location.href, false, false);
    }
  });

  // 4. Grid vs Table View Switcher
  document.addEventListener('click', function (e) {
    const toggleBtn = e.target.closest('.catalog-view-toggle');
    if (toggleBtn) {
      e.preventDefault();
      const targetView = toggleBtn.getAttribute('data-view') || 'grid';
      applyCatalogViewMode(targetView);
    }
  });

  const initialView = localStorage.getItem('prolabios_catalog_view') || 'grid';
  applyCatalogViewMode(initialView);
}