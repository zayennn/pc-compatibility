<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Foundation Preview — RigMatch.gg</title>
    <link rel="stylesheet" href="/css/base.css" />
    <link rel="stylesheet" href="/css/layout.css" />
    <link rel="stylesheet" href="/css/components.css" />
    <link rel="stylesheet" href="/css/responsive.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>

<body>
    <!-- Paste navbar.html markup here -->
    <header class="site-header">
        <div class="container">
            <div class="site-header__inner">
                <a href="/" class="site-brand">
                    <span class="site-brand__mark" aria-hidden="true">PC</span>
                    <span class="site-brand__name">RigMatch<em>.gg</em></span>
                </a>
                <nav class="site-nav" aria-label="Primary">
                    <a href="#" class="site-nav__link" aria-current="page">Home</a>
                    <a href="#" class="site-nav__link">Games</a>
                    <a href="#" class="site-nav__link">Checker</a>
                    <a href="#" class="site-nav__link">Compare</a>
                    <a href="#" class="site-nav__link">About</a>
                </nav>
                <div class="site-header__actions">
                    <div class="site-header__search">
                        <div class="search-bar">
                            <div class="search-bar__input-wrap">
                                <svg class="search-bar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>
                                <input type="search" class="search-bar__input" placeholder="Search games…"
                                    aria-label="Search games" autocomplete="off" />
                                <span class="search-bar__shortcut" aria-hidden="true">/</span>
                            </div>
                            <div class="search-bar__results" role="listbox"></div>
                        </div>
                    </div>
                    <a href="#" class="btn btn--ghost btn--sm">Sign in</a>
                    <a href="#" class="btn btn--primary btn--sm">Create account</a>
                    <button class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false">
                        <span class="nav-toggle__bar" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="page">
        <div class="container">
            <header class="page__header">
                <span class="page__eyebrow">Foundation check</span>
                <h1 class="page__title">Design system & components</h1>
                <p class="page__lede">Verify tokens, buttons, badges, cards, forms, and JS behavior before building real
                    pages.</p>
            </header>

            <section class="section">
                <div class="section__head">
                    <h2 class="section__title">Buttons</h2>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                    <button class="btn btn--primary">Primary</button>
                    <button class="btn btn--secondary">Secondary</button>
                    <button class="btn btn--outline">Outline</button>
                    <button class="btn btn--ghost">Ghost</button>
                    <button class="btn btn--primary btn--lg">Large primary</button>
                    <button class="btn btn--secondary btn--sm">Small</button>
                </div>
            </section>

            <section class="section">
                <div class="section__head">
                    <h2 class="section__title">Badges</h2>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    <span class="badge badge--accent">Accent</span>
                    <span class="badge badge--neutral">Neutral</span>
                    <span class="badge badge--success"><span class="badge__dot"></span>Runs great</span>
                    <span class="badge badge--warning"><span class="badge__dot"></span>Marginal</span>
                    <span class="badge badge--danger"><span class="badge__dot"></span>Too heavy</span>
                    <span class="badge badge--info">Info</span>
                </div>
            </section>

            <section class="section" data-filter-root>
                <div class="section__head">
                    <div>
                        <h2 class="section__title">Game cards + filters</h2>
                        <p class="section__subtitle"><span data-result-count>4</span> games shown</p>
                    </div>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <button class="btn btn--secondary btn--sm" data-filter="all" aria-pressed="true">All</button>
                        <button class="btn btn--secondary btn--sm" data-filter="RPG"
                            aria-pressed="false">RPG</button>
                        <button class="btn btn--secondary btn--sm" data-filter="Shooter"
                            aria-pressed="false">Shooter</button>
                        <select class="select" data-sort style="width:auto;height:34px;">
                            <option value="">Sort</option>
                            <option value="title">Title A–Z</option>
                            <option value="year-desc">Newest</option>
                            <option value="year-asc">Oldest</option>
                        </select>
                    </div>
                </div>

                <div data-grid
                    style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:20px;">
                    <article class="game-card" data-game data-title="Elden Ring" data-year="2022" data-score="96"
                        data-genres="RPG,Action">
                        <div class="game-card__media">
                            <span class="game-card__score">96</span>
                            <div class="game-card__cover"
                                style="background:linear-gradient(135deg,#2d1b1b,#5a3a1a);width:100%;height:100%;">
                            </div>
                        </div>
                        <div class="game-card__body">
                            <h3 class="game-card__title">Elden Ring</h3>
                            <p class="game-card__meta"><span>Action RPG</span><span
                                    class="dot"></span><span>2022</span></p>
                        </div>
                        <div class="game-card__footer"><span>Requirements</span><a href="#" class="text-accent"
                                style="font-weight:600;">View →</a></div>
                    </article>

                    <article class="game-card" data-game data-title="Cyberpunk 2077" data-year="2020"
                        data-score="86" data-genres="RPG,Shooter">
                        <div class="game-card__media">
                            <span class="game-card__score">86</span>
                            <div class="game-card__cover"
                                style="background:linear-gradient(135deg,#1a1f2d,#3a1a5a);width:100%;height:100%;">
                            </div>
                        </div>
                        <div class="game-card__body">
                            <h3 class="game-card__title">Cyberpunk 2077</h3>
                            <p class="game-card__meta"><span>Action RPG</span><span
                                    class="dot"></span><span>2020</span></p>
                        </div>
                        <div class="game-card__footer"><span>Requirements</span><a href="#" class="text-accent"
                                style="font-weight:600;">View →</a></div>
                    </article>

                    <article class="game-card" data-game data-title="Baldur's Gate 3" data-year="2023"
                        data-score="96" data-genres="RPG">
                        <div class="game-card__media">
                            <span class="game-card__score">96</span>
                            <div class="game-card__cover"
                                style="background:linear-gradient(135deg,#1a2d1a,#3a5a1a);width:100%;height:100%;">
                            </div>
                        </div>
                        <div class="game-card__body">
                            <h3 class="game-card__title">Baldur's Gate 3</h3>
                            <p class="game-card__meta"><span>RPG</span><span class="dot"></span><span>2023</span>
                            </p>
                        </div>
                        <div class="game-card__footer"><span>Requirements</span><a href="#" class="text-accent"
                                style="font-weight:600;">View →</a></div>
                    </article>

                    <article class="game-card" data-game data-title="Halo Infinite" data-year="2021" data-score="87"
                        data-genres="Shooter">
                        <div class="game-card__media">
                            <span class="game-card__score">87</span>
                            <div class="game-card__cover"
                                style="background:linear-gradient(135deg,#1a2d2d,#1a5a5a);width:100%;height:100%;">
                            </div>
                        </div>
                        <div class="game-card__body">
                            <h3 class="game-card__title">Halo Infinite</h3>
                            <p class="game-card__meta"><span>Shooter</span><span
                                    class="dot"></span><span>2021</span></p>
                        </div>
                        <div class="game-card__footer"><span>Requirements</span><a href="#" class="text-accent"
                                style="font-weight:600;">View →</a></div>
                    </article>
                </div>
                <div data-empty-state hidden class="empty">
                    <p class="empty__title">No games match this filter</p>
                </div>
            </section>

            <section class="section">
                <div class="section__head">
                    <h2 class="section__title">Spec cards</h2>
                </div>
                <div style="display:grid;gap:12px;max-width:640px;">
                    <div class="spec-card">
                        <div class="spec-card__icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <rect x="4" y="4" width="16" height="16" rx="2" />
                                <path d="M9 9h6v6H9z" />
                            </svg>
                        </div>
                        <div class="spec-card__body">
                            <p class="spec-card__label">CPU</p>
                            <p class="spec-card__value">Intel Core i5-12400F</p>
                        </div>
                        <div class="spec-card__status"><span class="badge badge--success"><span
                                    class="badge__dot"></span>Good</span></div>
                    </div>
                    <div class="spec-card">
                        <div class="spec-card__icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <rect x="2" y="6" width="20" height="12" rx="2" />
                                <path d="M6 10h2M6 14h6" />
                            </svg>
                        </div>
                        <div class="spec-card__body">
                            <p class="spec-card__label">GPU</p>
                            <p class="spec-card__value">NVIDIA RTX 3060 Ti</p>
                        </div>
                        <div class="spec-card__status"><span class="badge badge--warning"><span
                                    class="badge__dot"></span>Marginal</span></div>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="section__head">
                    <h2 class="section__title">Form, dropdown, modal</h2>
                </div>
                <form data-validate style="max-width:400px;display:grid;gap:4px;">
                    <div class="field">
                        <label class="field__label" for="demo-email">Email</label>
                        <input class="input" id="demo-email" type="email" placeholder="you@example.com"
                            required />
                        <span class="field__error">Please enter a valid email address.</span>
                    </div>
                    <div class="field">
                        <label class="field__label" for="demo-pw">Password</label>
                        <div class="input-group">
                            <input class="input" id="demo-pw" type="password" placeholder="••••••••"
                                data-pw-strength="#demo-meter" />
                            <button class="input-group__toggle" type="button" aria-label="Show password">👁</button>
                        </div>
                        <div class="pw-strength" id="demo-meter" data-strength="0">
                            <span class="pw-strength__seg"></span>
                            <span class="pw-strength__seg"></span>
                            <span class="pw-strength__seg"></span>
                            <span class="pw-strength__seg"></span>
                        </div>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <button type="submit" class="btn btn--primary">Submit (visual only)</button>
                        <button type="button" class="btn btn--secondary" data-modal-open="demo-modal">Open
                            modal</button>
                    </div>
                </form>

                <div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                    <div class="dropdown">
                        <button class="dropdown__trigger">
                            Sort by
                            <svg class="dropdown__chevron" width="12" height="12" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="dropdown__menu">
                            <button class="dropdown__item">Title A–Z</button>
                            <button class="dropdown__item">Newest first</button>
                            <button class="dropdown__item">Highest rated</button>
                        </div>
                    </div>

                    <nav class="pagination" aria-label="Pagination" style="margin:0;">
                        <a class="pagination__link" href="#" aria-label="Previous">‹</a>
                        <a class="pagination__link" href="#" aria-current="page">1</a>
                        <a class="pagination__link" href="#">2</a>
                        <a class="pagination__link" href="#">3</a>
                        <span class="pagination__ellipsis">…</span>
                        <a class="pagination__link" href="#">12</a>
                        <a class="pagination__link" href="#" aria-label="Next">›</a>
                    </nav>
                </div>

                <div style="margin-top:20px;">
                    <div data-tabs>
                        <div class="tabs__list" role="tablist">
                            <button role="tab" class="tabs__tab" aria-selected="true">Minimum</button>
                            <button role="tab" class="tabs__tab" aria-selected="false">Recommended</button>
                        </div>
                        <div role="tabpanel" class="tabs__panel is-active">
                            <p class="text-muted">Minimum spec details (mock).</p>
                        </div>
                        <div role="tabpanel" class="tabs__panel">
                            <p class="text-muted">Recommended spec details (mock).</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Modal -->
    <div class="modal" id="demo-modal" aria-hidden="true" role="dialog" aria-labelledby="demo-modal-title">
        <div class="modal__backdrop" data-modal-close></div>
        <div class="modal__dialog">
            <div class="modal__header">
                <h2 class="modal__title" id="demo-modal-title">Demo modal</h2>
                <button class="modal__close" data-modal-close aria-label="Close">✕</button>
            </div>
            <div class="modal__body">
                <p class="text-muted">This modal is a pure frontend prototype. No data is sent anywhere.</p>
            </div>
            <div class="modal__footer">
                <button class="btn btn--ghost" data-modal-close>Cancel</button>
                <button class="btn btn--primary" data-modal-close>Got it</button>
            </div>
        </div>
    </div>

    <script type="module" src="/js/main.js"></script>
</body>

</html>