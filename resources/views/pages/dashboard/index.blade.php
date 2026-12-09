@extends('layouts.dashboard')

@section('title', 'Dashboard — RigMatch.gg')
@section('breadcrumb', 'Overview')
@section('page_title', 'Welcome back, Player One')
@section('page_subtitle', 'Here is what is happening with your rig and your saved games.')

@section('dashboard_header_actions')
    <a href="/can-i-run-it" class="btn btn--primary btn--sm">
        New compatibility check
        <span class="btn__icon" aria-hidden="true">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
        </span>
    </a>
@endsection

@section('content')

    {{-- WELCOME --}}
    <div class="dash-welcome">
        <div>
            <div class="dash-welcome__title">Your rig, at a glance.</div>
            <p class="dash-welcome__desc">
                You have performed <strong>12 compatibility checks</strong> this week. Your saved rig
                meets the recommended spec of <strong>86%</strong> of the games you've checked.
            </p>
        </div>
        <div class="dash-welcome__actions">
            <a href="{{ route('dashboard.my-pc') }}" class="btn btn--secondary btn--sm">Edit my PC</a>
            <a href="{{ route('dashboard.saved-games') }}" class="btn btn--primary btn--sm">Saved games</a>
        </div>
    </div>

    {{-- STAT CARDS --}}
    <div class="dash-grid dash-grid--4" style="margin-bottom: var(--space-5);">
        <div class="d-stat">
            <span class="d-stat__label">Total checks</span>
            <span class="d-stat__value">248</span>
            <span class="d-stat__delta">+12 this week</span>
        </div>
        <div class="d-stat">
            <span class="d-stat__label">Saved games</span>
            <span class="d-stat__value">42</span>
            <span class="d-stat__delta d-stat__delta--muted">+3 this week</span>
        </div>
        <div class="d-stat">
            <span class="d-stat__label">Compatible</span>
            <span class="d-stat__value">36</span>
            <span class="d-stat__delta">86% of your library</span>
        </div>
        <div class="d-stat">
            <span class="d-stat__label">Playable</span>
            <span class="d-stat__value">6</span>
            <span class="d-stat__delta d-stat__delta--muted">May need settings tweaks</span>
        </div>
    </div>

    <div class="dash-grid dash-grid--2">

        {{-- RECENT ACTIVITY --}}
        <div class="d-card">
            <div class="d-card__head">
                <div>
                    <div class="d-card__title">Recent activity</div>
                    <div class="d-card__sub">Your most recent checks</div>
                </div>
                <a href="{{ route('dashboard.history') }}" class="btn btn--ghost btn--sm">View all →</a>
            </div>
            <div class="d-list">
                <a class="d-row" href="#">
                    <span class="d-row__thumb" style="background: linear-gradient(160deg, #3d2424, #140808);"></span>
                    <div class="d-row__body">
                        <div class="d-row__title">Elden Ring</div>
                        <div class="d-row__meta">Checked 2 hours ago · ★ 96</div>
                    </div>
                    <div class="d-row__end">
                        <span class="badge badge--success"><span class="badge__dot"></span>Runs great</span>
                    </div>
                </a>
                <a class="d-row" href="#">
                    <span class="d-row__thumb" style="background: linear-gradient(160deg, #2a2440, #0c0a18);"></span>
                    <div class="d-row__body">
                        <div class="d-row__title">Cyberpunk 2077</div>
                        <div class="d-row__meta">Checked yesterday · ★ 86</div>
                    </div>
                    <div class="d-row__end">
                        <span class="badge badge--warning"><span class="badge__dot"></span>Playable</span>
                    </div>
                </a>
                <a class="d-row" href="#">
                    <span class="d-row__thumb" style="background: linear-gradient(160deg, #2a1f3a, #120a18);"></span>
                    <div class="d-row__body">
                        <div class="d-row__title">Baldur's Gate 3</div>
                        <div class="d-row__meta">Checked 2 days ago · ★ 96</div>
                    </div>
                    <div class="d-row__end">
                        <span class="badge badge--success"><span class="badge__dot"></span>Runs great</span>
                    </div>
                </a>
                <a class="d-row" href="#">
                    <span class="d-row__thumb" style="background: linear-gradient(160deg, #1a1a2a, #0a0a12);"></span>
                    <div class="d-row__body">
                        <div class="d-row__title">Alan Wake 2</div>
                        <div class="d-row__meta">Checked 3 days ago · ★ 89</div>
                    </div>
                    <div class="d-row__end">
                        <span class="badge badge--danger"><span class="badge__dot"></span>Not recommended</span>
                    </div>
                </a>
            </div>
        </div>

        {{-- RECENTLY CHECKED --}}
        <div class="d-card">
            <div class="d-card__head">
                <div>
                    <div class="d-card__title">Recently checked games</div>
                    <div class="d-card__sub">Games you looked at most recently</div>
                </div>
                <a href="{{ route('dashboard.history') }}" class="btn btn--ghost btn--sm">History →</a>
            </div>
            <div class="d-list">
                <a class="d-row" href="#">
                    <span class="d-row__thumb" style="background: linear-gradient(160deg, #3a2a1a, #140e08);"></span>
                    <div class="d-row__body">
                        <div class="d-row__title">Red Dead Redemption 2</div>
                        <div class="d-row__meta">Action Adventure · 2018</div>
                    </div>
                    <div class="d-row__end">
                        <span class="badge badge--success"><span class="badge__dot"></span>Compatible</span>
                    </div>
                </a>
                <a class="d-row" href="#">
                    <span class="d-row__thumb" style="background: linear-gradient(160deg, #1f2d3a, #0a1418);"></span>
                    <div class="d-row__body">
                        <div class="d-row__title">Starfield</div>
                        <div class="d-row__meta">Sci-Fi RPG · 2023</div>
                    </div>
                    <div class="d-row__end">
                        <span class="badge badge--warning"><span class="badge__dot"></span>Playable</span>
                    </div>
                </a>
                <a class="d-row" href="#">
                    <span class="d-row__thumb" style="background: linear-gradient(160deg, #2d2a1a, #14120a);"></span>
                    <div class="d-row__body">
                        <div class="d-row__title">Hogwarts Legacy</div>
                        <div class="d-row__meta">Action RPG · 2023</div>
                    </div>
                    <div class="d-row__end">
                        <span class="badge badge--success"><span class="badge__dot"></span>Compatible</span>
                    </div>
                </a>
                <a class="d-row" href="#">
                    <span class="d-row__thumb" style="background: linear-gradient(160deg, #1a2d1a, #0a140a);"></span>
                    <div class="d-row__body">
                        <div class="d-row__title">Palworld</div>
                        <div class="d-row__meta">Survival · 2024</div>
                    </div>
                    <div class="d-row__end">
                        <span class="badge badge--success"><span class="badge__dot"></span>Compatible</span>
                    </div>
                </a>
            </div>
        </div>

    </div>

    {{-- RECOMMENDED --}}
    <div style="margin-top: var(--space-5);">
        <div class="section__head">
            <div>
                <h2 class="section__title" style="font-size: var(--fs-lg);">Recommended for you</h2>
                <p class="section__subtitle">Based on your saved rig and library</p>
            </div>
            <a href="/games" class="btn btn--ghost btn--sm">Explore more →</a>
        </div>

        <div class="dash-grid dash-grid--4">
            <article class="game-card">
                <a href="/games/hades-2" class="game-card__media" aria-label="Hades II">
                    <span class="game-card__score">92</span>
                    <div class="game-card__cover" style="background: linear-gradient(160deg, #2d1a2d, #120a12);"></div>
                </a>
                <div class="game-card__body">
                    <h3 class="game-card__title"><a href="/games/hades-2">Hades II</a></h3>
                    <p class="game-card__meta"><span>Roguelike</span><span class="dot"></span><span>2024</span></p>
                </div>
            </article>
            <article class="game-card">
                <a href="/games/witcher-3" class="game-card__media" aria-label="The Witcher 3">
                    <span class="game-card__score">93</span>
                    <div class="game-card__cover" style="background: linear-gradient(160deg, #2a2a1a, #12120a);"></div>
                </a>
                <div class="game-card__body">
                    <h3 class="game-card__title"><a href="/games/witcher-3">The Witcher 3</a></h3>
                    <p class="game-card__meta"><span>RPG</span><span class="dot"></span><span>2015</span></p>
                </div>
            </article>
            <article class="game-card">
                <a href="/games/helldivers-2" class="game-card__media" aria-label="Helldivers 2">
                    <span class="game-card__score">82</span>
                    <div class="game-card__cover" style="background: linear-gradient(160deg, #1a1f2d, #0a0e14);"></div>
                </a>
                <div class="game-card__body">
                    <h3 class="game-card__title"><a href="/games/helldivers-2">Helldivers 2</a></h3>
                    <p class="game-card__meta"><span>FPS</span><span class="dot"></span><span>2024</span></p>
                </div>
            </article>
            <article class="game-card">
                <a href="/games/diablo-4" class="game-card__media" aria-label="Diablo IV">
                    <span class="game-card__score">88</span>
                    <div class="game-card__cover" style="background: linear-gradient(160deg, #2a1a1a, #120a0a);"></div>
                </a>
                <div class="game-card__body">
                    <h3 class="game-card__title"><a href="/games/diablo-4">Diablo IV</a></h3>
                    <p class="game-card__meta"><span>Action RPG</span><span class="dot"></span><span>2023</span></p>
                </div>
            </article>
        </div>
    </div>

@endsection