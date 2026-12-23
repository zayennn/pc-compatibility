/* ============================================================
   DASHBOARD — all pages. Local UI state only.
   No network requests. No persistence. No backend.
   ============================================================ */

export function initDashboard() {
  initSidebar();
  initDropdowns();       // reuse if foundation main.js doesn't already cover it on this page
  initEditPcModal();
  initSavedGames();
  initHistory();
  initProfileForm();
  initSettingsTabs();
  initSettingsTheme();
  initSettingsToggles();
  initSettingsForm();
}

/* ============================================================
   SIDEBAR (mobile drawer)
   ============================================================ */
function initSidebar() {
  const sidebar = document.querySelector('[data-dash-sidebar]');
  const openBtn = document.querySelector('[data-dash-sidebar-open]');
  const closeBtn = document.querySelector('[data-dash-sidebar-close]');
  const backdrop = document.querySelector('[data-dash-backdrop]');

  const open = () => {
    sidebar?.classList.add('is-open');
    backdrop?.classList.add('is-visible');
    document.body.style.overflow = 'hidden';
  };
  const close = () => {
    sidebar?.classList.remove('is-open');
    backdrop?.classList.remove('is-visible');
    document.body.style.overflow = '';
  };

  openBtn?.addEventListener('click', open);
  closeBtn?.addEventListener('click', close);
  backdrop?.addEventListener('click', close);

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') close();
  });
}

/* ============================================================
   DROPDOWN (account menu) — no-op if foundation covers it
   ============================================================ */
function initDropdowns() {
  // Foundation's interactions.js already wires .dropdown globally.
  // This stub exists only so dashboard pages don't double-bind.
}

/* ============================================================
   EDIT PC MODAL — in-memory only
   ============================================================ */
function initEditPcModal() {
  const modal = document.querySelector('#edit-pc-modal');
  if (!modal) return;

  const openBtns = document.querySelectorAll('[data-open-edit-pc]');
  const closeBtns = modal.querySelectorAll('[data-modal-close]');
  const form = modal.querySelector('form');

  if (form?.dataset.hardwareCatalog === 'true') return;

  openBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
    });
  });

  const close = () => {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
  };
  closeBtns.forEach((b) => b.addEventListener('click', close));

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) close();
  });

  if (!form) return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const labels = {
      cpu: {
        'ryzen-5-5600x': 'AMD Ryzen 5 5600X', 'intel-i5-12400f': 'Intel Core i5-12400F',
        'intel-i7-12700k': 'Intel Core i7-12700K', 'ryzen-9-6900hx': 'AMD Ryzen 9 6900HX',
      },
      gpu: {
        'gtx-1660-super': 'NVIDIA GeForce GTX 1660 Super', 'rtx-3060': 'NVIDIA GeForce RTX 3060',
        'rtx-4060': 'NVIDIA GeForce RTX 4060', 'rtx-4070': 'NVIDIA GeForce RTX 4070',
      },
      ram: { '8': '8 GB', '16': '16 GB', '32': '32 GB', '64': '64 GB' },
      storage: { '256': '256 GB SSD', '500': '500 GB SSD', '1000': '1 TB SSD', '2000': '2 TB SSD' },
      os: { 'windows-10': 'Windows 10 (64-bit)', 'windows-11': 'Windows 11 (64-bit)', 'linux': 'Linux (Proton)' },
    };

    ['cpu', 'gpu', 'ram', 'storage', 'os'].forEach((key) => {
      const select = form.querySelector(`[name="${key}"]`);
      const display = document.querySelector(`[data-my-pc-${key}]`);
      if (select && display) display.textContent = labels[key]?.[select.value] || select.value;
    });

    close();
    window.showToast?.('PC configuration updated (prototype — not saved).', 'success');
  });
}

/* ============================================================
   SAVED GAMES — search, filter, remove
   ============================================================ */
function initSavedGames() {
  const root = document.querySelector('[data-saved-root]');
  if (!root) return;

  const cards = [...root.querySelectorAll('[data-saved-game]')];
  const search = root.querySelector('[data-saved-search]');
  const filterBtns = [...root.querySelectorAll('[data-genre-filter]')];
  const empty = root.querySelector('[data-saved-empty]');
  let activeGenre = 'all';

  const apply = () => {
    const q = (search?.value || '').trim().toLowerCase();
    let visible = 0;
    cards.forEach((card) => {
      const title = (card.dataset.title || '').toLowerCase();
      const genre = card.dataset.genre || '';
      const matchesText = !q || title.includes(q);
      const matchesGenre = activeGenre === 'all' || genre === activeGenre;
      const show = matchesText && matchesGenre;
      card.style.display = show ? '' : 'none';
      if (show) visible++;
    });
    if (empty) empty.style.display = visible === 0 ? '' : 'none';
  };

  search?.addEventListener('input', apply);

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      activeGenre = btn.dataset.genreFilter;
      filterBtns.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
      apply();
    });
  });

  // Remove confirmation flow
  cards.forEach((card) => {
    const removeBtn = card.querySelector('[data-remove-saved]');
    const confirmBar = card.querySelector('[data-saved-confirm]');
    const confirmBtn = card.querySelector('[data-confirm-remove]');
    const cancelBtn = card.querySelector('[data-cancel-remove]');

    removeBtn?.addEventListener('click', () => {
      confirmBar?.classList.add('is-open');
    });
    cancelBtn?.addEventListener('click', () => {
      confirmBar?.classList.remove('is-open');
    });
    confirmBtn?.addEventListener('click', () => {
      card.remove();
      window.showToast?.('Game removed from saved list (prototype).', 'success');
      apply();
    });
  });

  apply();
}

/* ============================================================
   HISTORY — filter + sort (client-side over rendered rows)
   ============================================================ */
function initHistory() {
  const root = document.querySelector('[data-history-root]');
  if (!root) return;

  const table = root.querySelector('[data-history-table]');
  if (!table) return;

  const tbody = table.querySelector('tbody');
  const filter = root.querySelector('[data-history-filter]');
  const sortSelect = root.querySelector('[data-history-sort]');
  const empty = root.querySelector('[data-history-empty]');
  const allRows = [...tbody.querySelectorAll('tr')];

  const apply = () => {
    let visible = 0;
    const status = filter?.value || 'all';

    allRows.forEach((row) => {
      const rowStatus = row.dataset.status || '';
      const match = status === 'all' || rowStatus === status;
      row.style.display = match ? '' : 'none';
      if (match) visible++;
    });

    const mode = sortSelect?.value || 'recent';
    const sorted = [...allRows].sort((a, b) => {
      switch (mode) {
        case 'oldest': return Number(a.dataset.ts) - Number(b.dataset.ts);
        case 'name': return (a.dataset.title || '').localeCompare(b.dataset.title || '');
        case 'status': {
          const order = { 'can-run': 0, 'playable': 1, 'not-recommended': 2 };
          return (order[a.dataset.status] ?? 9) - (order[b.dataset.status] ?? 9);
        }
        case 'recent':
        default: return Number(b.dataset.ts) - Number(a.dataset.ts);
      }
    });
    sorted.forEach((row) => tbody.appendChild(row));

    if (empty) empty.classList.toggle('is-visible', visible === 0);
  };

  filter?.addEventListener('change', apply);
  sortSelect?.addEventListener('change', apply);

  // Column header sort
  table.querySelectorAll('[data-sort-col]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const col = btn.dataset.sortCol;
      if (sortSelect) {
        sortSelect.value = col === 'title' ? 'name'
          : col === 'status' ? 'status'
          : col === 'date' ? 'recent'
          : 'recent';
      }
      apply();
    });
  });

  apply();
}

/* ============================================================
   PROFILE — avatar preview live update + validation
   ============================================================ */
function initProfileForm() {
  const form = document.querySelector('[data-profile-form]');
  if (!form) return;

  const displayInput = form.querySelector('[name="display_name"]');
  const preview = document.querySelector('[data-avatar-preview]');
  const previewName = document.querySelector('[data-profile-name]');

  const initials = (str) =>
    (str || '').trim().split(/\s+/).map((w) => w[0] || '').join('').slice(0, 2).toUpperCase() || 'PW';

  displayInput?.addEventListener('input', () => {
    if (preview) preview.textContent = initials(displayInput.value);
    if (previewName) previewName.textContent = displayInput.value || 'Player One';
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    let ok = true;
    form.querySelectorAll('.field').forEach((field) => {
      const input = field.querySelector('input, textarea');
      if (!input) return;
      field.classList.remove('has-error');
      const v = input.value.trim();
      if (input.required && !v) { field.classList.add('has-error'); ok = false; return; }
      if (input.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
        field.classList.add('has-error'); ok = false;
      }
    });

    if (ok) window.showToast?.('Profile updated (prototype — not saved).', 'success');
    else window.showToast?.('Please fix the highlighted fields.', 'warning');
  });
}

/* ============================================================
   SETTINGS — tabs
   ============================================================ */
function initSettingsTabs() {
  const root = document.querySelector('[data-settings-tabs]');
  if (!root) return;

  const tabs = [...root.querySelectorAll('[role="tab"]')];
  const panels = [...document.querySelectorAll('[data-settings-panel]')];

  const activate = (key) => {
    tabs.forEach((t) => t.setAttribute('aria-selected', String(t.dataset.tab === key)));
    panels.forEach((p) => p.classList.toggle('is-active', p.dataset.settingsPanel === key));
  };

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => activate(tab.dataset.tab));
    tab.addEventListener('keydown', (e) => {
      const i = tabs.indexOf(tab);
      if (e.key === 'ArrowRight') {
        e.preventDefault();
        const next = tabs[(i + 1) % tabs.length];
        next.focus(); activate(next.dataset.tab);
      } else if (e.key === 'ArrowLeft') {
        e.preventDefault();
        const prev = tabs[(i - 1 + tabs.length) % tabs.length];
        prev.focus(); activate(prev.dataset.tab);
      }
    });
  });

  activate(tabs[0]?.dataset.tab || 'theme');
}

/* ============================================================
   SETTINGS — theme picker (visual only)
   ============================================================ */
function initSettingsTheme() {
  const root = document.querySelector('[data-theme-cards]');
  if (!root) return;
  const cards = [...root.querySelectorAll('[data-theme]')];

  cards.forEach((card) => {
    card.addEventListener('click', () => {
      cards.forEach((c) => c.setAttribute('aria-pressed', String(c === card)));
      const theme = card.dataset.theme;
      document.documentElement.dataset.theme = theme === 'auto' ? '' : theme;
      window.showToast?.(`Theme set to ${card.textContent.trim()} (prototype — not persisted).`, 'success');
    });
  });
}

/* ============================================================
   SETTINGS — toggles fire a toast
   ============================================================ */
function initSettingsToggles() {
  document.querySelectorAll('[data-settings-toggle]').forEach((input) => {
    input.addEventListener('change', () => {
      const label = input.dataset.settingsToggle;
      const state = input.checked ? 'enabled' : 'disabled';
      window.showToast?.(`${label} ${state} (prototype).`, 'success');
    });
  });
}

/* ============================================================
   SETTINGS — form submission (visual only)
   ============================================================ */
function initSettingsForm() {
  const form = document.querySelector('[data-settings-form]');
  if (!form) return;
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    window.showToast?.('Preferences updated (prototype — not saved).', 'success');
  });
}

/* ============================================================
   PROFILE PAGE — extended interactions
   ============================================================ */
function initProfilePage() {
  const root = document.querySelector('[data-profile-page]');
  if (!root) return;

  /* ---------- Avatar picker ---------- */
  const avatarPreview = root.querySelector('[data-avatar-preview]');
  const pickerToggle = root.querySelector('[data-toggle-avatar-picker]');
  const picker = root.querySelector('[data-avatar-picker]');
  const swatches = [...root.querySelectorAll('[data-avatar-swatch]')];

  pickerToggle?.addEventListener('click', () => {
    const open = picker.classList.toggle('is-open');
    pickerToggle.setAttribute('aria-expanded', String(open));
  });

  swatches.forEach((swatch) => {
    swatch.addEventListener('click', () => {
      swatches.forEach((s) => s.setAttribute('aria-pressed', String(s === swatch)));
      const gradient = swatch.dataset.avatarSwatch;
      if (avatarPreview) avatarPreview.style.background = gradient;
      window.showToast?.('Avatar updated (prototype — not saved).', 'success');
    });
  });

  /* ---------- Live name → avatar initials ---------- */
  const displayInput = root.querySelector('[name="display_name"]');
  const previewName = root.querySelector('[data-profile-name]');
  const initials = (str) => (str || '')
    .trim()
    .split(/\s+/)
    .map((w) => w[0] || '')
    .join('')
    .slice(0, 2)
    .toUpperCase() || 'PW';

  displayInput?.addEventListener('input', () => {
    if (avatarPreview) avatarPreview.textContent = initials(displayInput.value);
    if (previewName) previewName.textContent = displayInput.value || 'Player One';
  });

  /* ---------- Bio character counter ---------- */
  const bio = root.querySelector('[name="bio"]');
  const bioCounter = root.querySelector('[data-bio-counter]');
  const BIO_MAX = 280;

  const updateBioCounter = () => {
    if (!bio || !bioCounter) return;
    const len = bio.value.length;
    bioCounter.textContent = `${len} / ${BIO_MAX}`;
    bioCounter.classList.toggle('is-near-limit', len > BIO_MAX * 0.85 && len < BIO_MAX);
    bioCounter.classList.toggle('is-at-limit', len >= BIO_MAX);
  };

  bio?.addEventListener('input', () => {
    if (bio.value.length > BIO_MAX) bio.value = bio.value.slice(0, BIO_MAX);
    updateBioCounter();
  });
  updateBioCounter();

  /* ---------- Profile tabs ---------- */
  const tabs = [...root.querySelectorAll('[data-profile-tab]')];
  const panels = [...root.querySelectorAll('[data-profile-panel]')];

  const activateTab = (key) => {
    tabs.forEach((t) => t.setAttribute('aria-selected', String(t.dataset.profileTab === key)));
    panels.forEach((p) => p.classList.toggle('is-active', p.dataset.profilePanel === key));
  };

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => activateTab(tab.dataset.profileTab));
    tab.addEventListener('keydown', (e) => {
      const i = tabs.indexOf(tab);
      if (e.key === 'ArrowRight') {
        e.preventDefault();
        const next = tabs[(i + 1) % tabs.length];
        next.focus();
        activateTab(next.dataset.profileTab);
      } else if (e.key === 'ArrowLeft') {
        e.preventDefault();
        const prev = tabs[(i - 1 + tabs.length) % tabs.length];
        prev.focus();
        activateTab(prev.dataset.profileTab);
      }
    });
  });

  activateTab(tabs[0]?.dataset.profileTab || 'profile');

  /* ---------- Form validation (all forms on this page) ---------- */
  root.querySelectorAll('[data-profile-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      let ok = true;

      form.querySelectorAll('.field').forEach((field) => {
        const input = field.querySelector('input, textarea');
        if (!input) return;
        field.classList.remove('has-error');

        const v = (input.value || '').trim();
        if (input.required && !v) { field.classList.add('has-error'); ok = false; return; }
        if (input.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
          field.classList.add('has-error'); ok = false;
        }
        if (input.name === 'bio' && v.length > 280) {
          field.classList.add('has-error'); ok = false;
        }
        if (input.dataset.match) {
          const other = form.querySelector(`[name="${input.dataset.match}"]`);
          if (other && other.value !== input.value) {
            field.classList.add('has-error'); ok = false;
          }
        }
      });

      if (ok) {
        const msg = form.dataset.successMessage || 'Changes saved (prototype — not persisted).';
        window.showToast?.(msg, 'success');
      } else {
        window.showToast?.('Please fix the highlighted fields.', 'warning');
      }
    });
  });

  /* ---------- Danger zone: delete confirmation modal ---------- */
  const dangerBtn = root.querySelector('[data-open-delete-account]');
  const dangerModal = document.querySelector('#delete-account-modal');
  if (dangerBtn && dangerModal) {
    const closeEls = dangerModal.querySelectorAll('[data-modal-close]');
    const confirmBtn = dangerModal.querySelector('[data-confirm-delete]');

    dangerBtn.addEventListener('click', () => {
      dangerModal.classList.add('is-open');
      dangerModal.setAttribute('aria-hidden', 'false');
    });

    closeEls.forEach((el) => el.addEventListener('click', () => {
      dangerModal.classList.remove('is-open');
      dangerModal.setAttribute('aria-hidden', 'true');
    }));

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && dangerModal.classList.contains('is-open')) {
        dangerModal.classList.remove('is-open');
        dangerModal.setAttribute('aria-hidden', 'true');
      }
    });

    confirmBtn?.addEventListener('click', () => {
      dangerModal.classList.remove('is-open');
      dangerModal.setAttribute('aria-hidden', 'true');
      window.showToast?.('Account deletion is a prototype — nothing was deleted.', 'warning');
    });
  }

  /* ---------- Session revoke buttons ---------- */
  root.querySelectorAll('[data-revoke-session]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const row = btn.closest('.session-item');
      if (row) row.style.opacity = '0.4';
      btn.disabled = true;
      btn.textContent = 'Revoked';
      window.showToast?.('Session revoked (prototype).', 'success');
    });
  });
}