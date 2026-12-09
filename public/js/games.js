/* ============================================================
   GAMES — client-side filtering, sorting, pagination, view toggle
   Operates on rendered cards via data-* attributes. No network.
   ============================================================ */

const PAGE_SIZE_GRID = 9;
const PAGE_SIZE_LIST = 6;

export function initGames() {
  const root = document.querySelector("[data-games-root]");
  if (!root) return;

  const grid = root.querySelector("[data-grid]");
  const cards = [...grid.querySelectorAll("[data-game]")];
  const form = root.querySelector("[data-filters]");
  const empty = root.querySelector("[data-empty]");
  const resultCount = root.querySelector("[data-result-count]");
  const sortSelect = root.querySelector("[data-sort]");
  const searchInput = root.querySelector("[data-games-search]");
  const pagination = root.querySelector("[data-pagination]");
  const activeFiltersBar = root.querySelector("[data-active-filters]");
  const resetBtn = root.querySelector("[data-reset-filters]");
  const filterCountBadge = root.querySelector("[data-filter-count]");
  const viewGridBtn = root.querySelector("[data-view-grid]");
  const viewListBtn = root.querySelector("[data-view-list]");
  const filterToggleBtn = root.querySelector("[data-filters-toggle]");
  const filtersPanel = root.querySelector(".filters");
  const backdrop = root.querySelector("[data-filters-backdrop]");
  const categoryLinks = [...root.querySelectorAll("[data-cat]")];

  let currentPage = 1;
  let currentView = "grid";

  /* ---------- Read filter state ---------- */
  const readFilters = () => {
    const state = { q: "", genres: [], years: [], devs: [], pubs: [], types: [], ram: [], gpu: [], storage: [] };
    if (searchInput) state.q = searchInput.value.trim().toLowerCase();
    if (!form) return state;

    form.querySelectorAll("input[type='checkbox']:checked").forEach((cb) => {
      const key = cb.dataset.filterKey;
      const value = cb.value;
      if (state[key]) state[key].push(value);
    });
    return state;
  };

  /* ---------- Match ---------- */
  const matches = (card, state) => {
    const data = card.dataset;
    if (state.q) {
      const hay = `${data.title} ${data.genres} ${data.dev} ${data.pub}`.toLowerCase();
      if (!hay.includes(state.q)) return false;
    }
    const checkIn = (values, raw) => {
      if (!values.length) return true;
      const items = (raw || "").split(",").map((v) => v.trim());
      return values.some((v) => items.includes(v));
    };
    if (!checkIn(state.genres, data.genres)) return false;
    if (!checkIn(state.years, data.year)) return false;
    if (!checkIn(state.devs, data.dev)) return false;
    if (!checkIn(state.pubs, data.pub)) return false;
    if (!checkIn(state.types, data.type)) return false;
    if (!checkIn(state.ram, data.ramBucket)) return false;
    if (!checkIn(state.gpu, data.gpuBucket)) return false;
    if (!checkIn(state.storage, data.storageBucket)) return false;
    return true;
  };

  /* ---------- Sort ---------- */
  const sortCards = (visible, mode) => {
    const sorted = [...visible].sort((a, b) => {
      switch (mode) {
        case "newest": return Number(b.dataset.year) - Number(a.dataset.year);
        case "oldest": return Number(a.dataset.year) - Number(b.dataset.year);
        case "az": return a.dataset.title.localeCompare(b.dataset.title);
        case "updated": return Number(b.dataset.updated) - Number(a.dataset.updated);
        case "popular":
        default: return Number(b.dataset.popularity) - Number(a.dataset.popularity);
      }
    });
    sorted.forEach((c) => grid.appendChild(c));
  };

  /* ---------- Pagination ---------- */
  const renderPagination = (total) => {
    if (!pagination) return;
    const size = currentView === "list" ? PAGE_SIZE_LIST : PAGE_SIZE_GRID;
    const pages = Math.max(1, Math.ceil(total / size));
    if (currentPage > pages) currentPage = pages;
    pagination.innerHTML = "";
    if (pages <= 1) { pagination.hidden = true; return; }
    pagination.hidden = false;

    const makeBtn = (label, page, opts = {}) => {
      const btn = document.createElement("button");
      btn.className = "pagination__link";
      btn.textContent = label;
      if (opts.current) btn.setAttribute("aria-current", "page");
      if (opts.disabled) btn.disabled = true;
      if (opts.aria) btn.setAttribute("aria-label", opts.aria);
      btn.addEventListener("click", () => { currentPage = page; apply(); });
      return btn;
    };

    pagination.appendChild(makeBtn("‹", Math.max(1, currentPage - 1), { disabled: currentPage === 1, aria: "Previous page" }));

    const windowSize = 5;
    let start = Math.max(1, currentPage - Math.floor(windowSize / 2));
    let end = start + windowSize - 1;
    if (end > pages) { end = pages; start = Math.max(1, end - windowSize + 1); }

    if (start > 1) {
      pagination.appendChild(makeBtn("1", 1, { current: currentPage === 1 }));
      if (start > 2) {
        const el = document.createElement("span");
        el.className = "pagination__ellipsis";
        el.textContent = "…";
        pagination.appendChild(el);
      }
    }
    for (let p = start; p <= end; p++) {
      pagination.appendChild(makeBtn(String(p), p, { current: p === currentPage }));
    }
    if (end < pages) {
      if (end < pages - 1) {
        const el = document.createElement("span");
        el.className = "pagination__ellipsis";
        el.textContent = "…";
        pagination.appendChild(el);
      }
      pagination.appendChild(makeBtn(String(pages), pages, { current: currentPage === pages }));
    }

    pagination.appendChild(makeBtn("›", Math.min(pages, currentPage + 1), { disabled: currentPage === pages, aria: "Next page" }));
  };

  /* ---------- Active filter chips ---------- */
  const renderChips = (state) => {
    if (!activeFiltersBar) return;
    const map = {
      genres: "Genre", years: "Year", devs: "Developer", pubs: "Publisher",
      types: "Type", ram: "RAM", gpu: "GPU", storage: "Storage",
    };
    activeFiltersBar.innerHTML = "";
    let any = false;
    Object.entries(map).forEach(([key, label]) => {
      state[key].forEach((value) => {
        any = true;
        const chip = document.createElement("span");
        chip.className = "chip";
        chip.innerHTML = `${label}: ${escapeHtml(value)}<button class="chip__remove" data-remove data-key="${key}" data-value="${escapeHtml(value)}" aria-label="Remove filter">×</button>`;
        activeFiltersBar.appendChild(chip);
      });
    });
    activeFiltersBar.classList.toggle("has-chips", any);
  };

  /* ---------- Update group badges ---------- */
  const updateGroupBadges = () => {
    if (!form) return;
    form.querySelectorAll(".filter-group").forEach((group) => {
      const count = group.querySelectorAll("input[type='checkbox']:checked").length;
      group.classList.toggle("has-active", count > 0);
      const badge = group.querySelector(".filter-group__badge");
      if (badge) badge.textContent = String(count);
    });
  };

  /* ---------- Apply ---------- */
  const apply = () => {
    const state = readFilters();
    const size = currentView === "list" ? PAGE_SIZE_LIST : PAGE_SIZE_GRID;

    const matched = cards.filter((card) => matches(card, state));
    sortCards(matched, sortSelect ? sortSelect.value : "popular");

    // Pagination: hide all, then show slice
    const start = (currentPage - 1) * size;
    const visibleSet = new Set(matched.slice(start, start + size));
    cards.forEach((card) => { card.hidden = !visibleSet.has(card); });

    if (resultCount) resultCount.textContent = String(matched.length);
    if (empty) empty.classList.toggle("is-visible", matched.length === 0);

    renderPagination(matched.length);
    renderChips(state);
    updateGroupBadges();

    if (filterCountBadge) {
      const total = Object.values(state).reduce((n, v) => n + (Array.isArray(v) ? v.length : 0), 0);
      filterCountBadge.textContent = String(total);
      filterCountBadge.hidden = total === 0;
    }
    if (resetBtn) resetBtn.disabled = !isAnythingActive(state);
  };

  const isAnythingActive = (state) => Object.entries(state).some(([k, v]) => {
    if (k === "q") return false;
    return Array.isArray(v) && v.length > 0;
  });

  /* ---------- Search (debounced) ---------- */
  if (searchInput) {
    let t;
    searchInput.addEventListener("input", () => {
      clearTimeout(t);
      t = setTimeout(() => { currentPage = 1; apply(); }, 150);
    });
  }

  /* ---------- Filter checkboxes ---------- */
  if (form) {
    form.addEventListener("change", (e) => {
      if (e.target.matches("input[type='checkbox']")) {
        currentPage = 1;
        apply();
      }
    });
  }

  /* ---------- Sort ---------- */
  if (sortSelect) {
    sortSelect.addEventListener("change", () => { currentPage = 1; apply(); });
  }

  /* ---------- Reset ---------- */
  if (resetBtn) {
    resetBtn.addEventListener("click", () => {
      if (form) form.querySelectorAll("input[type='checkbox']").forEach((cb) => (cb.checked = false));
      if (searchInput) searchInput.value = "";
      if (sortSelect) sortSelect.value = "popular";
      categoryLinks.forEach((el) => el.removeAttribute("aria-current"));
      currentPage = 1;
      apply();
      if (filtersPanel) closeDrawer();
    });
  }

  /* ---------- Chip removal ---------- */
  if (activeFiltersBar) {
    activeFiltersBar.addEventListener("click", (e) => {
      const removeBtn = e.target.closest("[data-remove]");
      if (!removeBtn) return;
      const key = removeBtn.dataset.key;
      const value = removeBtn.dataset.value;
      const cb = form.querySelector(`input[data-filter-key="${key}"][value="${cssEscape(value)}"]`);
      if (cb) cb.checked = false;
      currentPage = 1;
      apply();
    });
  }

  /* ---------- View toggle ---------- */
  const setView = (view) => {
    currentView = view;
    currentPage = 1;
    grid.classList.toggle("is-list", view === "list");
    viewGridBtn?.setAttribute("aria-pressed", String(view === "grid"));
    viewListBtn?.setAttribute("aria-pressed", String(view === "list"));
    apply();
  };

  viewGridBtn?.addEventListener("click", () => setView("grid"));
  viewListBtn?.addEventListener("click", () => setView("list"));

  /* ---------- Category strip ---------- */
  categoryLinks.forEach((link) => {
    link.addEventListener("click", (e) => {
      e.preventDefault();
      const cat = link.dataset.cat;
      if (form) form.querySelectorAll("input[data-filter-key='genres']").forEach((cb) => (cb.checked = false));
      categoryLinks.forEach((el) => el.removeAttribute("aria-current"));
      link.setAttribute("aria-current", "page");
      if (cat !== "all" && form) {
        const cb = form.querySelector(`input[data-filter-key="genres"][value="${cssEscape(cat)}"]`);
        if (cb) cb.checked = true;
      }
      currentPage = 1;
      apply();
    });
  });

  /* ---------- Mobile drawer ---------- */
  const openDrawer = () => {
    if (!filtersPanel) return;
    filtersPanel.classList.add("is-open");
    backdrop?.classList.add("is-visible");
    document.body.style.overflow = "hidden";
  };
  const closeDrawer = () => {
    if (!filtersPanel) return;
    filtersPanel.classList.remove("is-open");
    backdrop?.classList.remove("is-visible");
    document.body.style.overflow = "";
  };

  filterToggleBtn?.addEventListener("click", () => {
    if (filtersPanel.classList.contains("is-open")) closeDrawer();
    else openDrawer();
  });
  backdrop?.addEventListener("click", closeDrawer);
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeDrawer();
  });

  /* ---------- Initial render ---------- */
  apply();
}

/* ---------- Utils ---------- */
function escapeHtml(str) {
  return String(str).replace(/[&<>"']/g, (c) => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;",
  }[c]));
}

function cssEscape(str) {
  if (window.CSS && typeof window.CSS.escape === "function") return window.CSS.escape(str);
  return String(str).replace(/["\\]/g, "\\$&");
}