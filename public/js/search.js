/* ============================================================
   SEARCH — client-side dropdown over static mock data
   ============================================================ */

const MOCK_GAMES = [
  { title: "Elden Ring", genre: "Action RPG", year: 2022 },
  { title: "Cyberpunk 2077", genre: "Action RPG", year: 2020 },
  { title: "Baldur's Gate 3", genre: "RPG", year: 2023 },
  { title: "Red Dead Redemption 2", genre: "Action Adventure", year: 2018 },
  { title: "Hades II", genre: "Roguelike", year: 2024 },
  { title: "Starfield", genre: "Action RPG", year: 2023 },
  { title: "Hogwarts Legacy", genre: "Action RPG", year: 2023 },
  { title: "Alan Wake 2", genre: "Survival Horror", year: 2023 },
  { title: "Lies of P", genre: "Soulslike", year: 2023 },
  { title: "Palworld", genre: "Survival", year: 2024 },
];

function escapeHtml(str) {
  return str.replace(/[&<>"']/g, (c) => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;",
  }[c]));
}

export function initSearch() {
  document.querySelectorAll(".search-bar").forEach((root) => {
    const input = root.querySelector(".search-bar__input");
    const results = root.querySelector(".search-bar__results");
    if (!input || !results) return;

    let activeIndex = -1;

    const render = (query) => {
      const q = query.trim().toLowerCase();
      if (!q) {
        root.classList.remove("is-open");
        results.innerHTML = "";
        activeIndex = -1;
        return;
      }
      const matches = MOCK_GAMES.filter((g) =>
        g.title.toLowerCase().includes(q) || g.genre.toLowerCase().includes(q)
      ).slice(0, 6);

      if (!matches.length) {
        results.innerHTML = `<div class="search-bar__empty">No games match "${escapeHtml(query)}"</div>`;
      } else {
        results.innerHTML = matches
          .map(
            (g, i) => `
            <a href="#" class="search-bar__result" data-index="${i}" role="option">
              <div class="search-bar__result-thumb" aria-hidden="true"></div>
              <div class="search-bar__result-body">
                <div class="search-bar__result-title">${escapeHtml(g.title)}</div>
                <div class="search-bar__result-meta">${escapeHtml(g.genre)} · ${g.year}</div>
              </div>
            </a>`
          )
          .join("");
      }
      root.classList.add("is-open");
      activeIndex = -1;
    };

    input.addEventListener("input", (e) => render(e.target.value));
    input.addEventListener("focus", (e) => { if (e.target.value) render(e.target.value); });

    input.addEventListener("keydown", (e) => {
      const items = [...results.querySelectorAll(".search-bar__result")];
      if (e.key === "ArrowDown" && items.length) {
        e.preventDefault();
        activeIndex = (activeIndex + 1) % items.length;
        items.forEach((el, i) => el.classList.toggle("is-active", i === activeIndex));
      } else if (e.key === "ArrowUp" && items.length) {
        e.preventDefault();
        activeIndex = (activeIndex - 1 + items.length) % items.length;
        items.forEach((el, i) => el.classList.toggle("is-active", i === activeIndex));
      } else if (e.key === "Escape") {
        root.classList.remove("is-open");
        input.blur();
      } else if (e.key === "Enter" && activeIndex >= 0 && items[activeIndex]) {
        e.preventDefault();
        items[activeIndex].click();
      }
    });

    document.addEventListener("click", (e) => {
      if (!root.contains(e.target)) root.classList.remove("is-open");
    });
  });
}