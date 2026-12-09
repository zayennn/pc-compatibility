{{-- resources/views/pages/home.blade.php --}}
@extends('layouts.app')

@section('title', 'RigMatch.gg — Can Your PC Handle It?')
@section('meta_description', 'Check whether your PC can run the games you want to play. Browse system requirements,
    compare your rig, and explore thousands of PC titles.')

@section('page_styles')
    <link rel="stylesheet" href="{{ asset('css/pages/home.css') }}" />
@endsection

{{-- Tell main.js this is the home page --}}
@push('body_attrs')
    data-page="home"
@endpush

@section('content')

    {{-- ============================================================
     SECTION 1 — HERO
     ============================================================ --}}
    <section class="hero">
        <div class="container hero__inner">

            <div class="hero__copy">
                <span class="hero__eyebrow">
                    <span class="hero__eyebrow-dot" aria-hidden="true"></span>
                    Compatibility, solved
                </span>

                <h1 class="hero__title">
                    Can Your PC <em>Handle It?</em>
                </h1>

                <p class="hero__lede">
                    Find out in seconds. Browse system requirements for thousands of PC games,
                    enter your specs once, and see exactly how your rig stacks up — <strong>before you buy</strong>.
                </p>

                <div class="hero__search">
                    <div class="search-bar">
                        <div class="search-bar__input-wrap">
                            <svg class="search-bar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                            <input type="search" class="search-bar__input"
                                placeholder="Search a game — try Elden Ring, Cyberpunk 2077…"
                                aria-label="Search a game to check compatibility" autocomplete="off" />
                        </div>
                        <div class="search-bar__results" role="listbox" aria-label="Game suggestions"></div>
                    </div>
                </div>

                <div class="hero__actions">
                    <a href="/checker" class="btn btn--primary btn--lg">
                        Check Your PC
                        <span class="btn__icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </span>
                    </a>
                    <a href="/games" class="btn btn--outline btn--lg">Explore Games</a>
                </div>

                <div class="hero__trust">
                    <div class="hero__stat">
                        <span class="hero__stat-value">18,400+</span>
                        <span class="hero__stat-label">Games indexed</span>
                    </div>
                    <div class="hero__stat">
                        <span class="hero__stat-value">Min + Rec</span>
                        <span class="hero__stat-label">Full spec coverage</span>
                    </div>
                    <div class="hero__stat">
                        <span class="hero__stat-value">30 sec</span>
                        <span class="hero__stat-label">Average check</span>
                    </div>
                </div>
            </div>

            <div class="hero__visual" aria-hidden="true">
                <div class="hero__cover hero__cover--a">
                    <span class="hero__cover-tag">RPG</span>
                    <div class="cover-art" style="background: linear-gradient(160deg, #3d2424, #140a0a);"></div>
                    <div class="hero__cover-meta">
                        <div class="hero__cover-title">Elden Ring</div>
                        <div class="hero__cover-status">Runs great</div>
                    </div>
                </div>

                <div class="hero__cover hero__cover--b">
                    <span class="hero__cover-tag">FPS</span>
                    <div class="cover-art" style="background: linear-gradient(160deg, #1f2d3a, #0a1418);"></div>
                    <div class="hero__cover-meta">
                        <div class="hero__cover-title">Cyberpunk 2077</div>
                        <div class="hero__cover-status">Marginal</div>
                    </div>
                </div>

                <div class="hero__cover hero__cover--c">
                    <span class="hero__cover-tag">Open World</span>
                    <div class="cover-art" style="background: linear-gradient(160deg, #2d2a1a, #14120a);"></div>
                    <div class="hero__cover-meta">
                        <div class="hero__cover-title">Red Dead Redemption 2</div>
                        <div class="hero__cover-status">Runs great</div>
                    </div>
                </div>
            </div>

        </div>
    </section>


    {{-- ============================================================
     SECTION 2 — FEATURED GAMES
     ============================================================ --}}
    <section class="featured">
        <div class="container">

            <div class="section__head" data-reveal>
                <div>
                    <h2 class="section__title">Featured games</h2>
                    <p class="section__subtitle">Popular titles with full minimum &amp; recommended specs.</p>
                </div>
                <div class="featured__controls">
                    <a href="/games" class="btn btn--secondary btn--sm">
                        View all games
                        <span class="btn__icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </span>
                    </a>
                </div>
            </div>

            <div class="featured__rail" role="list" data-reveal>

                {{-- Card 1 --}}
                <article class="game-card" role="listitem">
                    <a href="/games/elden-ring" class="game-card__media" aria-label="Elden Ring">
                        <div class="game-card__tags"><span class="badge badge--accent">RPG</span></div>
                        <span class="game-card__score">96</span>
                        <div class="game-card__cover" style="background: linear-gradient(160deg, #4a2a2a, #140808);">
                        </div>
                    </a>
                    <div class="game-card__body">
                        <h3 class="game-card__title"><a href="/games/elden-ring">Elden Ring</a></h3>
                        <p class="game-card__meta">
                            <span>Action RPG</span><span class="dot" aria-hidden="true"></span><span>2022</span>
                        </p>
                    </div>
                    <div class="game-card__req">
                        <span>Min GPU</span>
                        <span class="game-card__req-value">GTX 1060 3GB</span>
                    </div>
                    <div class="game-card__footer">
                        <span class="badge badge--success"><span class="badge__dot"></span>Runs great</span>
                        <a href="/games/elden-ring" class="text-accent" style="font-weight:600;">View →</a>
                    </div>
                </article>

                {{-- Card 2 --}}
                <article class="game-card" role="listitem">
                    <a href="/games/cyberpunk-2077" class="game-card__media" aria-label="Cyberpunk 2077">
                        <div class="game-card__tags"><span class="badge badge--accent">FPS</span></div>
                        <span class="game-card__score">86</span>
                        <div class="game-card__cover" style="background: linear-gradient(160deg, #2a2440, #0c0a18);">
                        </div>
                    </a>
                    <div class="game-card__body">
                        <h3 class="game-card__title"><a href="/games/cyberpunk-2077">Cyberpunk 2077</a></h3>
                        <p class="game-card__meta">
                            <span>Action RPG</span><span class="dot" aria-hidden="true"></span><span>2020</span>
                        </p>
                    </div>
                    <div class="game-card__req">
                        <span>Min GPU</span>
                        <span class="game-card__req-value">GTX 1060 6GB</span>
                    </div>
                    <div class="game-card__footer">
                        <span class="badge badge--warning"><span class="badge__dot"></span>Marginal</span>
                        <a href="/games/cyberpunk-2077" class="text-accent" style="font-weight:600;">View →</a>
                    </div>
                </article>

                {{-- Card 3 --}}
                <article class="game-card" role="listitem">
                    <a href="/games/baldurs-gate-3" class="game-card__media" aria-label="Baldur's Gate 3">
                        <div class="game-card__tags"><span class="badge badge--accent">RPG</span></div>
                        <span class="game-card__score">96</span>
                        <div class="game-card__cover" style="background: linear-gradient(160deg, #2a1f3a, #120a18);">
                        </div>
                    </a>
                    <div class="game-card__body">
                        <h3 class="game-card__title"><a href="/games/baldurs-gate-3">Baldur's Gate 3</a></h3>
                        <p class="game-card__meta">
                            <span>RPG</span><span class="dot" aria-hidden="true"></span><span>2023</span>
                        </p>
                    </div>
                    <div class="game-card__req">
                        <span>Min GPU</span>
                        <span class="game-card__req-value">GTX 970</span>
                    </div>
                    <div class="game-card__footer">
                        <span class="badge badge--success"><span class="badge__dot"></span>Runs great</span>
                        <a href="/games/baldurs-gate-3" class="text-accent" style="font-weight:600;">View →</a>
                    </div>
                </article>

                {{-- Card 4 --}}
                <article class="game-card" role="listitem">
                    <a href="/games/red-dead-redemption-2" class="game-card__media" aria-label="Red Dead Redemption 2">
                        <div class="game-card__tags"><span class="badge badge--accent">Open World</span></div>
                        <span class="game-card__score">97</span>
                        <div class="game-card__cover" style="background: linear-gradient(160deg, #3a2a1a, #140e08);">
                        </div>
                    </a>
                    <div class="game-card__body">
                        <h3 class="game-card__title"><a href="/games/red-dead-redemption-2">Red Dead Redemption 2</a></h3>
                        <p class="game-card__meta">
                            <span>Action Adventure</span><span class="dot" aria-hidden="true"></span><span>2018</span>
                        </p>
                    </div>
                    <div class="game-card__req">
                        <span>Min GPU</span>
                        <span class="game-card__req-value">GTX 770 2GB</span>
                    </div>
                    <div class="game-card__footer">
                        <span class="badge badge--success"><span class="badge__dot"></span>Runs great</span>
                        <a href="/games/red-dead-redemption-2" class="text-accent" style="font-weight:600;">View →</a>
                    </div>
                </article>

            </div>
        </div>
    </section>


    {{-- ============================================================
     SECTION 3 — HOW IT WORKS
     ============================================================ --}}
    <section class="how">
        <div class="container">

            <header class="how__head" data-reveal>
                <span class="page__eyebrow">How it works</span>
                <h2 class="page__title">From game page to verdict in three steps</h2>
                <p class="page__lede">No downloads, no installs, no sign-up. Just the answer you came for.</p>
            </header>

            <div class="how__steps">

                {{-- Step 1 --}}
                <article class="how__step" data-reveal>
                    <div class="how__visual how__visual--select" aria-hidden="true">
                        <div class="how-vis-grid">
                            <span></span><span></span><span></span>
                            <span></span><span class="is-selected"></span><span></span>
                        </div>
                    </div>
                    <span class="how__index">
                        <span class="how__index-num">01</span>
                        Select a game
                    </span>
                    <h3 class="how__title">Pick any title</h3>
                    <p class="how__desc">
                        Search from thousands of PC games, or browse by genre. Every listing ships with
                        full minimum and recommended system requirements.
                    </p>
                </article>

                {{-- Step 2 --}}
                <article class="how__step" data-reveal>
                    <div class="how__visual how__visual--enter" aria-hidden="true">
                        <div class="how-vis-specs">
                            <span></span><span></span><span></span><span></span>
                        </div>
                    </div>
                    <span class="how__index">
                        <span class="how__index-num">02</span>
                        Enter your specs
                    </span>
                    <h3 class="how__title">Tell us your rig</h3>
                    <p class="how__desc">
                        Add your CPU, GPU, RAM, and storage once. Your profile stays saved so every
                        future check is instant.
                    </p>
                </article>

                {{-- Step 3 --}}
                <article class="how__step" data-reveal>
                    <div class="how__visual how__visual--view" aria-hidden="true">
                        <div class="how-vis-verdict">
                            <span>CPU</span><span>GPU</span><span>RAM</span>
                        </div>
                    </div>
                    <span class="how__index">
                        <span class="how__index-num">03</span>
                        View the result
                    </span>
                    <h3 class="how__title">See the verdict</h3>
                    <p class="how__desc">
                        Get a clear, component-by-component breakdown of where your PC meets the bar,
                        and where it falls short.
                    </p>
                </article>

            </div>
        </div>
    </section>


    {{-- ============================================================
     SECTION 4 — COMPATIBILITY PREVIEW
     ============================================================ --}}
    <section class="preview">
        <div class="container preview__grid">

            <div class="preview__panel" data-reveal aria-label="Compatibility result preview">
                <div class="preview__panel-head">
                    <div class="preview__game">
                        <div class="preview__game-thumb" aria-hidden="true"></div>
                        <div>
                            <div class="preview__game-title">Elden Ring</div>
                            <div class="preview__game-meta">FromSoftware · 2022</div>
                        </div>
                    </div>
                    <span class="badge badge--success"><span class="badge__dot"></span>Compatible</span>
                </div>

                <div class="preview__verdict">
                    <div>
                        <div class="preview__verdict-label">Your rig</div>
                        <div class="preview__verdict-value">Great</div>
                    </div>
                    <div class="preview__verdict-scale" aria-hidden="true">
                        <span class="preview__verdict-seg is-warn"></span>
                        <span class="preview__verdict-seg is-active"></span>
                        <span class="preview__verdict-seg is-active"></span>
                    </div>
                </div>

                <div class="preview__rows">

                    <div class="preview__row">
                        <div class="preview__row-head">
                            <span class="preview__row-label">CPU</span>
                            <span class="preview__row-value">i5-12400F · Ryzen 5 3600X</span>
                        </div>
                        <div class="preview__bars">
                            <div class="preview__bar"><span class="preview__bar-fill preview__bar-fill--min"
                                    style="width:58%;"></span></div>
                            <div class="preview__bar"><span class="preview__bar-fill preview__bar-fill--rec"
                                    style="width:78%;"></span></div>
                            <div class="preview__bar preview__bar--you"><span
                                    class="preview__bar-fill preview__bar-fill--you" style="width:88%;"></span></div>
                        </div>
                    </div>

                    <div class="preview__row">
                        <div class="preview__row-head">
                            <span class="preview__row-label">GPU</span>
                            <span class="preview__row-value">GTX 1060 · RTX 2060</span>
                        </div>
                        <div class="preview__bars">
                            <div class="preview__bar"><span class="preview__bar-fill preview__bar-fill--min"
                                    style="width:52%;"></span></div>
                            <div class="preview__bar"><span class="preview__bar-fill preview__bar-fill--rec"
                                    style="width:72%;"></span></div>
                            <div class="preview__bar preview__bar--you"><span
                                    class="preview__bar-fill preview__bar-fill--you" style="width:82%;"></span></div>
                        </div>
                    </div>

                    <div class="preview__row">
                        <div class="preview__row-head">
                            <span class="preview__row-label">RAM</span>
                            <span class="preview__row-value">12 GB · 16 GB</span>
                        </div>
                        <div class="preview__bars">
                            <div class="preview__bar"><span class="preview__bar-fill preview__bar-fill--min"
                                    style="width:60%;"></span></div>
                            <div class="preview__bar"><span class="preview__bar-fill preview__bar-fill--rec"
                                    style="width:80%;"></span></div>
                            <div class="preview__bar preview__bar--you"><span
                                    class="preview__bar-fill preview__bar-fill--you" style="width:100%;"></span></div>
                        </div>
                    </div>

                    <div class="preview__row">
                        <div class="preview__row-head">
                            <span class="preview__row-label">Storage</span>
                            <span class="preview__row-value">60 GB HDD · 60 GB SSD</span>
                        </div>
                        <div class="preview__bars">
                            <div class="preview__bar"><span class="preview__bar-fill preview__bar-fill--min"
                                    style="width:40%;"></span></div>
                            <div class="preview__bar"><span class="preview__bar-fill preview__bar-fill--rec"
                                    style="width:88%;"></span></div>
                            <div class="preview__bar preview__bar--you"><span
                                    class="preview__bar-fill preview__bar-fill--you" style="width:95%;"></span></div>
                        </div>
                    </div>

                    <div class="preview__row">
                        <div class="preview__row-head">
                            <span class="preview__row-label">Operating system</span>
                            <span class="preview__row-value">Windows 10 · Windows 11</span>
                        </div>
                        <div class="preview__bars">
                            <div class="preview__bar"><span class="preview__bar-fill preview__bar-fill--min"
                                    style="width:70%;"></span></div>
                            <div class="preview__bar"><span class="preview__bar-fill preview__bar-fill--rec"
                                    style="width:90%;"></span></div>
                            <div class="preview__bar preview__bar--you"><span
                                    class="preview__bar-fill preview__bar-fill--you" style="width:100%;"></span></div>
                        </div>
                    </div>

                </div>

                <div class="preview__legend" aria-hidden="true">
                    <span class="preview__legend-item">
                        <span class="preview__legend-swatch preview__legend-swatch--min"></span> Minimum
                    </span>
                    <span class="preview__legend-item">
                        <span class="preview__legend-swatch preview__legend-swatch--rec"></span> Recommended
                    </span>
                    <span class="preview__legend-item">
                        <span class="preview__legend-swatch preview__legend-swatch--you"></span> Your PC
                    </span>
                </div>
            </div>

            <div class="preview__copy" data-reveal>
                <span class="page__eyebrow">Compatibility preview</span>
                <h2 class="preview__title">Every requirement, side-by-side with your rig.</h2>
                <p class="preview__lede">
                    Forget reading spec tables. See exactly where each component lands against minimum
                    and recommended bars — at a glance.
                </p>

                <ul class="preview__bullets">
                    <li class="preview__bullet">
                        <span class="preview__bullet-mark" aria-hidden="true">✓</span>
                        Component-by-component breakdown for CPU, GPU, RAM, storage, and OS.
                    </li>
                    <li class="preview__bullet">
                        <span class="preview__bullet-mark" aria-hidden="true">✓</span>
                        Minimum vs. recommended clearly separated, so you know what “playable” really means.
                    </li>
                    <li class="preview__bullet">
                        <span class="preview__bullet-mark" aria-hidden="true">✓</span>
                        One saved rig powers every future check across the entire catalog.
                    </li>
                </ul>

                <a href="/checker" class="btn btn--primary">
                    Try the checker
                    <span class="btn__icon" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </span>
                </a>
            </div>

        </div>
    </section>


    {{-- ============================================================
     SECTION 5 — EXPLORE GAMES (CATEGORIES)
     ============================================================ --}}
    <section class="categories">
        <div class="container">

            <div class="section__head" data-reveal>
                <div>
                    <h2 class="section__title">Explore by genre</h2>
                    <p class="section__subtitle">Jump into a category and filter by what your PC can actually run.</p>
                </div>
                <a href="/games" class="btn btn--ghost btn--sm">All genres →</a>
            </div>

            <div class="categories__grid" data-reveal>

                <a href="/games?genre=action" class="category-card category-card--action">
                    <div class="category-card__label">Action</div>
                    <h3 class="category-card__title">Action</h3>
                    <p class="category-card__desc">Fast, punchy, controller-friendly. Every genre that keeps your heart
                        rate up.</p>
                    <span class="category-card__arrow" aria-hidden="true">→</span>
                </a>

                <a href="/games?genre=rpg" class="category-card category-card--rpg">
                    <div class="category-card__label">RPG</div>
                    <h3 class="category-card__title">RPG</h3>
                    <p class="category-card__desc">Character builds, choice-driven stories, and hundred-hour campaigns.</p>
                    <span class="category-card__arrow" aria-hidden="true">→</span>
                </a>

                <a href="/games?genre=open-world" class="category-card category-card--openworld">
                    <div class="category-card__label">Open World</div>
                    <h3 class="category-card__title">Open World</h3>
                    <p class="category-card__desc">Sprawling maps, side quests for days, and vistas that love a good GPU.
                    </p>
                    <span class="category-card__arrow" aria-hidden="true">→</span>
                </a>

                <a href="/games?genre=racing" class="category-card category-card--racing">
                    <div class="category-card__label">Racing</div>
                    <h3 class="category-card__title">Racing</h3>
                    <p class="category-card__desc">Sim-grade physics or arcade thrills — high framerates strongly
                        preferred.</p>
                    <span class="category-card__arrow" aria-hidden="true">→</span>
                </a>

                <a href="/games?genre=fps" class="category-card category-card--fps">
                    <div class="category-card__label">FPS</div>
                    <h3 class="category-card__title">FPS</h3>
                    <p class="category-card__desc">Competitive, campaign, and everything in between. Every frame matters.
                    </p>
                    <span class="category-card__arrow" aria-hidden="true">→</span>
                </a>

                <a href="/games?genre=horror" class="category-card category-card--horror">
                    <div class="category-card__label">Horror</div>
                    <h3 class="category-card__title">Horror</h3>
                    <p class="category-card__desc">Atmosphere, tension, and lighting effects that push mid-range hardware.
                    </p>
                    <span class="category-card__arrow" aria-hidden="true">→</span>
                </a>

            </div>
        </div>
    </section>


    {{-- ============================================================
     SECTION 6 — WHY USE THIS PLATFORM
     ============================================================ --}}
    <section class="why">
        <div class="container">

            <div class="section__head" data-reveal>
                <div>
                    <h2 class="section__title">Why use RigMatch</h2>
                    <p class="section__subtitle">Built for players who want answers, not spec-sheet archaeology.</p>
                </div>
            </div>

            <div class="why__grid" data-reveal>

                <article class="why__card">
                    <div class="why__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M14 3h7v7M21 3l-9 9M10 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5" />
                        </svg>
                    </div>
                    <h3 class="why__title">Understand requirements</h3>
                    <p class="why__desc">Clear minimum and recommended specs on every game, translated into plain terms.
                    </p>
                </article>

                <article class="why__card">
                    <div class="why__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                    <h3 class="why__title">Discover compatible games</h3>
                    <p class="why__desc">Filter the catalog to only show titles your current rig can comfortably handle.
                    </p>
                </article>

                <article class="why__card">
                    <div class="why__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M3 12h4l3-9 4 18 3-9h4" />
                        </svg>
                    </div>
                    <h3 class="why__title">Compare PC specs</h3>
                    <p class="why__desc">Put your build head-to-head with a game’s requirements — or with another player’s
                        rig.</p>
                </article>

                <article class="why__card">
                    <div class="why__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="2" y="4" width="20" height="14" rx="2" />
                            <path d="M8 22h8M12 18v4" />
                        </svg>
                    </div>
                    <h3 class="why__title">Detailed hardware info</h3>
                    <p class="why__desc">In-depth pages on CPUs, GPUs, and gaming hardware — specs, benchmarks, and
                        real-world context.</p>
                </article>

            </div>
        </div>
    </section>


    {{-- ============================================================
     SECTION 7 — FINAL CTA
     ============================================================ --}}
    <section class="final-cta">
        <div class="container">
            <div class="final-cta__inner" data-reveal>

                <div class="final-cta__copy">
                    <span class="page__eyebrow">Ready when you are</span>
                    <h2 class="final-cta__title">Find out what your PC can actually run.</h2>
                    <p class="final-cta__lede">
                        No sign-up required. Add your specs once, check any game in the catalog, and get
                        a clear answer in seconds.
                    </p>
                    <div class="final-cta__actions">
                        <a href="/checker" class="btn btn--primary btn--lg">
                            Check Your PC
                            <span class="btn__icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </span>
                        </a>
                        <a href="/games" class="btn btn--outline btn--lg">Browse games</a>
                    </div>
                </div>

                <div class="final-cta__visual" aria-hidden="true">
                    <div class="final-cta__ring"></div>
                    <div class="final-cta__ring"></div>
                    <div class="final-cta__badge">✓</div>
                </div>

            </div>
        </div>
    </section>

@endsection