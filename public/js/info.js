/* ============================================================
   INFO — about/contact/faq. All interactions local. No network.
   ============================================================ */

export function initInfo() {
  if (document.querySelector('[data-contact-form]')) initContactForm();
  if (document.querySelector('[data-faq-root]')) initFaq();
}

/* ============================================================
   CONTACT FORM
   ============================================================ */
function initContactForm() {
  const form = document.querySelector('[data-contact-form]');
  if (!form) return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    let ok = true;

    form.querySelectorAll('.field').forEach((field) => {
      const input = field.querySelector('input, textarea, select');
      if (!input) return;
      field.classList.remove('has-error');
      const v = (input.value || '').trim();

      if (input.required && !v) { field.classList.add('has-error'); ok = false; return; }
      if (input.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
        field.classList.add('has-error'); ok = false;
      }
      if (input.name === 'message' && v && v.length < 20) {
        field.classList.add('has-error'); ok = false;
      }
    });

    if (!ok) {
      window.showToast?.('Please fix the highlighted fields.', 'warning');
      return;
    }

    const submitBtn = form.querySelector('[type="submit"]');
    const label = submitBtn?.textContent;
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending…';
    }
    window.showToast?.('Message sent (prototype — nothing was actually sent).', 'success');

    // Visual cooldown so the button feels real, then reset
    setTimeout(() => {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = label || 'Send message';
      }
      form.reset();
    }, 2400);
  });
}

/* ============================================================
   FAQ — search + category filter + expand/collapse all
   ============================================================ */
function initFaq() {
  const root = document.querySelector('[data-faq-root]');
  if (!root) return;

  const items = [...root.querySelectorAll('[data-faq-item]')];
  const categories = [...root.querySelectorAll('[data-faq-category]')];
  const search = root.querySelector('[data-faq-search]');
  const catButtons = [...root.querySelectorAll('[data-faq-cat]')];
  const countEl = root.querySelector('[data-faq-count]');
  const emptyEl = root.querySelector('[data-faq-empty]');
  const expandAllBtn = root.querySelector('[data-expand-all]');
  const collapseAllBtn = root.querySelector('[data-collapse-all]');

  let activeCategory = 'all';

  const normalize = (s) => (s || '').toLowerCase();

  const apply = () => {
    const q = normalize(search?.value);
    let visible = 0;

    items.forEach((item) => {
      const cat = item.dataset.category;
      const text = normalize(item.dataset.question + ' ' + item.textContent);
      const matchesCat = activeCategory === 'all' || cat === activeCategory;
      const matchesQuery = !q || text.includes(q);
      const show = matchesCat && matchesQuery;
      item.classList.toggle('is-hidden', !show);
      if (show) visible++;
    });

    // Hide a category's heading if all its items are hidden
    categories.forEach((catEl) => {
      const categoryKey = catEl.dataset.faqCategory;
      const anyVisible = items.some((it) =>
        !it.classList.contains('is-hidden') && it.dataset.category === categoryKey
      );
      catEl.style.display = anyVisible ? '' : 'none';
    });

    if (countEl) countEl.textContent = String(visible);
    if (emptyEl) emptyEl.classList.toggle('is-visible', visible === 0);
  };

  search?.addEventListener('input', apply);

  catButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      activeCategory = btn.dataset.faqCat;
      catButtons.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
      apply();
    });
  });

  expandAllBtn?.addEventListener('click', () => {
    items.forEach((it) => {
      if (!it.classList.contains('is-hidden')) it.setAttribute('open', '');
    });
    window.showToast?.('All questions expanded.', 'success');
  });

  collapseAllBtn?.addEventListener('click', () => {
    items.forEach((it) => it.removeAttribute('open'));
    window.showToast?.('All questions collapsed.', 'success');
  });

  apply();
}