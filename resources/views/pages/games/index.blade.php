{{-- resources/views/pages/games/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Explore Games — RigMatch.gg')
@section('meta_description', 'Browse thousands of PC games with full system requirements. Filter by genre, year,
    developer, and hardware tier.')

@section('page_styles')
    <link rel="stylesheet" href="{{ asset('css/pages/games.css') }}" />
@endsection

@push('body_attrs')
    data-page="games"
@endpush

@php
    /* --------------------------------------------------------------
     MOCK DATA — 18 games. Replace with DB later.
     Each game: id, slug, title, year, genres[], developer, publisher,
     gameType, score, popularity, updated (yyyymmdd), minRam (GB),
     minGpu, minStorage, ramBucket, gpuBucket, storageBucket, colorA/B
     -------------------------------------------------------------- */
    $games = [
        [
            'title' => 'Elden Ring',
            'slug' => 'elden-ring',
            'year' => 2022,
            'genres' => ['Action', 'RPG', 'Open World'],
            'developer' => 'FromSoftware',
            'publisher' => 'Bandai Namco',
            'type' => 'Single-player',
            'score' => 96,
            'popularity' => 98,
            'updated' => 20240310,
            'minRam' => 12,
            'minGpu' => 'GTX 1060 3GB',
            'minStorage' => 60,
            'ramBucket' => '12GB',
            'gpuBucket' => 'Mid',
            'storageBucket' => '50-75',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#3d2424',
            'colorB' => '#140808',
        ],
        [
            'title' => 'Cyberpunk 2077',
            'slug' => 'cyberpunk-2077',
            'year' => 2020,
            'genres' => ['Action', 'RPG', 'FPS'],
            'developer' => 'CD Projekt Red',
            'publisher' => 'CD Projekt',
            'type' => 'Single-player',
            'score' => 86,
            'popularity' => 95,
            'updated' => 20241205,
            'minRam' => 8,
            'minGpu' => 'GTX 1060 6GB',
            'minStorage' => 70,
            'ramBucket' => '8GB',
            'gpuBucket' => 'Mid',
            'storageBucket' => '50-75',
            'status' => 'warning',
            'statusLabel' => 'Marginal',
            'colorA' => '#2a2440',
            'colorB' => '#0c0a18',
        ],
        [
            'title' => "Baldur's Gate 3",
            'slug' => 'baldurs-gate-3',
            'year' => 2023,
            'genres' => ['RPG'],
            'developer' => 'Larian Studios',
            'publisher' => 'Larian Studios',
            'type' => 'Co-op',
            'score' => 96,
            'popularity' => 97,
            'updated' => 20241120,
            'minRam' => 8,
            'minGpu' => 'GTX 970',
            'minStorage' => 150,
            'ramBucket' => '8GB',
            'gpuBucket' => 'Entry',
            'storageBucket' => '100+',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#2a1f3a',
            'colorB' => '#120a18',
        ],
        [
            'title' => 'Red Dead Redemption 2',
            'slug' => 'red-dead-redemption-2',
            'year' => 2018,
            'genres' => ['Action', 'Open World'],
            'developer' => 'Rockstar Games',
            'publisher' => 'Rockstar Games',
            'type' => 'Single-player',
            'score' => 97,
            'popularity' => 94,
            'updated' => 20230110,
            'minRam' => 8,
            'minGpu' => 'GTX 770 2GB',
            'minStorage' => 115,
            'ramBucket' => '8GB',
            'gpuBucket' => 'Entry',
            'storageBucket' => '100+',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#3a2a1a',
            'colorB' => '#140e08',
        ],
        [
            'title' => 'Starfield',
            'slug' => 'starfield',
            'year' => 2023,
            'genres' => ['RPG', 'Open World', 'FPS'],
            'developer' => 'Bethesda Game Studios',
            'publisher' => 'Bethesda Softworks',
            'type' => 'Single-player',
            'score' => 84,
            'popularity' => 88,
            'updated' => 20241022,
            'minRam' => 16,
            'minGpu' => 'RX 5700',
            'minStorage' => 125,
            'ramBucket' => '16GB',
            'gpuBucket' => 'Mid',
            'storageBucket' => '100+',
            'status' => 'warning',
            'statusLabel' => 'Marginal',
            'colorA' => '#1f2d3a',
            'colorB' => '#0a1418',
        ],
        [
            'title' => 'Hogwarts Legacy',
            'slug' => 'hogwarts-legacy',
            'year' => 2023,
            'genres' => ['Action', 'RPG', 'Open World'],
            'developer' => 'Avalanche Software',
            'publisher' => 'Warner Bros. Games',
            'type' => 'Single-player',
            'score' => 84,
            'popularity' => 86,
            'updated' => 20240610,
            'minRam' => 16,
            'minGpu' => 'GTX 960',
            'minStorage' => 85,
            'ramBucket' => '16GB',
            'gpuBucket' => 'Entry',
            'storageBucket' => '75-100',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#2d2a1a',
            'colorB' => '#14120a',
        ],
        [
            'title' => 'Alan Wake 2',
            'slug' => 'alan-wake-2',
            'year' => 2023,
            'genres' => ['Horror', 'Action'],
            'developer' => 'Remedy Entertainment',
            'publisher' => 'Epic Games Publishing',
            'type' => 'Single-player',
            'score' => 89,
            'popularity' => 78,
            'updated' => 20241110,
            'minRam' => 16,
            'minGpu' => 'RTX 2060',
            'minStorage' => 90,
            'ramBucket' => '16GB',
            'gpuBucket' => 'High',
            'storageBucket' => '75-100',
            'status' => 'danger',
            'statusLabel' => 'Heavy',
            'colorA' => '#1a1a2a',
            'colorB' => '#0a0a12',
        ],
        [
            'title' => 'Lies of P',
            'slug' => 'lies-of-p',
            'year' => 2023,
            'genres' => ['Action', 'RPG'],
            'developer' => 'Round8 Studio',
            'publisher' => 'Neowiz',
            'type' => 'Single-player',
            'score' => 83,
            'popularity' => 72,
            'updated' => 20240210,
            'minRam' => 8,
            'minGpu' => 'GTX 960',
            'minStorage' => 50,
            'ramBucket' => '8GB',
            'gpuBucket' => 'Entry',
            'storageBucket' => '25-50',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#2a1f1a',
            'colorB' => '#120a08',
        ],
        [
            'title' => 'Palworld',
            'slug' => 'palworld',
            'year' => 2024,
            'genres' => ['Action', 'Open World'],
            'developer' => 'Pocketpair',
            'publisher' => 'Pocketpair',
            'type' => 'Co-op',
            'score' => 85,
            'popularity' => 91,
            'updated' => 20241230,
            'minRam' => 16,
            'minGpu' => 'GTX 1050',
            'minStorage' => 40,
            'ramBucket' => '16GB',
            'gpuBucket' => 'Entry',
            'storageBucket' => '25-50',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#1a2d1a',
            'colorB' => '#0a140a',
        ],
        [
            'title' => 'Hades II',
            'slug' => 'hades-2',
            'year' => 2024,
            'genres' => ['Action', 'RPG'],
            'developer' => 'Supergiant Games',
            'publisher' => 'Supergiant Games',
            'type' => 'Single-player',
            'score' => 92,
            'popularity' => 80,
            'updated' => 20241215,
            'minRam' => 8,
            'minGpu' => 'GTX 950',
            'minStorage' => 20,
            'ramBucket' => '8GB',
            'gpuBucket' => 'Entry',
            'storageBucket' => '0-25',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#2d1a2d',
            'colorB' => '#120a12',
        ],
        [
            'title' => 'Forza Horizon 5',
            'slug' => 'forza-horizon-5',
            'year' => 2021,
            'genres' => ['Racing', 'Open World'],
            'developer' => 'Playground Games',
            'publisher' => 'Xbox Game Studios',
            'type' => 'Multiplayer',
            'score' => 92,
            'popularity' => 84,
            'updated' => 20240510,
            'minRam' => 8,
            'minGpu' => 'GTX 970',
            'minStorage' => 110,
            'ramBucket' => '8GB',
            'gpuBucket' => 'Entry',
            'storageBucket' => '100+',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#1a2d2d',
            'colorB' => '#0a1414',
        ],
        [
            'title' => 'EA Sports FC 25',
            'slug' => 'ea-sports-fc-25',
            'year' => 2024,
            'genres' => ['Sports'],
            'developer' => 'EA Vancouver',
            'publisher' => 'EA Sports',
            'type' => 'Multiplayer',
            'score' => 78,
            'popularity' => 76,
            'updated' => 20241125,
            'minRam' => 8,
            'minGpu' => 'GTX 1050 Ti',
            'minStorage' => 55,
            'ramBucket' => '8GB',
            'gpuBucket' => 'Entry',
            'storageBucket' => '50-75',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#1a2a1a',
            'colorB' => '#0a120a',
        ],
        [
            'title' => 'Call of Duty: Black Ops 6',
            'slug' => 'cod-black-ops-6',
            'year' => 2024,
            'genres' => ['FPS', 'Action'],
            'developer' => 'Treyarch',
            'publisher' => 'Activision',
            'type' => 'Multiplayer',
            'score' => 82,
            'popularity' => 89,
            'updated' => 20241201,
            'minRam' => 8,
            'minGpu' => 'GTX 960',
            'minStorage' => 100,
            'ramBucket' => '8GB',
            'gpuBucket' => 'Entry',
            'storageBucket' => '100+',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#2a2a1a',
            'colorB' => '#12120a',
        ],
        [
            'title' => 'Resident Evil 4 Remake',
            'slug' => 'resident-evil-4-remake',
            'year' => 2023,
            'genres' => ['Horror', 'Action'],
            'developer' => 'Capcom',
            'publisher' => 'Capcom',
            'type' => 'Single-player',
            'score' => 93,
            'popularity' => 82,
            'updated' => 20240310,
            'minRam' => 8,
            'minGpu' => 'GTX 1050 Ti',
            'minStorage' => 60,
            'ramBucket' => '8GB',
            'gpuBucket' => 'Entry',
            'storageBucket' => '50-75',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#3a1a1a',
            'colorB' => '#140a0a',
        ],
        [
            'title' => 'Helldivers 2',
            'slug' => 'helldivers-2',
            'year' => 2024,
            'genres' => ['FPS', 'Action'],
            'developer' => 'Arrowhead Game Studios',
            'publisher' => 'Sony Interactive Entertainment',
            'type' => 'Co-op',
            'score' => 82,
            'popularity' => 90,
            'updated' => 20241115,
            'minRam' => 8,
            'minGpu' => 'GTX 1050 Ti',
            'minStorage' => 100,
            'ramBucket' => '8GB',
            'gpuBucket' => 'Entry',
            'storageBucket' => '100+',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#1a1f2d',
            'colorB' => '#0a0e14',
        ],
        [
            'title' => 'Diablo IV',
            'slug' => 'diablo-4',
            'year' => 2023,
            'genres' => ['RPG', 'Action'],
            'developer' => 'Blizzard Entertainment',
            'publisher' => 'Blizzard Entertainment',
            'type' => 'Multiplayer',
            'score' => 88,
            'popularity' => 79,
            'updated' => 20241015,
            'minRam' => 16,
            'minGpu' => 'GTX 660',
            'minStorage' => 90,
            'ramBucket' => '16GB',
            'gpuBucket' => 'Low',
            'storageBucket' => '75-100',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#2a1a1a',
            'colorB' => '#120a0a',
        ],
        [
            'title' => 'F1 24',
            'slug' => 'f1-24',
            'year' => 2024,
            'genres' => ['Racing', 'Sports'],
            'developer' => 'Codemasters',
            'publisher' => 'EA Sports',
            'type' => 'Multiplayer',
            'score' => 80,
            'popularity' => 71,
            'updated' => 20240701,
            'minRam' => 16,
            'minGpu' => 'GTX 1060',
            'minStorage' => 100,
            'ramBucket' => '16GB',
            'gpuBucket' => 'Mid',
            'storageBucket' => '100+',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#2d1a1a',
            'colorB' => '#140a0a',
        ],
        [
            'title' => 'The Witcher 3: Wild Hunt',
            'slug' => 'witcher-3',
            'year' => 2015,
            'genres' => ['RPG', 'Open World'],
            'developer' => 'CD Projekt Red',
            'publisher' => 'CD Projekt',
            'type' => 'Single-player',
            'score' => 93,
            'popularity' => 87,
            'updated' => 20231214,
            'minRam' => 6,
            'minGpu' => 'GTX 660',
            'minStorage' => 50,
            'ramBucket' => '4-8GB',
            'gpuBucket' => 'Low',
            'storageBucket' => '25-50',
            'status' => 'success',
            'statusLabel' => 'Runs great',
            'colorA' => '#2a2a1a',
            'colorB' => '#12120a',
        ],
    ];

    /* ---------- Derived facet options ---------- */
    $allGenres = collect($games)->pluck('genres')->flatten()->unique()->sort()->values();
    $allYears = collect($games)->pluck('year')->unique()->sort()->reverse()->values();
    $allDevs = collect($games)->pluck('developer')->unique()->sort()->values();
    $allPubs = collect($games)->pluck('publisher')->unique()->sort()->values();
    $allTypes = collect($games)->pluck('type')->unique()->sort()->values();

    $ramOptions = ['4-8GB' => '4–8 GB', '8GB' => '8 GB', '12GB' => '12 GB', '16GB' => '16 GB', '32GB' => '32 GB+'];
    $gpuOptions = ['Low' => 'Low tier', 'Entry' => 'Entry tier', 'Mid' => 'Mid tier', 'High' => 'High tier'];
    $storageOptions = [
        '0-25' => 'Under 25 GB',
        '25-50' => '25–50 GB',
        '50-75' => '50–75 GB',
        '75-100' => '75–100 GB',
        '100+' => '100 GB+',
    ];

    $statusMap = [
        'success' => 'badge--success',
        'warning' => 'badge--warning',
        'danger' => 'badge--danger',
        'info' => 'badge--info',
    ];
@endphp

@section('content')

    {{-- ============================================================
     PAGE HEADER
     ============================================================ --}}
    <section class="games-hero">
        <div class="container">
            <div class="games-hero__grid">
                <div>
                    <span class="page__eyebrow">Game library</span>
                    <h1 class="games-hero__title">Explore <em>Games</em></h1>
                    <p class="games-hero__lede">
                        Discover PC games with full system requirements. Filter by genre, year,
                        developer, hardware tier, and more — then check what your rig can handle.
                    </p>

                    <div class="games-hero__search">
                        <div class="search-bar" data-games-search-wrapper>
                            <div class="search-bar__input-wrap">
                                <svg class="search-bar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>
                                <input type="search" class="search-bar__input"
                                    placeholder="Search by title, genre, developer, or publisher…" aria-label="Search games"
                                    autocomplete="off" data-games-search />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="games-hero__stats">
                    <div class="games-hero__stat">
                        <span class="games-hero__stat-value">18,400+</span>
                        <span class="games-hero__stat-label">Games</span>
                    </div>
                    <div class="games-hero__stat">
                        <span class="games-hero__stat-value">Min + Rec</span>
                        <span class="games-hero__stat-label">Spec coverage</span>
                    </div>
                    <div class="games-hero__stat">
                        <span class="games-hero__stat-value">30s</span>
                        <span class="games-hero__stat-label">Avg. check</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
     CATEGORY STRIP
     ============================================================ --}}
    <nav class="cat-strip" aria-label="Game categories">
        <div class="container">
            <div class="cat-strip__inner">
                <a href="#" class="cat-strip__link" data-cat="all" aria-current="page">All games</a>
                <a href="#" class="cat-strip__link" data-cat="Action">Action</a>
                <a href="#" class="cat-strip__link" data-cat="RPG">RPG</a>
                <a href="#" class="cat-strip__link" data-cat="Open World">Open World</a>
                <a href="#" class="cat-strip__link" data-cat="Racing">Racing</a>
                <a href="#" class="cat-strip__link" data-cat="FPS">FPS</a>
                <a href="#" class="cat-strip__link" data-cat="Horror">Horror</a>
                <a href="#" class="cat-strip__link" data-cat="Sports">Sports</a>
            </div>
        </div>
    </nav>

    {{-- ============================================================
     MAIN CATALOG
     ============================================================ --}}
    <section class="catalog" data-games-root>
        <div class="container">
            <div class="catalog__shell">

                {{-- ---------- FILTER SIDEBAR ---------- --}}
                <aside class="filters" aria-label="Filter games">
                    <div class="filters__head">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span class="filters__title">Filters</span>
                            <span class="filters__count" data-filter-count hidden>0</span>
                        </div>
                        <button type="button" class="filters__reset" data-reset-filters disabled>Reset</button>
                    </div>

                    <form class="filters__body" data-filters>

                        <details class="filter-group" open>
                            <summary class="filter-group__summary">
                                <span class="filter-group__summary-label">
                                    Genre
                                    <span class="filter-group__badge">0</span>
                                </span>
                                <svg class="filter-group__chevron" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </summary>
                            <div class="filter-group__content">
                                @foreach ($allGenres as $g)
                                    <label class="filter-opt">
                                        <input type="checkbox" data-filter-key="genres" value="{{ $g }}" />
                                        <span>{{ $g }}</span>
                                        <span
                                            class="filter-opt__count">{{ collect($games)->filter(fn($x) => in_array($g, $x['genres']))->count() }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </details>

                        <details class="filter-group">
                            <summary class="filter-group__summary">
                                <span class="filter-group__summary-label">
                                    Release year
                                    <span class="filter-group__badge">0</span>
                                </span>
                                <svg class="filter-group__chevron" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </summary>
                            <div class="filter-group__content">
                                @foreach ($allYears as $y)
                                    <label class="filter-opt">
                                        <input type="checkbox" data-filter-key="years" value="{{ $y }}" />
                                        <span>{{ $y }}</span>
                                        <span
                                            class="filter-opt__count">{{ collect($games)->where('year', $y)->count() }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </details>

                        <details class="filter-group">
                            <summary class="filter-group__summary">
                                <span class="filter-group__summary-label">
                                    Developer
                                    <span class="filter-group__badge">0</span>
                                </span>
                                <svg class="filter-group__chevron" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </summary>
                            <div class="filter-group__content">
                                @foreach ($allDevs as $d)
                                    <label class="filter-opt">
                                        <input type="checkbox" data-filter-key="devs" value="{{ $d }}" />
                                        <span>{{ $d }}</span>
                                        <span
                                            class="filter-opt__count">{{ collect($games)->where('developer', $d)->count() }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </details>

                        <details class="filter-group">
                            <summary class="filter-group__summary">
                                <span class="filter-group__summary-label">
                                    Publisher
                                    <span class="filter-group__badge">0</span>
                                </span>
                                <svg class="filter-group__chevron" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </summary>
                            <div class="filter-group__content">
                                @foreach ($allPubs as $p)
                                    <label class="filter-opt">
                                        <input type="checkbox" data-filter-key="pubs" value="{{ $p }}" />
                                        <span>{{ $p }}</span>
                                        <span
                                            class="filter-opt__count">{{ collect($games)->where('publisher', $p)->count() }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </details>

                        <details class="filter-group">
                            <summary class="filter-group__summary">
                                <span class="filter-group__summary-label">
                                    Game type
                                    <span class="filter-group__badge">0</span>
                                </span>
                                <svg class="filter-group__chevron" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </summary>
                            <div class="filter-group__content">
                                @foreach ($allTypes as $t)
                                    <label class="filter-opt">
                                        <input type="checkbox" data-filter-key="types" value="{{ $t }}" />
                                        <span>{{ $t }}</span>
                                        <span
                                            class="filter-opt__count">{{ collect($games)->where('type', $t)->count() }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </details>

                        <details class="filter-group">
                            <summary class="filter-group__summary">
                                <span class="filter-group__summary-label">
                                    Minimum RAM
                                    <span class="filter-group__badge">0</span>
                                </span>
                                <svg class="filter-group__chevron" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </summary>
                            <div class="filter-group__content">
                                @foreach ($ramOptions as $key => $label)
                                    <label class="filter-opt">
                                        <input type="checkbox" data-filter-key="ram" value="{{ $key }}" />
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </details>

                        <details class="filter-group">
                            <summary class="filter-group__summary">
                                <span class="filter-group__summary-label">
                                    Minimum GPU tier
                                    <span class="filter-group__badge">0</span>
                                </span>
                                <svg class="filter-group__chevron" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </summary>
                            <div class="filter-group__content">
                                @foreach ($gpuOptions as $key => $label)
                                    <label class="filter-opt">
                                        <input type="checkbox" data-filter-key="gpu" value="{{ $key }}" />
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </details>

                        <details class="filter-group">
                            <summary class="filter-group__summary">
                                <span class="filter-group__summary-label">
                                    Minimum storage
                                    <span class="filter-group__badge">0</span>
                                </span>
                                <svg class="filter-group__chevron" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </summary>
                            <div class="filter-group__content">
                                @foreach ($storageOptions as $key => $label)
                                    <label class="filter-opt">
                                        <input type="checkbox" data-filter-key="storage" value="{{ $key }}" />
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </details>

                    </form>
                </aside>

                {{-- ---------- RESULTS COLUMN ---------- --}}
                <div class="catalog__main">

                    <div class="catalog__toolbar">
                        <div class="catalog__results">
                            Showing <strong data-result-count>{{ count($games) }}</strong> of {{ count($games) }} games
                        </div>

                        <div class="catalog__controls">
                            <button type="button" class="filters-toggle" data-filters-toggle>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M3 6h18M3 12h18M3 18h18" />
                                </svg>
                                Filters
                            </button>

                            <select class="catalog__sort" data-sort aria-label="Sort games">
                                <option value="popular">Most popular</option>
                                <option value="newest">Newest</option>
                                <option value="oldest">Oldest</option>
                                <option value="az">A–Z</option>
                                <option value="updated">Recently updated</option>
                            </select>

                            <div class="view-toggle" role="group" aria-label="View mode">
                                <button type="button" class="view-toggle__btn" data-view-grid aria-pressed="true"
                                    aria-label="Grid view">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7" />
                                        <rect x="14" y="3" width="7" height="7" />
                                        <rect x="3" y="14" width="7" height="7" />
                                        <rect x="14" y="14" width="7" height="7" />
                                    </svg>
                                </button>
                                <button type="button" class="view-toggle__btn" data-view-list aria-pressed="false"
                                    aria-label="List view">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M3 6h18M3 12h18M3 18h18" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Active filter chips --}}
                    <div class="active-filters" data-active-filters></div>

                    {{-- ---------- GAME RESULTS GRID ---------- --}}
                    <div class="results" data-grid role="list">

                        @foreach ($games as $game)
                            @php
                                $statusClass = $statusMap[$game['status']] ?? 'badge--neutral';
                            @endphp
                            <article class="game-card" role="listitem" data-game data-title="{{ $game['title'] }}"
                                data-year="{{ $game['year'] }}" data-genres="{{ implode(',', $game['genres']) }}"
                                data-dev="{{ $game['developer'] }}" data-pub="{{ $game['publisher'] }}"
                                data-type="{{ $game['type'] }}" data-ram-bucket="{{ $game['ramBucket'] }}"
                                data-gpu-bucket="{{ $game['gpuBucket'] }}"
                                data-storage-bucket="{{ $game['storageBucket'] }}" data-score="{{ $game['score'] }}"
                                data-popularity="{{ $game['popularity'] }}" data-updated="{{ $game['updated'] }}">
                                <a href="/games/{{ $game['slug'] }}" class="game-card__media"
                                    aria-label="{{ $game['title'] }}">
                                    <div class="game-card__tags">
                                        <span class="badge badge--accent">{{ $game['genres'][0] }}</span>
                                    </div>
                                    <span class="game-card__score">{{ $game['score'] }}</span>
                                    <div class="game-card__cover"
                                        style="background: linear-gradient(160deg, {{ $game['colorA'] }}, {{ $game['colorB'] }});">
                                    </div>
                                </a>

                                <div class="game-card__body">
                                    <h3 class="game-card__title">
                                        <a href="/games/{{ $game['slug'] }}">{{ $game['title'] }}</a>
                                    </h3>
                                    <p class="game-card__meta">
                                        <span>{{ implode(', ', $game['genres']) }}</span>
                                        <span class="dot" aria-hidden="true"></span>
                                        <span>{{ $game['year'] }}</span>
                                    </p>
                                    <p class="game-card__meta" style="font-size:11px;">
                                        <span>{{ $game['developer'] }}</span>
                                    </p>
                                </div>

                                <div class="game-card__req-list">
                                    <div class="game-card__req-row">
                                        <span>Min RAM</span>
                                        <span>{{ $game['minRam'] }} GB</span>
                                    </div>
                                    <div class="game-card__req-row">
                                        <span>Min GPU</span>
                                        <span>{{ $game['minGpu'] }}</span>
                                    </div>
                                </div>

                                <div class="game-card__footer">
                                    <span class="badge {{ $statusClass }}">
                                        <span class="badge__dot"></span>{{ $game['statusLabel'] }}
                                    </span>
                                    <a href="/games/{{ $game['slug'] }}" class="text-accent"
                                        style="font-weight:600;font-size:12px;">View →</a>
                                </div>
                            </article>
                        @endforeach

                    </div>

                    {{-- Empty state --}}
                    <div class="results-empty" data-empty>
                        <h3 class="results-empty__title">No games match your filters</h3>
                        <p class="results-empty__desc">Try removing a filter or clearing your search — the catalog is
                            large, something will fit.</p>
                        <button type="button" class="btn btn--secondary" data-reset-filters>Reset all filters</button>
                    </div>

                    {{-- Pagination --}}
                    <nav class="pagination" data-pagination aria-label="Pagination" hidden></nav>

                </div>
            </div>
        </div>

        {{-- Mobile drawer backdrop --}}
        <div class="filters-backdrop" data-filters-backdrop></div>
    </section>

@endsection

@section('page_scripts')
    <script type="module">
        // Page-local import keeps games.js from loading on other pages.
        // In Laravel with main.js already gated on data-page="games",
        // this explicit import is redundant — safe to remove.
    </script>
@endsection