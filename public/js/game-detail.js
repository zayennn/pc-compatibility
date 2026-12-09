/* ============================================================
   GAME DETAIL — screenshot lightbox + requirements tabs
   ============================================================ */

export function initGameDetail() {
  initLightbox();
  initReqTabs();
}

/* ---------- Lightbox ---------- */
function initLightbox() {
  const lightbox = document.querySelector("[data-lightbox]");
  if (!lightbox) return;

  const triggers = [...document.querySelectorAll("[data-shot]")];
  if (!triggers.length) return;

  const shots = triggers.map((el) => ({
    art: el.querySelector(".gd-shot__art")?.getAttribute("style") || "",
    label: el.dataset.label || "",
  }));

  const stage = lightbox.querySelector("[data-lightbox-image]");
  const caption = lightbox.querySelector("[data-lightbox-caption]");
  const counter = lightbox.querySelector("[data-lightbox-counter]");
  const prevBtn = lightbox.querySelector("[data-lightbox-prev]");
  const nextBtn = lightbox.querySelector("[data-lightbox-next]");
  const closeBtn = lightbox.querySelector("[data-lightbox-close]");
  const backdrop = lightbox.querySelector("[data-lightbox-backdrop]");

  let current = 0;
  let lastFocus = null;

  const applyShot = (index) => {
    current = (index + shots.length) % shots.length;
    const shot = shots[current];
    // Extract the gradient colors from the trigger's inline style
    // so lightbox art matches exactly.
    const aMatch = shot.art.match(/--shot-a:\s*([^;]+);/);
    const bMatch = shot.art.match(/--shot-b:\s*([^;]+);/);
    const a = aMatch ? aMatch[1].trim() : "#2a1f1a";
    const b = bMatch ? bMatch[1].trim() : "#0b0c0e";
    stage.style.setProperty("--lb-a", a);
    stage.style.setProperty("--lb-b", b);
    caption.textContent = shot.label;
    counter.textContent = `${current + 1} / ${shots.length}`;
  };

  const open = (index) => {
    lastFocus = document.activeElement;
    applyShot(index);
    lightbox.classList.add("is-open");
    lightbox.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
    closeBtn?.focus();
  };

  const close = () => {
    lightbox.classList.remove("is-open");
    lightbox.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
    if (lastFocus && typeof lastFocus.focus === "function") lastFocus.focus();
  };

  triggers.forEach((trigger, i) => {
    trigger.addEventListener("click", () => open(i));
  });

  prevBtn?.addEventListener("click", () => applyShot(current - 1));
  nextBtn?.addEventListener("click", () => applyShot(current + 1));
  closeBtn?.addEventListener("click", close);
  backdrop?.addEventListener("click", close);

  document.addEventListener("keydown", (e) => {
    if (!lightbox.classList.contains("is-open")) return;
    if (e.key === "Escape") { e.preventDefault(); close(); }
    else if (e.key === "ArrowLeft") { e.preventDefault(); applyShot(current - 1); }
    else if (e.key === "ArrowRight") { e.preventDefault(); applyShot(current + 1); }
    else if (e.key === "Tab") {
      // Simple focus trap between prev/next/close
      const focusables = [prevBtn, nextBtn, closeBtn].filter(Boolean);
      const idx = focusables.indexOf(document.activeElement);
      if (e.shiftKey && (idx <= 0)) { e.preventDefault(); focusables[focusables.length - 1].focus(); }
      else if (!e.shiftKey && idx === focusables.length - 1) { e.preventDefault(); focusables[0].focus(); }
    }
  });
}

/* ---------- Requirements tabs (mobile) ---------- */
function initReqTabs() {
  const root = document.querySelector("[data-req-tabs]");
  if (!root) return;

  const tabs = [...root.querySelectorAll("[role='tab']")];
  const panels = [...document.querySelectorAll("[data-req-panel]")];

  const activate = (key) => {
    tabs.forEach((t) => t.setAttribute("aria-selected", String(t.dataset.tab === key)));
    panels.forEach((p) => p.classList.toggle("is-active", p.dataset.reqPanel === key));
  };

  tabs.forEach((tab) => {
    tab.addEventListener("click", () => activate(tab.dataset.tab));
    tab.addEventListener("keydown", (e) => {
      const idx = tabs.indexOf(tab);
      if (e.key === "ArrowRight") {
        e.preventDefault();
        const next = tabs[(idx + 1) % tabs.length];
        next.focus();
        activate(next.dataset.tab);
      } else if (e.key === "ArrowLeft") {
        e.preventDefault();
        const prev = tabs[(idx - 1 + tabs.length) % tabs.length];
        prev.focus();
        activate(prev.dataset.tab);
      }
    });
  });

  activate("min");
}