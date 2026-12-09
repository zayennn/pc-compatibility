/* ============================================================
   COMPARE — two-config comparison UI
   All data is static mock data. No benchmarking, no real
   performance calculation, no backend calls.
   ============================================================ */

/* ---------- Presets ---------- */
const PRESETS = {
  'budget-starter': {
    name: 'Budget Starter',
    tagline: 'Reliable 1080p gaming on a tight budget.',
    summary: 'Solid entry-level rig for esports and older AAA titles at medium settings.',
    score: 45,
    components: {
      cpu: { name: 'AMD Ryzen 5 3600', tier: 'Entry', info: '6 cores / 12 threads · 3.6–4.2 GHz', detail: 'A capable entry CPU. Fine for 1080p gaming and light multitasking; can bottleneck higher-end GPUs.' },
      gpu: { name: 'NVIDIA GTX 1660 Super', tier: 'Entry', info: '6 GB GDDR6 · 1080p Medium', detail: 'Handles 1080p at medium settings in most current games. Struggles with heavy ray-tracing and 1440p.' },
      ram: { name: '16 GB DDR4-3200', tier: '8–16 GB', info: 'Dual-channel · 3200 MT/s', detail: 'The modern minimum for gaming. Enough for most current titles; some AAA games now list 16 GB as recommended.' },
      storage: { name: '500 GB NVMe SSD', tier: '50–100 GB', info: 'PCIe 3.0 · 500 GB capacity', detail: 'Enough for a handful of modern games. Older AAA libraries will need expansion or careful curation.' },
      os: { name: 'Windows 10 (64-bit)', tier: 'Win 10', info: 'Supported · still receiving security updates', detail: 'Works with nearly all games, though Windows 11 is recommended for some newer titles using DirectStorage.' },
    },
  },
  'mid-range': {
    name: 'Mid-Range Sweet Spot',
    tagline: 'Comfortable 1440p and high framerates at 1080p.',
    summary: 'The balanced gaming rig — modern CPU, mainstream GPU, plenty of fast RAM.',
    score: 72,
    components: {
      cpu: { name: 'Intel Core i5-12400F', tier: 'Mid', info: '6 cores / 12 threads · 2.5–4.4 GHz', detail: 'Excellent value. Handles everything from competitive FPS to modern RPGs without meaningful bottlenecking.' },
      gpu: { name: 'NVIDIA RTX 3060', tier: 'Mid', info: '12 GB GDDR6 · 1080p High / 1440p Medium', detail: 'A strong all-rounder. Solid 1440p performance at medium-high, capable of limited ray-tracing with DLSS.' },
      ram: { name: '16 GB DDR4-3600', tier: '16 GB', info: 'Dual-channel · 3600 MT/s', detail: 'Meets recommended specs for nearly every current game; marginal headroom for heavy modding or streaming.' },
      storage: { name: '1 TB NVMe SSD', tier: '100+ GB', info: 'PCIe 4.0 · 1 TB capacity', detail: 'Comfortable for a full modern library. Fast enough for DirectStorage titles and large open-world games.' },
      os: { name: 'Windows 11 (64-bit)', tier: 'Win 11', info: 'Fully supported · DirectStorage compatible', detail: 'Current Windows. Supports the newest gaming features including Auto HDR and DirectStorage.' },
    },
  },
  'high-end': {
    name: 'High-End Gaming',
    tagline: '1440p high-refresh and entry-level 4K.',
    summary: 'A serious gaming build for maxed-out 1440p and smooth 4K.',
    score: 86,
    components: {
      cpu: { name: 'Intel Core i7-12700K', tier: 'High', info: '12 cores / 20 threads · 3.6–5.0 GHz', detail: 'Plenty of horsepower for gaming, streaming, and productivity. Unlikely to bottleneck any current consumer GPU.' },
      gpu: { name: 'NVIDIA RTX 4070', tier: 'High', info: '12 GB GDDR6X · 1440p High / 4K Medium', detail: 'Excellent 1440p performance with ray-tracing, and a comfortable 4K card with DLSS enabled.' },
      ram: { name: '32 GB DDR5-6000', tier: '32 GB', info: 'Dual-channel · 6000 MT/s', detail: 'Well above recommended specs. Comfortable headroom for modding, streaming, and productivity workloads.' },
      storage: { name: '2 TB NVMe SSD', tier: '100+ GB', info: 'PCIe 4.0 · 2 TB capacity', detail: 'Holds a large library with room to spare. Fast enough for any current game requiring NVMe.' },
      os: { name: 'Windows 11 (64-bit)', tier: 'Win 11', info: 'Fully supported · DirectStorage compatible', detail: 'Current Windows. Supports all modern gaming features without caveats.' },
    },
  },
  'enthusiast': {
    name: 'Enthusiast / Streaming',
    tagline: '4K, high framerates, and simultaneous streaming.',
    summary: 'Top-tier build designed for gaming plus streaming or content production.',
    score: 94,
    components: {
      cpu: { name: 'AMD Ryzen 9 7900X', tier: 'Enthusiast', info: '12 cores / 24 threads · 4.7–5.6 GHz', detail: 'Overkill for gaming alone, but ideal for streaming, rendering, and heavy multitasking alongside games.' },
      gpu: { name: 'NVIDIA RTX 4080', tier: 'Enthusiast', info: '16 GB GDDR6X · 4K High', detail: 'Comfortable 4K high-refresh gaming with ray-tracing. Excellent for encoding alongside gameplay.' },
      ram: { name: '64 GB DDR5-6400', tier: '32 GB+', info: 'Dual-channel · 6400 MT/s', detail: 'Far above recommended specs. Leaves headroom for VMs, editing, and long streaming sessions.' },
      storage: { name: '4 TB NVMe SSD', tier: '100+ GB', info: 'PCIe 4.0 · 4 TB capacity', detail: 'Enormous, fast storage. Enough for hundreds of games with no curation required.' },
      os: { name: 'Windows 11 Pro (64-bit)', tier: 'Win 11', info: 'Fully supported · DirectStorage compatible', detail: 'Adds Pro features useful for content production, VM work, and local streaming to other devices.' },
    },
  },
};

/* Tiers map to a numeric position for comparison — used only to
   display "A is 2 tiers higher" style labels, NOT a real benchmark. */
const TIER_RANK = {
  cpu: { Entry: 1, Mid: 2, High: 3, Enthusiast: 4 },
  gpu: { Entry: 1, Mid: 2, High: 3, Enthusiast: 4 },
  ram: { '8–16 GB': 1, '16 GB': 2, '32 GB': 3, '32 GB+': 4 },
  storage: { '50–100 GB': 1, '100+ GB': 2 },
  os: { 'Win 10': 1, 'Win 11': 2 },
};

const COMPONENT_LABELS = {
  cpu: 'CPU', gpu: 'GPU', ram: 'RAM', storage: 'Storage', os: 'Operating system',
};

/* ---------- Suggested games ---------- */
/* Per-preset filter (mock): each preset shows 4 games that its tier
   is commonly associated with. All data is static. */
const SUGGESTIONS = {
  'budget-starter': [
    { slug: 'hades-2', title: 'Hades II', year: 2024, genre: 'Roguelike', score: 92, a: '#2d1a2d', b: '#120a12' },
    { slug: 'lies-of-p', title: 'Lies of P', year: 2023, genre: 'Soulslike', score: 83, a: '#2a1f1a', b: '#120a08' },
    { slug: 'witcher-3', title: 'The Witcher 3: Wild Hunt', year: 2015, genre: 'RPG', score: 93, a: '#2a2a1a', b: '#12120a' },
    { slug: 'diablo-4', title: 'Diablo IV', year: 2023, genre: 'Action RPG', score: 88, a: '#2a1a1a', b: '#120a0a' },
  ],
  'mid-range': [
    { slug: 'elden-ring', title: 'Elden Ring', year: 2022, genre: 'Action RPG', score: 96, a: '#3d2424', b: '#140808' },
    { slug: 'cyberpunk-2077', title: 'Cyberpunk 2077', year: 2020, genre: 'Action RPG', score: 86, a: '#2a2440', b: '#0c0a18' },
    { slug: 'hogwarts-legacy', title: 'Hogwarts Legacy', year: 2023, genre: 'Action RPG', score: 84, a: '#2d2a1a', b: '#14120a' },
    { slug: 'helldivers-2', title: 'Helldivers 2', year: 2024, genre: 'FPS', score: 82, a: '#1a1f2d', b: '#0a0e14' },
  ],
  'high-end': [
    { slug: 'baldurs-gate-3', title: "Baldur's Gate 3", year: 2023, genre: 'RPG', score: 96, a: '#2a1f3a', b: '#120a18' },
    { slug: 'starfield', title: 'Starfield', year: 2023, genre: 'Sci-Fi RPG', score: 84, a: '#1f2d3a', b: '#0a1418' },
    { slug: 'red-dead-redemption-2', title: 'Red Dead Redemption 2', year: 2018, genre: 'Action Adventure', score: 97, a: '#3a2a1a', b: '#140e08' },
    { slug: 'forza-horizon-5', title: 'Forza Horizon 5', year: 2021, genre: 'Racing', score: 92, a: '#1a2d2d', b: '#0a1414' },
  ],
  'enthusiast': [
    { slug: 'alan-wake-2', title: 'Alan Wake 2', year: 2023, genre: 'Survival Horror', score: 89, a: '#1a1a2a', b: '#0a0a12' },
    { slug: 'cyberpunk-2077', title: 'Cyberpunk 2077', year: 2020, genre: 'Action RPG', score: 86, a: '#2a2440', b: '#0c0a18' },
    { slug: 'starfield', title: 'Starfield', year: 2023, genre: 'Sci-Fi RPG', score: 84, a: '#1f2d3a', b: '#0a1418' },
    { slug: 'baldurs-gate-3', title: "Baldur's Gate 3", year: 2023, genre: 'RPG', score: 96, a: '#2a1f3a', b: '#120a18' },
  ],
};

/* ============================================================
   INIT
   ============================================================ */
export function initCompare() {
  const root = document.querySelector('[data-compare-root]');
  if (!root) return;

  const selects = {
    a: root.querySelector('[data-select-a]'),
    b: root.querySelector('[data-select-b]'),
  };

  const state = {
    a: 'mid-range',
    b: 'high-end',
  };

  /* ---------- Preset select ---------- */
  Object.entries(selects).forEach(([side, sel]) => {
    if (!sel) return;
    sel.innerHTML = Object.entries(PRESETS).map(
      ([key, p]) => `<option value="${key}">${p.name}</option>`
    ).join('');
    sel.value = state[side];
    sel.addEventListener('change', () => {
      state[side] = sel.value;
      if (state.a === state.b) {
        window.showToast?.('Both sides show the same configuration.', 'warning');
      }
      renderAll();
    });
  });

  /* ---------- Swap ---------- */
  const swapBtn = root.querySelector('[data-swap]');
  swapBtn?.addEventListener('click', () => {
    [state.a, state.b] = [state.b, state.a];
    if (selects.a) selects.a.value = state.a;
    if (selects.b) selects.b.value = state.b;
    renderAll();
  });

  /* ---------- Reset ---------- */
  const resetBtn = root.querySelector('[data-reset]');
  resetBtn?.addEventListener('click', () => {
    state.a = 'mid-range';
    state.b = 'high-end';
    if (selects.a) selects.a.value = state.a;
    if (selects.b) selects.b.value = state.b;
    renderAll();
    window.showToast?.('Comparison reset.', 'success');
  });

  /* ==========================================================
     RENDER: COLUMNS
     ========================================================== */
  const renderColumn = (side, presetKey) => {
    const el = root.querySelector(`[data-col-${side}]`);
    if (!el) return;
    const preset = PRESETS[presetKey];
    if (!preset) return;

    el.querySelector('[data-col-name]').textContent = preset.name;
    el.querySelector('[data-col-tagline]').textContent = preset.tagline;
    el.querySelector('[data-col-headline]').textContent = preset.summary;
    el.querySelector('[data-col-score]').textContent = preset.score + ' / 100';
    const fill = el.querySelector('[data-col-score-fill]');
    if (fill) {
      fill.style.width = '0%';
      requestAnimationFrame(() => {
        fill.style.width = preset.score + '%';
      });
    }

    const hw = el.querySelector('[data-col-hw]');
    hw.innerHTML = ['cpu', 'gpu', 'ram', 'storage', 'os'].map((key) => {
      const c = preset.components[key];
      return `
        <div class="cmp-hw__row">
          <div class="cmp-hw__label">${COMPONENT_LABELS[key]}</div>
          <div class="cmp-hw__value">${escapeHtml(c.name)}</div>
          <div class="cmp-hw__sub">${escapeHtml(c.info)}</div>
        </div>
      `;
    }).join('');
  };

  /* ==========================================================
     RENDER: DIFF ROWS
     ========================================================== */
  const renderDiffs = () => {
    const body = root.querySelector('[data-diff-body]');
    if (!body) return;
    const a = PRESETS[state.a];
    const b = PRESETS[state.b];

    const keys = ['cpu', 'gpu', 'ram', 'storage', 'os'];
    body.innerHTML = keys.map((key, i) => {
      const ca = a.components[key];
      const cb = b.components[key];
      const rankA = TIER_RANK[key]?.[ca.tier] ?? 0;
      const rankB = TIER_RANK[key]?.[cb.tier] ?? 0;

      let verdict, verdictClass, diffLabel;
      if (rankA === rankB) {
        verdict = 'Equal';
        verdictClass = 'cmp-diff__verdict--equal';
        diffLabel = 'Tier match';
      } else if (rankA > rankB) {
        verdict = 'A leads';
        verdictClass = 'cmp-diff__verdict--a';
        diffLabel = `${rankA - rankB} tier${rankA - rankB > 1 ? 's' : ''} higher`;
      } else {
        verdict = 'B leads';
        verdictClass = 'cmp-diff__verdict--b';
        diffLabel = `${rankB - rankA} tier${rankB - rankA > 1 ? 's' : ''} higher`;
      }

      // Bar widths — normalized across the pair
      const maxRank = 4;
      const pctA = Math.round((rankA / maxRank) * 100);
      const pctB = Math.round((rankB / maxRank) * 100);

      return `
        <div class="cmp-diff__row" data-diff-row="${key}">
          <div class="cmp-diff__label">${COMPONENT_LABELS[key]}</div>
          <div class="cmp-diff__side cmp-diff__side--a">
            <div class="cmp-diff__side-value">${escapeHtml(ca.name)}</div>
            <div class="cmp-diff__side-tier">${escapeHtml(ca.tier)}</div>
          </div>
          <div class="cmp-diff__center">
            <span class="cmp-diff__verdict ${verdictClass}">${verdict}</span>
            <span class="cmp-diff__diff-label">${diffLabel}</span>
            <button type="button" class="cmp-diff__toggle" data-toggle-detail="${side_key(i, key)}" aria-expanded="false" aria-controls="diff-detail-${side_key(i, key)}">
              Details
              <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
            </button>
          </div>
          <div class="cmp-diff__side">
            <div class="cmp-diff__side-value">${escapeHtml(cb.name)}</div>
            <div class="cmp-diff__side-tier">${escapeHtml(cb.tier)}</div>
          </div>
          <div class="cmp-diff__bar" aria-hidden="true">
            <span class="cmp-diff__bar-a" style="width:${pctA}%;"></span>
            <span class="cmp-diff__bar-b" style="width:${pctB}%;"></span>
          </div>
        </div>
        <div class="cmp-diff__detail-row">
          <div class="cmp-diff__detail" id="diff-detail-${side_key(i, key)}">
            <div class="cmp-diff__detail-grid">
              <div class="cmp-diff__detail-col">
                <h4>${escapeHtml(a.name)} · ${COMPONENT_LABELS[key]}</h4>
                <p>${escapeHtml(ca.detail)}</p>
              </div>
              <div class="cmp-diff__detail-col">
                <h4>${escapeHtml(b.name)} · ${COMPONENT_LABELS[key]}</h4>
                <p>${escapeHtml(cb.detail)}</p>
              </div>
            </div>
          </div>
        </div>
      `;
    }).join('');

    body.querySelectorAll('[data-toggle-detail]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const id = btn.dataset.toggleDetail;
        const panel = document.getElementById(`diff-detail-${id}`);
        if (!panel) return;
        const open = panel.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', String(open));
      });
    });
  };

  const side_key = (i, key) => `${i}-${key}`;

  /* ==========================================================
     RENDER: PERF
     ========================================================== */
  const renderPerf = () => {
    const a = PRESETS[state.a];
    const b = PRESETS[state.b];

    const metrics = {
      'Gaming performance': { a: mockMetric(a.score, 'gaming'), b: mockMetric(b.score, 'gaming') },
      'Streaming capability': { a: mockMetric(a.score, 'stream'), b: mockMetric(b.score, 'stream') },
      'Value for money': { a: mockMetric(a.score, 'value'), b: mockMetric(b.score, 'value') },
    };

    const panel = root.querySelector('[data-perf-panel]');
    if (!panel) return;

    panel.innerHTML = ['a', 'b'].map((side) => {
      const preset = side === 'a' ? a : b;
      return `
        <div class="perf__card perf__card--${side}">
          <div class="perf__card-title">${escapeHtml(preset.name)}</div>
          <p class="perf__card-sub">${escapeHtml(preset.summary)}</p>
          <div class="perf__metrics">
            ${Object.entries(metrics).map(([label, m]) => `
              <div class="perf__metric">
                <div class="perf__metric-head">
                  <span>${label}</span>
                  <span class="perf__metric-value">${m[side]}</span>
                </div>
                <div class="perf__metric-bar">
                  <span class="perf__metric-fill" style="width:${m[side]}%;"></span>
                </div>
              </div>
            `).join('')}
          </div>
        </div>
      `;
    }).join('') + `
      <div class="perf__verdict">
        <span class="perf__verdict-label">Summary</span>
        <span class="perf__verdict-title">
          <strong>${a.score > b.score ? escapeHtml(a.name) : b.score > a.score ? escapeHtml(b.name) : 'Both configurations'}</strong>
          ${a.score === b.score ? 'are evenly matched.' : 'is the stronger overall build.'}
        </span>
        <span class="perf__verdict-sub">
          Prototype scores only — not real benchmark data.
        </span>
      </div>
    `;
  };

  /* Derive mock metric scores from preset base score.
     This is a visual-only transformation — not a real benchmark. */
  const mockMetric = (base, kind) => {
    const offsets = { gaming: 6, stream: -8, value: -14 };
    return Math.max(10, Math.min(100, base + (offsets[kind] || 0)));
  };

  /* ==========================================================
     RENDER: SUGGESTIONS
     ========================================================== */
  const renderSuggestions = () => {
    ['a', 'b'].forEach((side) => {
      const grid = root.querySelector(`[data-suggest-${side}]`);
      const title = root.querySelector(`[data-suggest-${side}-title]`);
      if (!grid || !title) return;
      const presetKey = state[side];
      const preset = PRESETS[presetKey];
      title.textContent = preset.name;
      const games = SUGGESTIONS[presetKey] || SUGGESTIONS['mid-range'];
      grid.innerHTML = games.map((g) => `
        <article class="game-card">
          <a href="/games/${g.slug}" class="game-card__media" aria-label="${escapeHtml(g.title)}">
            <span class="game-card__score">${g.score}</span>
            <div class="game-card__cover" style="background: linear-gradient(160deg, ${g.a}, ${g.b});"></div>
          </a>
          <div class="game-card__body">
            <h3 class="game-card__title"><a href="/games/${g.slug}">${escapeHtml(g.title)}</a></h3>
            <p class="game-card__meta">
              <span>${escapeHtml(g.genre)}</span>
              <span class="dot" aria-hidden="true"></span>
              <span>${g.year}</span>
            </p>
          </div>
        </article>
      `).join('');
    });
  };

  /* ==========================================================
     RENDER ALL
     ========================================================== */
  const renderAll = () => {
    renderColumn('a', state.a);
    renderColumn('b', state.b);
    renderDiffs();
    renderPerf();
    renderSuggestions();
  };

  renderAll();

  /* ---------- Utils ---------- */
  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, (c) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    }[c]));
  }
}