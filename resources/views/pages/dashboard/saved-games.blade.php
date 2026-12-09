@extends('layouts.dashboard')

@section('title', 'Saved games — Dashboard')
@section('breadcrumb', 'Saved games')
@section('page_title', 'Saved games')
@section('page_subtitle', 'Titles you have bookmarked. All checks run against your saved rig.')

@section('dashboard_header_actions')
    <a href="/games" class="btn btn--primary btn--sm">Browse catalog</a>
@endsection

@section('content')

    <div data-saved-root>

        <div class="saved-toolbar">
            <div class="saved-toolbar__left">
                <div class="saved-toolbar__search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input type="search" placeholder="Search saved games…" data-saved-search
                        aria-label="Search saved games" />
                </div>
                <div class="chip-filter" role="group" aria-label="Filter by genre">
                    <button class="chip-filter__btn" data-genre-filter="all" aria-pressed="true">All</button>
                    <button class="chip-filter__btn" data-genre-filter="RPG" aria-pressed="false">RPG</button>
                    <button class="chip-filter__btn" data-genre-filter="Action" aria-pressed="false">Action</button>
                    <button class="chip-filter__btn" data-genre-filter="FPS" aria-pressed="false">FPS</button>
                </div>
            </div>
        </div>

        <div class="saved-grid">

            <article class="game-card saved-card" data-saved-game data-title="Elden Ring" data-genre="Action">
                <button type="button" class="saved-card__remove" data-remove-saved aria-label="Remove Elden Ring">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
                <div class="saved-confirm" data-saved-confirm>
                    <p class="saved-confirm__text">Remove this game?</p>
                    <div class="saved-confirm__actions">
                        <button type="button" class="btn btn--ghost btn--sm" data-cancel-remove>Cancel</button>
                        <button type="button" class="btn btn--primary btn--sm" data-confirm-remove>Remove</button>
                    </div>
                </div>
                <a href="/games/elden-ring" class="game-card__media" aria-label="Elden Ring">
                    <span class="game-card__score">96</span>
                    <div class="game-card__cover" style="background: linear-gradient(160deg, #3d2424, #140808);"></div>
                </a>
                <div class="game-card__body">
                    <h3 class="game-card__title"><a href="/games/elden-ring">Elden Ring</a></h3>
                    <p class="game-card__meta"><span>Action RPG</span><span class="dot"></span><span>2022</span></p>
                </div>
            </article>

            <article class="game-card saved-card" data-saved-game data-title="Cyberpunk 2077" data-genre="FPS">
                <button type="button" class="saved-card__remove" data-remove-saved aria-label="Remove Cyberpunk 2077">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
                <div class="saved-confirm" data-saved-confirm>
                    <p class="saved-confirm__text">Remove this game?</p>
                    <div class="saved-confirm__actions">
                        <button type="button" class="btn btn--ghost btn--sm" data-cancel-remove>Cancel</button>
                        <button type="button" class="btn btn--primary btn--sm" data-confirm-remove>Remove</button>
                    </div>
                </div>
                <a href="/games/cyberpunk-2077" class="game-card__media" aria-label="Cyberpunk 2077">
                    <span class="game-card__score">86</span>
                    <div class="game-card__cover" style="background: linear-gradient(160deg, #2a2440, #0c0a18);"></div>
                </a>
                <div class="game-card__body">
                    <h3 class="game-card__title"><a href="/games/cyberpunk-2077">Cyberpunk 2077</a></h3>
                    <p class="game-card__meta"><span>Action RPG</span><span class="dot"></span><span>2020</span></p>
                </div>
            </article>

            <article class="game-card saved-card" data-saved-game data-title="Baldur's Gate 3" data-genre="RPG">
                <button type="button" class="saved-card__remove" data-remove-saved aria-label="Remove Baldur's Gate 3">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
                <div class="saved-confirm" data-saved-confirm>
                    <p class="saved-confirm__text">Remove this game?</p>
                    <div class="saved-confirm__actions">
                        <button type="button" class="btn btn--ghost btn--sm" data-cancel-remove>Cancel</button>
                        <button type="button" class="btn btn--primary btn--sm" data-confirm-remove>Remove</button>
                    </div>
                </div>
                <a href="/games/baldurs-gate-3" class="game-card__media" aria-label="Baldur's Gate 3">
                    <span class="game-card__score">96</span>
                    <div class="game-card__cover" style="background: linear-gradient(160deg, #2a1f3a, #120a18);"></div>
                </a>
                <div class="game-card__body">
                    <h3 class="game-card__title"><a href="/games/baldurs-gate-3">Baldur's Gate 3</a></h3>
                    <p class="game-card__meta"><span>RPG</span><span class="dot"></span><span>2023</span></p>
                </div>
            </article>

            <article class="game-card saved-card" data-saved-game data-title="Red Dead Redemption 2" data-genre="Action">
                <button type="button" class="saved-card__remove" data-remove-saved
                    aria-label="Remove Red Dead Redemption 2">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
                <div class="saved-confirm" data-saved-confirm>
                    <p class="saved-confirm__text">Remove this game?</p>
                    <div class="saved-confirm__actions">
                        <button type="button" class="btn btn--ghost btn--sm" data-cancel-remove>Cancel</button>
                        <button type="button" class="btn btn--primary btn--sm" data-confirm-remove>Remove</button>
                    </div>
                </div>
                <a href="/games/red-dead-redemption-2" class="game-card__media" aria-label="Red Dead Redemption 2">
                    <span class="game-card__score">97</span>
                    <div class="game-card__cover" style="background: linear-gradient(160deg, #3a2a1a, #140e08);"></div>
                </a>
                <div class="game-card__body">
                    <h3 class="game-card__title"><a href="/games/red-dead-redemption-2">Red Dead Redemption 2</a></h3>
                    <p class="game-card__meta"><span>Action Adventure</span><span class="dot"></span><span>2018</span>
                    </p>
                </div>
            </article>

            <article class="game-card saved-card" data-saved-game data-title="Starfield" data-genre="RPG">
                <button type="button" class="saved-card__remove" data-remove-saved aria-label="Remove Starfield">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
                <div class="saved-confirm" data-saved-confirm>
                    <p class="saved-confirm__text">Remove this game?</p>
                    <div class="saved-confirm__actions">
                        <button type="button" class="btn btn--ghost btn--sm" data-cancel-remove>Cancel</button>
                        <button type="button" class="btn btn--primary btn--sm" data-confirm-remove>Remove</button>
                    </div>
                </div>
                <a href="/games/starfield" class="game-card__media" aria-label="Starfield">
                    <span class="game-card__score">84</span>
                    <div class="game-card__cover" style="background: linear-gradient(160deg, #1f2d3a, #0a1418);"></div>
                </a>
                <div class="game-card__body">
                    <h3 class="game-card__title"><a href="/games/starfield">Starfield</a></h3>
                    <p class="game-card__meta"><span>Sci-Fi RPG</span><span class="dot"></span><span>2023</span></p>
                </div>
            </article>

            <article class="game-card saved-card" data-saved-game data-title="Helldivers 2" data-genre="FPS">
                <button type="button" class="saved-card__remove" data-remove-saved aria-label="Remove Helldivers 2">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
                <div class="saved-confirm" data-saved-confirm>
                    <p class="saved-confirm__text">Remove this game?</p>
                    <div class="saved-confirm__actions">
                        <button type="button" class="btn btn--ghost btn--sm" data-cancel-remove>Cancel</button>
                        <button type="button" class="btn btn--primary btn--sm" data-confirm-remove>Remove</button>
                    </div>
                </div>
                <a href="/games/helldivers-2" class="game-card__media" aria-label="Helldivers 2">
                    <span class="game-card__score">82</span>
                    <div class="game-card__cover" style="background: linear-gradient(160deg, #1a1f2d, #0a0e14);"></div>
                </a>
                <div class="game-card__body">
                    <h3 class="game-card__title"><a href="/games/helldivers-2">Helldivers 2</a></h3>
                    <p class="game-card__meta"><span>FPS</span><span class="dot"></span><span>2024</span></p>
                </div>
            </article>

        </div>

        {{-- EMPTY STATE --}}
        <div class="empty" data-saved-empty style="display:none;">
            <div class="empty__icon" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.6">
                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
                </svg>
            </div>
            <h3 class="empty__title">No saved games match</h3>
            <p class="empty__desc">Try a different filter, or browse the catalog to save some new titles.</p>
            <a href="/games" class="btn btn--primary">Browse catalog</a>
        </div>

    </div>

@endsection