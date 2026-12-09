/* ============================================================
   HOME — page-only behaviors (scroll reveal, rail keyboard nav)
   ============================================================ */

export function initHome() {
  initScrollReveal();
  initHeroRailKeyboard();
}

function initScrollReveal() {
  const els = document.querySelectorAll("[data-reveal]");
  if (!els.length) return;

  if (!("IntersectionObserver" in window) ||
      window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    els.forEach((el) => el.classList.add("is-visible"));
    return;
  }

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          io.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
  );

  els.forEach((el) => io.observe(el));
}

function initHeroRailKeyboard() {
  // Arrow-key scrolling on the horizontal featured rail (mobile)
  const rail = document.querySelector(".featured__rail");
  if (!rail) return;

  rail.addEventListener("keydown", (e) => {
    if (e.key !== "ArrowRight" && e.key !== "ArrowLeft") return;
    e.preventDefault();
    const step = 240;
    rail.scrollBy({ left: e.key === "ArrowRight" ? step : -step, behavior: "smooth" });
  });
}