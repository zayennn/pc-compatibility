/* ============================================================
   FILTERS — client-side filtering & sorting of static game cards
   Works on any container with [data-filter-root]
   ============================================================ */

export function initFilters() {
  const root = document.querySelector("[data-filter-root]");
  if (!root) return;

  const cards = [...root.querySelectorAll("[data-game]")];
  const filterButtons = [...root.querySelectorAll("[data-filter]")];
  const sortSelect = root.querySelector("[data-sort]");
  const countEl = root.querySelector("[data-result-count]");
  const emptyEl = root.querySelector("[data-empty-state]");
  const grid = root.querySelector("[data-grid]");

  let activeFilter = "all";

  const apply = () => {
    let visible = 0;
    cards.forEach((card) => {
      const genres = (card.dataset.genres || "").split(",").map((g) => g.trim());
      const match = activeFilter === "all" || genres.includes(activeFilter);
      card.style.display = match ? "" : "none";
      if (match) visible++;
    });

    if (sortSelect && grid) {
      const sorted = [...cards].sort((a, b) => {
        switch (sortSelect.value) {
          case "title": return a.dataset.title.localeCompare(b.dataset.title);
          case "year-desc": return Number(b.dataset.year) - Number(a.dataset.year);
          case "year-asc": return Number(a.dataset.year) - Number(b.dataset.year);
          case "score": return Number(b.dataset.score) - Number(a.dataset.score);
          default: return 0;
        }
      });
      sorted.forEach((card) => grid.appendChild(card));
    }

    if (countEl) countEl.textContent = String(visible);
    if (emptyEl) emptyEl.hidden = visible !== 0;
  };

  filterButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      activeFilter = btn.dataset.filter;
      filterButtons.forEach((b) => b.setAttribute("aria-pressed", String(b === btn)));
      apply();
    });
  });

  if (sortSelect) sortSelect.addEventListener("change", apply);
  apply();
}