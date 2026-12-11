/* ============================================================
   ADMIN — all admin pages. Local UI state. No network. No persist.
   ============================================================ */

export function initAdmin() {
  if (!document.body.matches('[data-page="admin"]')) return;
  initSidebar();
  initUsersTable();
  initGamesTable();
  initHardwareTable();
  initReportsPage();
  initSystemForm();
  initGenericModals();
}

/* ---------- Sidebar ---------- */
function initSidebar() {
  const sidebar = document.querySelector('[data-admin-sidebar]');
  const openBtn = document.querySelector('[data-admin-sidebar-open]');
  const closeBtn = document.querySelector('[data-admin-sidebar-close]');
  const backdrop = document.querySelector('[data-admin-backdrop]');
  if (!sidebar) return;

  const open = () => {
    sidebar.classList.add('is-open');
    backdrop?.classList.add('is-visible');
    document.body.style.overflow = 'hidden';
  };
  const close = () => {
    sidebar.classList.remove('is-open');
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

/* ---------- Users table (search + filter + row actions) ---------- */
function initUsersTable() {
  const root = document.querySelector('[data-users-root]');
  if (!root) return;

  const rows = [...root.querySelectorAll('[data-user-row]')];
  const search = root.querySelector('[data-users-search]');
  const roleFilter = root.querySelector('[data-users-role]');
  const statusFilter = root.querySelector('[data-users-status]');
  const empty = root.querySelector('[data-users-empty]');
  const countEl = root.querySelector('[data-users-count]');

  const apply = () => {
    const q = (search?.value || '').trim().toLowerCase();
    const role = roleFilter?.value || 'all';
    const status = statusFilter?.value || 'all';
    let visible = 0;

    rows.forEach((row) => {
      const hay = `${row.dataset.name} ${row.dataset.email} ${row.dataset.username}`.toLowerCase();
      const matchesQ = !q || hay.includes(q);
      const matchesRole = role === 'all' || row.dataset.role === role;
      const matchesStatus = status === 'all' || row.dataset.status === status;
      const show = matchesQ && matchesRole && matchesStatus;
      row.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    if (countEl) countEl.textContent = String(visible);
    if (empty) empty.style.display = visible === 0 ? '' : 'none';
  };

  search?.addEventListener('input', apply);
  roleFilter?.addEventListener('change', apply);
  statusFilter?.addEventListener('change', apply);

  root.querySelectorAll('[data-action="ban-user"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const row = btn.closest('[data-user-row]');
      const isBanned = row?.dataset.status === 'banned';
      if (row) row.dataset.status = isBanned ? 'active' : 'banned';
      const statusCell = row?.querySelector('[data-user-status-cell]');
      if (statusCell) {
        statusCell.innerHTML = isBanned
          ? '<span class="ad-pill ad-pill--success"><span class="ad-pill__dot"></span>Active</span>'
          : '<span class="ad-pill ad-pill--danger"><span class="ad-pill__dot"></span>Banned</span>';
      }
      window.showToast?.(`User ${isBanned ? 'unbanned' : 'banned'} (prototype).`, 'success');
      apply();
    });
  });

  root.querySelectorAll('[data-action="delete-user"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const row = btn.closest('[data-user-row]');
      if (row) row.remove();
      window.showToast?.('User deleted (prototype).', 'success');
      apply();
    });
  });

  apply();
}

/* ---------- Games table ---------- */
function initGamesTable() {
  const root = document.querySelector('[data-games-admin-root]');
  if (!root) return;

  const rows = [...root.querySelectorAll('[data-game-row]')];
  const search = root.querySelector('[data-games-search]');
  const statusFilter = root.querySelector('[data-games-status]');
  const countEl = root.querySelector('[data-games-count]');
  const empty = root.querySelector('[data-games-empty]');

  const apply = () => {
    const q = (search?.value || '').trim().toLowerCase();
    const status = statusFilter?.value || 'all';
    let visible = 0;

    rows.forEach((row) => {
      const hay = `${row.dataset.title} ${row.dataset.developer}`.toLowerCase();
      const matchesQ = !q || hay.includes(q);
      const matchesStatus = status === 'all' || row.dataset.status === status;
      const show = matchesQ && matchesStatus;
      row.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    if (countEl) countEl.textContent = String(visible);
    if (empty) empty.style.display = visible === 0 ? '' : 'none';
  };

  search?.addEventListener('input', apply);
  statusFilter?.addEventListener('change', apply);

  root.querySelectorAll('[data-action="toggle-publish"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const row = btn.closest('[data-game-row]');
      const current = row?.dataset.status;
      const next = current === 'published' ? 'draft' : 'published';
      if (row) row.dataset.status = next;
      const cell = row?.querySelector('[data-game-status-cell]');
      if (cell) {
        cell.innerHTML = next === 'published'
          ? '<span class="ad-pill ad-pill--success"><span class="ad-pill__dot"></span>Published</span>'
          : '<span class="ad-pill ad-pill--warning"><span class="ad-pill__dot"></span>Draft</span>';
      }
      window.showToast?.(`Game marked as ${next} (prototype).`, 'success');
      apply();
    });
  });

  apply();
}

/* ---------- Hardware table ---------- */
function initHardwareTable() {
  const root = document.querySelector('[data-hardware-root]');
  if (!root) return;

  const rows = [...root.querySelectorAll('[data-hw-row]')];
  const search = root.querySelector('[data-hw-search]');
  const typeFilter = root.querySelector('[data-hw-type]');
  const countEl = root.querySelector('[data-hw-count]');
  const empty = root.querySelector('[data-hw-empty]');

  const apply = () => {
    const q = (search?.value || '').trim().toLowerCase();
    const type = typeFilter?.value || 'all';
    let visible = 0;

    rows.forEach((row) => {
      const hay = `${row.dataset.name} ${row.dataset.brand}`.toLowerCase();
      const matchesQ = !q || hay.includes(q);
      const matchesType = type === 'all' || row.dataset.type === type;
      const show = matchesQ && matchesType;
      row.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    if (countEl) countEl.textContent = String(visible);
    if (empty) empty.style.display = visible === 0 ? '' : 'none';
  };

  search?.addEventListener('input', apply);
  typeFilter?.addEventListener('change', apply);
  apply();
}

/* ---------- Reports ---------- */
function initReportsPage() {
  const root = document.querySelector('[data-reports-root]');
  if (!root) return;

  root.querySelectorAll('[data-action="dismiss-report"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const row = btn.closest('[data-report-row]');
      if (row) row.style.opacity = '0.4';
      btn.disabled = true;
      btn.textContent = 'Dismissed';
      window.showToast?.('Report dismissed (prototype).', 'success');
    });
  });

  root.querySelectorAll('[data-action="resolve-report"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const row = btn.closest('[data-report-row]');
      const statusCell = row?.querySelector('[data-report-status-cell]');
      if (statusCell) {
        statusCell.innerHTML = '<span class="ad-pill ad-pill--success"><span class="ad-pill__dot"></span>Resolved</span>';
      }
      window.showToast?.('Report resolved (prototype).', 'success');
    });
  });
}

/* ---------- System form ---------- */
function initSystemForm() {
  const form = document.querySelector('[data-admin-system-form]');
  if (!form) return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    window.showToast?.('System settings saved (prototype — not persisted).', 'success');
  });
}

/* ---------- Generic modals ---------- */
function initGenericModals() {
  document.querySelectorAll('[data-admin-modal-open]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.adminModalOpen;
      const modal = document.getElementById(id);
      if (!modal) return;
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
    });
  });

  document.querySelectorAll('.modal').forEach((modal) => {
    modal.querySelectorAll('[data-admin-modal-close], .modal__close, .modal__backdrop').forEach((el) => {
      el.addEventListener('click', () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
      });
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
      }
    });
  });
}