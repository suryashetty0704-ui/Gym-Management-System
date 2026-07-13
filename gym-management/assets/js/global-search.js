/**
 * ============================================================
 *  GlobalSearch.js
 *  Live AJAX search dropdown for FitCore Gym Admin Panel
 *
 *  Features:
 *   • Debounced fetch (300ms)
 *   • Grouped results with icons & badges
 *   • Text highlight of matched term
 *   • Keyboard navigation (↑ ↓ Enter Escape)
 *   • Recent searches (localStorage, last 6)
 *   • Loading + No-results states
 *   • Click outside to close
 * ============================================================
 */

(function () {
  'use strict';

  /* ── Config ─────────────────────────────────────────────── */
const API_URL = window.BASE_URL + 'admin/actions/global-search.php'; // adjust path if needed
  const DEBOUNCE_MS   = 300;
  const MIN_CHARS     = 2;
  const MAX_RECENTS   = 6;
  const STORAGE_KEY   = 'gs_recent_searches';

  /* ── Badge colour → Tailwind class map ──────────────────── */
  const BADGE_MAP = {
    green:  'bg-green-100  text-green-700',
    red:    'bg-red-100    text-red-700',
    blue:   'bg-blue-100   text-blue-700',
    orange: 'bg-orange-100 text-orange-700',
    purple: 'bg-purple-100 text-purple-700',
    indigo: 'bg-indigo-100 text-indigo-700',
    yellow: 'bg-yellow-100 text-yellow-700',
    teal:   'bg-teal-100   text-teal-700',
    pink:   'bg-pink-100   text-pink-700',
    lime:   'bg-lime-100   text-lime-700',
    cyan:   'bg-cyan-100   text-cyan-700',
    gray:   'bg-gray-100   text-gray-600',
  };

  /* ── Human-readable group labels ────────────────────────── */
  const GROUP_LABELS = {
    members:          { label: 'Members',          icon: 'fa-user' },
    staff:            { label: 'Staff & Trainers',  icon: 'fa-dumbbell' },
    payments:         { label: 'Payments',          icon: 'fa-receipt' },
    membership_plans: { label: 'Membership Plans',  icon: 'fa-id-card' },
    products:         { label: 'Products',          icon: 'fa-box' },
    suppliers:        { label: 'Suppliers',         icon: 'fa-truck' },
    sales:            { label: 'Sales',             icon: 'fa-shopping-cart' },
    inquiries:        { label: 'Inquiries',         icon: 'fa-user-plus' },
    workout_plans:    { label: 'Workout Plans',     icon: 'fa-running' },
    diet_plans:       { label: 'Diet Plans',        icon: 'fa-leaf' },
    attendance:       { label: 'Attendance',        icon: 'fa-calendar-check' },
  };

  /* ── State ───────────────────────────────────────────────── */
  let debounceTimer   = null;
  let activeIndex     = -1;   // keyboard-navigable item index
  let allItems        = [];   // flat list of all rendered items (for kb nav)
  let currentQuery    = '';
  let abortController = null;

  /* ── DOM references (populated in init) ─────────────────── */
  let inputEl    = null;
  let dropdownEl = null;

  /* ======================================================== */
  /*  INIT — call once the DOM is ready                        */
  /* ======================================================== */
  function init() {
    inputEl    = document.getElementById('globalSearchInput');
    dropdownEl = document.getElementById('globalSearchDropdown');

    if (!inputEl || !dropdownEl) {
      console.warn('[GlobalSearch] Required elements not found.');
      return;
    }

    inputEl.addEventListener('input',   onInput);
    inputEl.addEventListener('keydown', onKeyDown);
    inputEl.addEventListener('focus',   onFocus);
    document.addEventListener('click',  onDocClick);
  }

  /* ======================================================== */
  /*  EVENT HANDLERS                                           */
  /* ======================================================== */
  function onInput() {
    const q = inputEl.value.trim();
    currentQuery = q;
    clearTimeout(debounceTimer);

    if (q.length < MIN_CHARS) {
      if (q.length === 0) {
        showRecents();
      } else {
        closeDropdown();
      }
      return;
    }

    showLoading();
    debounceTimer = setTimeout(() => fetchResults(q), DEBOUNCE_MS);
  }

  function onFocus() {
    if (inputEl.value.trim().length === 0) {
      showRecents();
    }
  }

  function onKeyDown(e) {
    const items = dropdownEl.querySelectorAll('[data-item]');
    if (!items.length) return;

    switch (e.key) {
      case 'ArrowDown':
        e.preventDefault();
        activeIndex = Math.min(activeIndex + 1, items.length - 1);
        updateActive(items);
        break;
      case 'ArrowUp':
        e.preventDefault();
        activeIndex = Math.max(activeIndex - 1, 0);
        updateActive(items);
        break;
      case 'Enter':
        e.preventDefault();
        if (activeIndex >= 0 && items[activeIndex]) {
          const url = items[activeIndex].dataset.url;
          if (url) {
            saveRecent(inputEl.value.trim());
            window.location.href = url;
          }
        }
        break;
      case 'Escape':
        closeDropdown();
        inputEl.blur();
        break;
    }
  }

  function onDocClick(e) {
    if (!dropdownEl.contains(e.target) && e.target !== inputEl) {
      closeDropdown();
    }
  }

  /* ======================================================== */
  /*  FETCH                                                    */
  /* ======================================================== */
  async function fetchResults(q) {
    // Cancel any in-flight request
    if (abortController) abortController.abort();
    abortController = new AbortController();

    try {
      const res  = await fetch(`${API_URL}?q=${encodeURIComponent(q)}`, {
        signal: abortController.signal,
      });
      const data = await res.json();

      // Ignore stale responses
      if (q !== currentQuery) return;

      saveRecent(q);
      renderResults(data);
    } catch (err) {
      if (err.name === 'AbortError') return;
      renderError();
    }
  }

  /* ======================================================== */
  /*  RENDER                                                   */
  /* ======================================================== */
  function renderResults(data) {
    activeIndex = -1;
    const groups = data.results || {};
    const keys   = Object.keys(groups);

    if (keys.length === 0) {
      renderEmpty(data.query);
      return;
    }

    let html = `
      <div class="px-3 pt-2.5 pb-1 flex items-center justify-between">
        <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide">
          ${data.total} result${data.total !== 1 ? 's' : ''} for
          <span class="text-purple-600">"${esc(data.query)}"</span>
        </span>
      </div>`;

    keys.forEach(groupKey => {
      const items = groups[groupKey];
      const meta  = GROUP_LABELS[groupKey] || { label: groupKey, icon: 'fa-circle' };

      html += `
        <div class="gs-group">
          <div class="px-3 py-1.5 flex items-center gap-1.5">
            <i class="fas ${meta.icon} text-[10px] text-gray-400"></i>
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">${esc(meta.label)}</span>
          </div>`;

      items.forEach(item => {
        const badgeCls = BADGE_MAP[item.badge_color] ?? BADGE_MAP.gray;
        html += `
          <a data-item="1"
             data-url="${esc(item.redirect_url)}"
             href="${esc(item.redirect_url)}"
             class="gs-item flex items-start gap-3 px-3 py-2 hover:bg-purple-50
                    cursor-pointer transition-colors duration-100 group/item"
             onclick="window.__gsClick && window.__gsClick('${esc(item.redirect_url)}')">

            <!-- Icon bubble -->
            <div class="mt-0.5 w-7 h-7 rounded-lg bg-gray-100 flex-shrink-0
                        flex items-center justify-center
                        group-hover/item:bg-purple-100 transition-colors">
              <i class="fas ${item.icon} text-[11px] text-gray-500 group-hover/item:text-purple-600"></i>
            </div>

            <!-- Text -->
            <div class="flex-1 min-w-0">
              <p class="text-[13px] font-medium text-gray-800 truncate leading-tight">
                ${item.highlight || esc(item.title)}
              </p>
              <p class="text-[11px] text-gray-400 truncate mt-0.5 leading-snug">
                ${esc(item.subtitle)}
              </p>
            </div>

            <!-- Badge -->
            <span class="mt-0.5 flex-shrink-0 text-[10px] font-semibold px-1.5 py-0.5
                         rounded-full ${badgeCls}">
              ${esc(item.badge)}
            </span>

          </a>`;
      });

      html += `</div>`;
    });

    // Footer hint
    html += `
      <div class="border-t border-gray-100 px-3 py-2 flex items-center justify-between">
        <span class="text-[10px] text-gray-400">
          <kbd class="px-1 py-0.5 bg-gray-100 rounded text-[9px]">↑↓</kbd> navigate &nbsp;
          <kbd class="px-1 py-0.5 bg-gray-100 rounded text-[9px]">↵</kbd> open &nbsp;
          <kbd class="px-1 py-0.5 bg-gray-100 rounded text-[9px]">Esc</kbd> close
        </span>
      </div>`;

    setDropdownContent(html);
    openDropdown();
  }

  function renderEmpty(q) {
    setDropdownContent(`
      <div class="flex flex-col items-center justify-center py-8 px-4 text-center">
        <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mb-3">
          <i class="fas fa-search text-gray-300 text-lg"></i>
        </div>
        <p class="text-sm font-medium text-gray-500">No results for <strong>"${esc(q)}"</strong></p>
        <p class="text-xs text-gray-400 mt-1">Try a different name, phone, or ID</p>
      </div>`);
    openDropdown();
  }

  function renderError() {
    setDropdownContent(`
      <div class="flex items-center gap-2 px-4 py-3 text-red-500">
        <i class="fas fa-exclamation-circle"></i>
        <span class="text-sm">Search failed. Please try again.</span>
      </div>`);
    openDropdown();
  }

  function showLoading() {
    setDropdownContent(`
      <div class="flex items-center gap-3 px-4 py-4">
        <div class="gs-spinner"></div>
        <span class="text-sm text-gray-400">Searching…</span>
      </div>`);
    openDropdown();
  }

  function showRecents() {
    const recents = getRecents();
    if (!recents.length) {
      closeDropdown();
      return;
    }

    let html = `
      <div class="px-3 pt-2.5 pb-1">
        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
          Recent searches
        </span>
      </div>`;

    recents.forEach(q => {
      html += `
        <button type="button"
                data-item="1"
                data-url=""
                onclick="document.getElementById('globalSearchInput').value='${esc(q)}';
                         document.getElementById('globalSearchInput').dispatchEvent(new Event('input'));"
                class="gs-item w-full flex items-center gap-3 px-3 py-2
                       hover:bg-purple-50 transition-colors text-left">
          <i class="fas fa-clock-rotate-left text-gray-300 w-4 text-center"></i>
          <span class="text-sm text-gray-600">${esc(q)}</span>
        </button>`;
    });

    setDropdownContent(html);
    openDropdown();
  }

  /* ======================================================== */
  /*  KEYBOARD ACTIVE STATE                                    */
  /* ======================================================== */
  function updateActive(items) {
    items.forEach((el, i) => {
      if (i === activeIndex) {
        el.classList.add('bg-purple-50');
        el.scrollIntoView({ block: 'nearest' });
      } else {
        el.classList.remove('bg-purple-50');
      }
    });
  }

  /* ======================================================== */
  /*  DROPDOWN OPEN / CLOSE                                    */
  /* ======================================================== */
  function openDropdown() {
    dropdownEl.classList.remove('hidden');
    dropdownEl.classList.add('gs-open');
  }

  function closeDropdown() {
    dropdownEl.classList.add('hidden');
    dropdownEl.classList.remove('gs-open');
    activeIndex = -1;
  }

  function setDropdownContent(html) {
    dropdownEl.innerHTML = html;
  }

  /* ======================================================== */
  /*  RECENT SEARCHES (localStorage)                          */
  /* ======================================================== */
  function getRecents() {
    try {
      return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
    } catch { return []; }
  }

  function saveRecent(q) {
    if (!q || q.length < MIN_CHARS) return;
    try {
      let recents = getRecents().filter(r => r.toLowerCase() !== q.toLowerCase());
      recents.unshift(q);
      recents = recents.slice(0, MAX_RECENTS);
      localStorage.setItem(STORAGE_KEY, JSON.stringify(recents));
    } catch {}
  }

  /* ── Tiny HTML escape util ──────────────────────────────── */
  function esc(str) {
    if (str == null) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  /* ── Auto-init on DOMContentLoaded ─────────────────────── */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  /* ── Public API (optional) ──────────────────────────────── */
  window.GlobalSearch = { init };

})();