import { fetchHardwareCatalog } from './hardware-catalog.js';

/* ============================================================
   CHECKER — game picker, presets, mock compatibility check
   NO REAL COMPATIBILITY IS EVER CALCULATED. The verdict comes
   from a per-game mock object selected by clicking, then loaded
   after a visual-only delay.
   ============================================================ */

/* ---------- Local mock catalog ---------- */
const GAMES = [
  { slug: 'elden-ring', title: 'Elden Ring', year: 2022, genre: 'Action RPG', score: 96, a: '#3d2424', b: '#140808' },
  { slug: 'cyberpunk-2077', title: 'Cyberpunk 2077', year: 2020, genre: 'Action RPG', score: 86, a: '#2a2440', b: '#0c0a18' },
  { slug: 'baldurs-gate-3', title: "Baldur's Gate 3", year: 2023, genre: 'RPG', score: 96, a: '#2a1f3a', b: '#120a18' },
  { slug: 'red-dead-redemption-2', title: 'Red Dead Redemption 2', year: 2018, genre: 'Action Adventure', score: 97, a: '#3a2a1a', b: '#140e08' },
  { slug: 'starfield', title: 'Starfield', year: 2023, genre: 'Sci-Fi RPG', score: 84, a: '#1f2d3a', b: '#0a1418' },
  { slug: 'hogwarts-legacy', title: 'Hogwarts Legacy', year: 2023, genre: 'Action RPG', score: 84, a: '#2d2a1a', b: '#14120a' },
  { slug: 'alan-wake-2', title: 'Alan Wake 2', year: 2023, genre: 'Survival Horror', score: 89, a: '#1a1a2a', b: '#0a0a12' },
  { slug: 'lies-of-p', title: 'Lies of P', year: 2023, genre: 'Soulslike', score: 83, a: '#2a1f1a', b: '#120a08' },
  { slug: 'palworld', title: 'Palworld', year: 2024, genre: 'Survival', score: 85, a: '#1a2d1a', b: '#0a140a' },
  { slug: 'hades-2', title: 'Hades II', year: 2024, genre: 'Roguelike', score: 92, a: '#2d1a2d', b: '#120a12' },
  { slug: 'forza-horizon-5', title: 'Forza Horizon 5', year: 2021, genre: 'Racing', score: 92, a: '#1a2d2d', b: '#0a1414' },
  { slug: 'helldivers-2', title: 'Helldivers 2', year: 2024, genre: 'FPS', score: 82, a: '#1a1f2d', b: '#0a0e14' },
  { slug: 'diablo-4', title: 'Diablo IV', year: 2023, genre: 'Action RPG', score: 88, a: '#2a1a1a', b: '#120a0a' },
  { slug: 'witcher-3', title: 'The Witcher 3: Wild Hunt', year: 2015, genre: 'RPG', score: 93, a: '#2a2a1a', b: '#12120a' },
];

/* ---------- Per-game mock verdicts (shown after the fake check) ----------
   NOTE: These are hardcoded sample results. No calculation happens.
   Picking "Elden Ring" always shows the same result regardless of
   the specs the user entered. That's intentional — this is a prototype.
   ------------------------------------------------------------------- */
const MOCK_RESULTS = {
  'elden-ring': {
    verdict: 'can-run',
    percent: 88,
    headline: 'CAN RUN',
    subtitle: 'A sample rig comfortably clears every recommended requirement for this game.',
    components: {
      cpu: { status: 'pass', label: 'Recommended met' },
      gpu: { status: 'pass', label: 'Recommended met' },
      ram: { status: 'pass', label: 'Recommended met' },
      storage: { status: 'pass', label: 'Space available' },
      os: { status: 'pass', label: 'Compatible' },
    },
    comparison: {
      cpu: 'Your sample CPU exceeds the recommended target.',
      gpu: 'Your sample GPU exceeds the recommended target.',
      ram: 'Your sample RAM exceeds the recommended target.',
      storage: 'Enough free space at the recommended amount.',
      os: 'Your OS is fully supported.',
    },
  },
  'cyberpunk-2077': {
    verdict: 'playable',
    percent: 62,
    headline: 'PLAYABLE',
    subtitle: 'Your sample rig meets minimum specs but falls short of recommended. Expect a mix of low and medium settings.',
    components: {
      cpu: { status: 'warn', label: 'Meets minimum' },
      gpu: { status: 'warn', label: 'Meets minimum' },
      ram: { status: 'warn', label: 'Meets minimum' },
      storage: { status: 'pass', label: 'Space available' },
      os: { status: 'pass', label: 'Compatible' },
    },
    comparison: {
      cpu: 'Your sample CPU meets minimum, but is below recommended.',
      gpu: 'Your sample GPU meets minimum, but is below recommended.',
      ram: 'Your sample RAM meets the minimum target.',
      storage: 'Enough free space.',
      os: 'Your OS is fully supported.',
    },
  },
  'alan-wake-2': {
    verdict: 'not-recommended',
    percent: 34,
    headline: 'NOT RECOMMENDED',
    subtitle: 'This game demands modern hardware. Your sample rig likely cannot achieve a stable playable experience.',
    components: {
      cpu: { status: 'fail', label: 'Below minimum' },
      gpu: { status: 'fail', label: 'Below minimum' },
      ram: { status: 'warn', label: 'Meets minimum' },
      storage: { status: 'pass', label: 'Space available' },
      os: { status: 'pass', label: 'Compatible' },
    },
    comparison: {
      cpu: 'Your sample CPU is below the minimum requirement.',
      gpu: 'Your sample GPU is below the minimum requirement.',
      ram: 'Meets minimum RAM, but at the floor of playability.',
      storage: 'Enough free space.',
      os: 'Your OS is fully supported.',
    },
  },
};

/* Any game not in MOCK_RESULTS uses this default (a mid-tier "playable") */
const DEFAULT_RESULT = {
  verdict: 'playable',
  percent: 58,
  headline: 'PLAYABLE',
  subtitle: 'Your sample rig sits in the middle of this game\'s range. Expect to fine-tune graphics settings.',
  components: {
    cpu: { status: 'warn', label: 'Meets minimum' },
    gpu: { status: 'warn', label: 'Meets minimum' },
    ram: { status: 'pass', label: 'Recommended met' },
    storage: { status: 'pass', label: 'Space available' },
    os: { status: 'pass', label: 'Compatible' },
  },
  comparison: {
    cpu: 'Your sample CPU meets minimum, but is below the recommended bar.',
    gpu: 'Your sample GPU meets minimum, but is below the recommended bar.',
    ram: 'Your sample RAM meets or exceeds the recommended target.',
    storage: 'Enough free space.',
    os: 'Your OS is fully supported.',
  },
};

/* ---------- PC presets ---------- */
const PRESETS = {
  'main-rig': {
    label: 'My Main Rig',
    cpu: 'intel-i5-12400f',
    gpu: 'rtx-3060',
    ram: '16',
    os: 'windows-11',
    storage: '500',
  },
  'laptop': {
    label: 'My Laptop',
    cpu: 'ryzen-5-5600x',
    gpu: 'gtx-1660-super',
    ram: '8',
    os: 'windows-10',
    storage: '256',
  },
  'stream-pc': {
    label: 'Streaming PC',
    cpu: 'intel-i7-12700k',
    gpu: 'rtx-4070',
    ram: '32',
    os: 'windows-11',
    storage: '1000',
  },
};

/* ============================================================
   INIT
   ============================================================ */
export function initChecker() {
  const root = document.querySelector('[data-checker-root]');
  if (!root) return;

  const gamePicker = root.querySelector('[data-game-picker]');
  const gameTrigger = root.querySelector('[data-game-trigger]');
  const gameMenu = root.querySelector('[data-game-menu]');
  const gameSearch = root.querySelector('[data-game-search]');
  const gameList = root.querySelector('[data-game-list]');
  const gameThumb = root.querySelector('[data-game-thumb]');
  const gameTitle = root.querySelector('[data-game-title]');
  const gameSub = root.querySelector('[data-game-sub]');

  const pcForm = root.querySelector('[data-pc-form]');
  const cpuSelect = pcForm.querySelector('[name="cpu"]');
  const gpuSelect = pcForm.querySelector('[name="gpu"]');
  const cpuStatus = root.querySelector('[data-cpu-status]');
  const gpuStatus = root.querySelector('[data-gpu-status]');
  const checkBtn = root.querySelector('[data-check-btn]');
  const presetBtns = [...root.querySelectorAll('[data-preset]')];

  const resultPanel = root.querySelector('[data-result]');
  const states = {
    idle: resultPanel.querySelector('.result__state--idle'),
    loading: resultPanel.querySelector('.result__state--loading'),
    result: resultPanel.querySelector('.result__state--result'),
  };

  const compareBody = root.querySelector('[data-compare-body]');
  const comparePlaceholder = root.querySelector('[data-compare-placeholder]');
  const suggestions = root.querySelector('[data-suggestions]');

  let selectedGame = null;
  let activePreset = null;

  const populateHardwareSelect = (select, items, placeholder) => {
    select.replaceChildren(new Option(placeholder, ''));

    const groups = new Map();
    items.forEach((item) => {
      const manufacturer = item.manufacturer || 'Other';
      if (!groups.has(manufacturer)) {
        const group = document.createElement('optgroup');
        group.label = manufacturer;
        groups.set(manufacturer, group);
        select.add(group);
      }

      groups.get(manufacturer).append(new Option(item.name, item.slug));
    });

    select.disabled = items.length === 0;
  };

  const loadHardwareSelects = async () => {
    const requests = [
      [cpuSelect, cpuStatus, '/api/hardware/cpus', 'processors', 'processor'],
      [gpuSelect, gpuStatus, '/api/hardware/gpus', 'graphics cards', 'graphics card'],
    ];

    await Promise.all(requests.map(async ([select, status, endpoint, label, singular]) => {
      try {
        const items = await fetchHardwareCatalog(endpoint);
        populateHardwareSelect(select, items, items.length ? `Choose your ${singular}…` : `No ${label} available`);
        status.textContent = `${items.length.toLocaleString()} ${label} available.`;
      } catch (error) {
        console.error(error);
        select.replaceChildren(new Option(`Unable to load ${label}`, ''));
        select.disabled = true;
        status.textContent = `Failed to load ${label}. Please try again later.`;
      }
    }));
  };

  loadHardwareSelects();

  /* ==========================================================
     GAME PICKER
     ========================================================== */
  const renderGameList = (filter = '') => {
    const q = filter.trim().toLowerCase();
    const matches = GAMES.filter((g) =>
      !q || g.title.toLowerCase().includes(q) || g.genre.toLowerCase().includes(q)
    );

    gameList.innerHTML = '';

    if (!matches.length) {
      const empty = document.createElement('div');
      empty.className = 'game-picker__empty';
      empty.textContent = 'No games match that search.';
      gameList.appendChild(empty);
      return;
    }

    matches.forEach((g) => {
      const isSel = selectedGame && selectedGame.slug === g.slug;
      const opt = document.createElement('button');
      opt.type = 'button';
      opt.className = 'game-picker__opt';
      opt.setAttribute('role', 'option');
      opt.setAttribute('aria-selected', String(!!isSel));
      opt.dataset.slug = g.slug;
      opt.innerHTML = `
        <span class="game-picker__opt-thumb" style="background: linear-gradient(160deg, ${g.a}, ${g.b});" aria-hidden="true"></span>
        <span class="game-picker__opt-body">
          <span class="game-picker__opt-title">${escapeHtml(g.title)}</span>
          <span class="game-picker__opt-meta">${escapeHtml(g.genre)} · ${g.year}</span>
        </span>
      `;
      opt.addEventListener('click', () => {
        selectGame(g);
        closePicker();
      });
      gameList.appendChild(opt);
    });
  };

  const openPicker = () => {
    gamePicker.classList.add('is-open');
    gameTrigger.setAttribute('aria-expanded', 'true');
    if (gameSearch) {
      gameSearch.value = '';
      renderGameList('');
      gameSearch.focus();
    }
  };

  const closePicker = () => {
    gamePicker.classList.remove('is-open');
    gameTrigger.setAttribute('aria-expanded', 'false');
  };

  const selectGame = (g) => {
    selectedGame = g;
    gameThumb.classList.add('game-picker__thumb--filled');
    gameThumb.style.background = `linear-gradient(160deg, ${g.a}, ${g.b})`;
    gameThumb.textContent = '';
    gameTitle.textContent = g.title;
    gameSub.textContent = `${g.genre} · ${g.year} · ★ ${g.score}`;
    clearFieldError(pcForm.querySelector('[data-field="game"]'));
    updateCheckBtn();
    renderSuggestions(g);
    renderComparisonPlaceholder();
  };

  if (gameTrigger) {
    gameTrigger.addEventListener('click', (e) => {
      e.stopPropagation();
      gamePicker.classList.contains('is-open') ? closePicker() : openPicker();
    });
  }

  if (gameSearch) {
    gameSearch.addEventListener('input', (e) => renderGameList(e.target.value));
    gameSearch.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closePicker();
    });
  }

  document.addEventListener('click', (e) => {
    if (gamePicker && !gamePicker.contains(e.target)) closePicker();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closePicker();
  });

  /* ==========================================================
     PRESETS
     ========================================================== */
  const applyPreset = (key) => {
    const preset = PRESETS[key];
    if (!preset) return;
    activePreset = key;
    presetBtns.forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.preset === key)));
    setField('cpu', preset.cpu);
    setField('gpu', preset.gpu);
    setField('ram', preset.ram);
    setField('os', preset.os);
    setField('storage', preset.storage);
    updateCheckBtn();
  };

  presetBtns.forEach((b) => b.addEventListener('click', () => applyPreset(b.dataset.preset)));

  // Manual field edit cancels preset highlight
  pcForm.querySelectorAll('select').forEach((sel) => {
    sel.addEventListener('change', () => {
      activePreset = null;
      presetBtns.forEach((b) => b.setAttribute('aria-pressed', 'false'));
      updateCheckBtn();
    });
  });

  const setField = (name, value) => {
    const sel = pcForm.querySelector(`[name="${name}"]`);
    if (sel) sel.value = value;
    clearFieldError(sel?.closest('.pc-field'));
  };

  const clearFieldError = (field) => {
    if (field) field.classList.remove('has-error');
  };

  const updateCheckBtn = () => {
    if (!checkBtn) return;
    // We intentionally keep the button enabled unless fields are empty,
    // so the only "validation" that gates submit is real emptiness.
    const filled = getFormValues();
    const ready = selectedGame && filled.cpu && filled.gpu && filled.ram && filled.os && filled.storage;
    checkBtn.disabled = !ready;
  };

  const getFormValues = () => {
    const val = (name) => pcForm.querySelector(`[name="${name}"]`)?.value || '';
    return {
      cpu: val('cpu'),
      gpu: val('gpu'),
      ram: val('ram'),
      os: val('os'),
      storage: val('storage'),
    };
  };

  /* ==========================================================
     RESULT STATE MACHINE
     ========================================================== */
  const setState = (name) => {
    Object.entries(states).forEach(([k, el]) => el.classList.toggle('is-active', k === name));
  };

  const runCheck = () => {
    // Validate emptiness (visual only)
    let valid = true;
    if (!selectedGame) {
      const field = pcForm.querySelector('[data-field="game"]');
      if (field) field.classList.add('has-error');
      valid = false;
    }
    const vals = getFormValues();
    ['cpu', 'gpu', 'ram', 'os', 'storage'].forEach((key) => {
      const sel = pcForm.querySelector(`[name="${key}"]`);
      if (!sel) return;
      const field = sel.closest('.pc-field');
      if (!vals[key]) {
        field.classList.add('has-error');
        valid = false;
      } else {
        field.classList.remove('has-error');
      }
    });

    if (!valid) {
      window.showToast?.('Please select a game and fill in all fields.', 'warning');
      return;
    }

    // Visual-only fake check sequence
    setState('loading');
    resetLoadingSteps();
    resultPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });

    const steps = [...resultPanel.querySelectorAll('.result__step')];
    let i = 0;
    const stepInterval = setInterval(() => {
      if (i > 0) steps[i - 1].classList.replace('is-active', 'is-done');
      if (i < steps.length) steps[i].classList.add('is-active');
      i++;
      if (i > steps.length) clearInterval(stepInterval);
    }, 380);

    setTimeout(() => {
      clearInterval(stepInterval);
      steps.forEach((s) => { s.classList.remove('is-active'); s.classList.add('is-done'); });
      renderResult();
      setState('result');
    }, 1700);
  };

  const resetLoadingSteps = () => {
    resultPanel.querySelectorAll('.result__step').forEach((s) => {
      s.classList.remove('is-active', 'is-done');
    });
  };

  /* ==========================================================
     RENDER RESULT (mock)
     ========================================================== */
  const renderResult = () => {
    const mock = MOCK_RESULTS[selectedGame.slug] || DEFAULT_RESULT;
    const verdictEl = resultPanel.querySelector('[data-verdict]');
    verdictEl.classList.remove('is-playable', 'is-fail');
    if (mock.verdict === 'playable') verdictEl.classList.add('is-playable');
    if (mock.verdict === 'not-recommended') verdictEl.classList.add('is-fail');

    resultPanel.querySelector('[data-verdict-title]').textContent = mock.headline;
    resultPanel.querySelector('[data-verdict-sub]').textContent = mock.subtitle;
    resultPanel.querySelector('[data-verdict-game]').textContent = selectedGame.title;

    const fill = resultPanel.querySelector('[data-percent-fill]');
    const value = resultPanel.querySelector('[data-percent-value]');
    fill.style.width = '0%';
    value.textContent = '0%';
    requestAnimationFrame(() => {
      fill.style.width = mock.percent + '%';
      value.textContent = mock.percent + '%';
    });

    // Component list
    const comps = resultPanel.querySelector('[data-components]');
    const rows = [
      { key: 'cpu', label: 'CPU', value: labelFor('cpu', getFormValues().cpu) },
      { key: 'gpu', label: 'GPU', value: labelFor('gpu', getFormValues().gpu) },
      { key: 'ram', label: 'RAM', value: labelFor('ram', getFormValues().ram) },
      { key: 'storage', label: 'Storage', value: labelFor('storage', getFormValues().storage) },
      { key: 'os', label: 'Operating system', value: labelFor('os', getFormValues().os) },
    ];
    comps.innerHTML = rows.map((r) => {
      const c = mock.components[r.key];
      return `
        <div class="result__comp">
          <div class="result__comp-icon" aria-hidden="true">${iconFor(r.key)}</div>
          <div class="result__comp-body">
            <div class="result__comp-label">${r.label}</div>
            <div class="result__comp-value">${escapeHtml(r.value || '—')}</div>
          </div>
          <div class="result__comp-status">${statusBadge(c.status, c.label)}</div>
        </div>
      `;
    }).join('');

    renderComparison(mock);

    // Hide the compare placeholder while a result exists
    if (comparePlaceholder) comparePlaceholder.hidden = true;
  };

  /* ==========================================================
     COMPARISON TABLE
     ========================================================== */
  const renderComparisonPlaceholder = () => {
    if (!compareBody) return;
    compareBody.innerHTML = '';
    if (comparePlaceholder) comparePlaceholder.hidden = false;
  };

  const renderComparison = (mock) => {
    if (!compareBody) return;
    const vals = getFormValues();
    const rows = [
      {
        key: 'cpu', label: 'CPU', your: labelFor('cpu', vals.cpu),
        min: 'Intel i5-8400 / Ryzen 3 3300X',
        rec: 'Intel i7-8700K / Ryzen 5 3600X',
      },
      {
        key: 'gpu', label: 'GPU', your: labelFor('gpu', vals.gpu),
        min: 'GTX 1060 3GB / RX 580 4GB',
        rec: 'GTX 1070 8GB / RX VEGA 56 8GB',
      },
      {
        key: 'ram', label: 'RAM', your: labelFor('ram', vals.ram),
        min: '12 GB', rec: '16 GB',
      },
      {
        key: 'storage', label: 'Storage', your: labelFor('storage', vals.storage),
        min: '60 GB', rec: '60 GB SSD',
      },
      {
        key: 'os', label: 'Operating system', your: labelFor('os', vals.os),
        min: 'Windows 10 64-bit', rec: 'Windows 11 64-bit',
      },
    ];

    compareBody.innerHTML = rows.map((r, i) => {
      const c = mock.components[r.key];
      return `
        <tr class="compare__row">
          <td>${r.label}</td>
          <td>
            <div class="compare__component-head">
              <span>${escapeHtml(r.your || '—')}</span>
              ${statusDot(c.status)}
            </div>
            <button type="button" class="compare__detail-toggle" data-detail-toggle="detail-${i}" aria-expanded="false" aria-controls="detail-${i}">
              Detail
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
            </button>
          </td>
          <td>${escapeHtml(r.min)}</td>
          <td>${escapeHtml(r.rec)}</td>
        </tr>
        <tr class="compare__detail-row">
          <td colspan="4">
            <div class="compare__detail" id="detail-${i}">${escapeHtml(mock.comparison[r.key])}</div>
          </td>
        </tr>
      `;
    }).join('');

    // Rebind detail toggles
    compareBody.querySelectorAll('[data-detail-toggle]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const panel = document.getElementById(btn.dataset.detailToggle);
        if (!panel) return;
        const open = panel.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', String(open));
      });
    });
  };

  /* ==========================================================
     SUGGESTIONS
     ========================================================== */
  const renderSuggestions = (game) => {
    if (!suggestions) return;
    const others = GAMES.filter((g) => g.slug !== game.slug).slice(0, 4);
    suggestions.innerHTML = others.map((g) => `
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
        <div class="game-card__footer">
          <span class="badge badge--neutral">View</span>
          <a href="/games/${g.slug}" class="text-accent" style="font-weight:600;font-size:12px;">Open →</a>
        </div>
      </article>
    `).join('');
  };

  /* ==========================================================
     HELPERS
     ========================================================== */
  const LABELS = {
    cpu: {
      'ryzen-5-5600x': 'AMD Ryzen 5 5600X',
      'ryzen-9-6900hx': 'AMD Ryzen 9 6900HX',
      'intel-i5-12400f': 'Intel Core i5-12400F',
      'intel-i7-12700k': 'Intel Core i7-12700K',
      'intel-i9-13900k': 'Intel Core i9-13900K',
    },
    gpu: {
      'gtx-1660-super': 'NVIDIA GeForce GTX 1660 Super',
      'rtx-3060': 'NVIDIA GeForce RTX 3060',
      'rtx-4060': 'NVIDIA GeForce RTX 4060',
      'rtx-4070': 'NVIDIA GeForce RTX 4070',
      'rx-6700-xt': 'AMD Radeon RX 6700 XT',
    },
    ram: { '8': '8 GB', '12': '12 GB', '16': '16 GB', '32': '32 GB', '64': '64 GB' },
    os: {
      'windows-10': 'Windows 10 (64-bit)',
      'windows-11': 'Windows 11 (64-bit)',
      'linux': 'Linux (Proton)',
    },
    storage: {
      '128': '128 GB SSD', '256': '256 GB SSD', '500': '500 GB SSD',
      '1000': '1 TB SSD', '2000': '2 TB SSD',
    },
  };

  const labelFor = (key, val) => {
    const select = pcForm.querySelector(`[name="${key}"]`);
    return select?.selectedOptions[0]?.textContent || LABELS[key]?.[val] || '—';
  };

  const statusBadge = (status, text) => {
    const cls = status === 'pass' ? 'badge--success'
      : status === 'warn' ? 'badge--warning'
      : status === 'fail' ? 'badge--danger'
      : 'badge--neutral';
    return `<span class="badge ${cls}"><span class="badge__dot"></span>${escapeHtml(text)}</span>`;
  };

  const statusDot = (status) => {
    const map = { pass: 'badge--success', warn: 'badge--warning', fail: 'badge--danger' };
    const cls = map[status] || 'badge--neutral';
    return `<span class="badge ${cls}" style="padding:2px 8px;font-size:10px;"><span class="badge__dot"></span>${status}</span>`;
  };

  const iconFor = (key) => {
    const icons = {
      cpu: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M9 9h6v6H9z"/></svg>`,
      gpu: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 10h2M6 14h6"/></svg>`,
      ram: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="8" width="20" height="8" rx="2"/><path d="M6 8v8M12 8v8M18 8v8"/></svg>`,
      storage: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="6" rx="8" ry="3"/><path d="M4 6v12c0 1.66 3.58 3 8 3s8-1.34 8-3V6"/></svg>`,
      os: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M8 22h8M12 18v4"/></svg>`,
    };
    return icons[key] || '';
  };

  const escapeHtml = (str) => String(str).replace(/[&<>"']/g, (c) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
  }[c]));

  /* ==========================================================
     EVENTS
     ========================================================== */
  if (checkBtn) checkBtn.addEventListener('click', runCheck);

  const resetBtn = resultPanel.querySelector('[data-result-reset]');
  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      setState('idle');
      renderComparisonPlaceholder();
    });
  }

  /* ==========================================================
     INITIAL STATE
     ========================================================== */
  renderGameList('');
  updateCheckBtn();
  setState('idle');
  renderComparisonPlaceholder();
}