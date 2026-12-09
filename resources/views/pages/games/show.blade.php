{{-- resources/views/pages/games/show.blade.php --}}
@extends('layouts.app')

@section('title', ($game['title'] ?? 'Game') . ' — RigMatch.gg')
@section('meta_description', Str::limit($game['description'] ?? 'PC game system requirements.', 155))

@section('page_styles')
    <link rel="stylesheet" href="{{ asset('css/pages/game-detail.css') }}" />
@endsection

@push('body_attrs')
    data-page="game-detail"
@endpush

@php
    /* =====================================================================
     MOCK DATA — three full records. The controller/route (below)
     passes $slug; we resolve the game here for the prototype.
     In production this becomes a repo/model lookup.
     ===================================================================== */
    $allGames = [
        'elden-ring' => [
            'title' => 'Elden Ring',
            'slug' => 'elden-ring',
            'year' => 2022,
            'releaseDate' => 'February 25, 2022',
            'genres' => ['Action', 'RPG', 'Open World'],
            'developer' => 'FromSoftware',
            'publisher' => 'Bandai Namco Entertainment',
            'platforms' => ['PC', 'PlayStation 5', 'PlayStation 4', 'Xbox Series X|S', 'Xbox One'],
            'gameMode' => 'Single-player · Online Co-op',
            'gameSize' => '60 GB',
            'score' => 96,
            'description' =>
                'Rise, Tarnished, and be guided by grace to brandish the power of the Elden Ring and become an Elden Lord in the Lands Between. An open-world action RPG from FromSoftware and Hidetaka Miyazaki, created with the worldbuilding of George R. R. Martin. Explore sprawling landscapes, underground labyrinths, and towering dungeons — each with brutal bosses standing between you and the next fragment of the shattered Ring.',
            'tags' => ['Soulslike', 'Dark Fantasy', 'Open World', 'Co-op'],
            'accentA' => '#3d2424',
            'accentB' => '#140808',
            'requirements' => [
                'minimum' => [
                    'os' => 'Windows 10 (64-bit)',
                    'cpu' => 'Intel Core i5-8400 / AMD Ryzen 3 3300X',
                    'ram' => '12 GB RAM',
                    'gpu' => 'NVIDIA GeForce GTX 1060 3GB / AMD Radeon RX 580 4GB',
                    'directx' => 'Version 12',
                    'storage' => '60 GB available space',
                ],
                'recommended' => [
                    'os' => 'Windows 11 (64-bit)',
                    'cpu' => 'Intel Core i7-8700K / AMD Ryzen 5 3600X',
                    'ram' => '16 GB RAM',
                    'gpu' => 'NVIDIA GeForce GTX 1070 8GB / AMD Radeon RX VEGA 56 8GB',
                    'directx' => 'Version 12',
                    'storage' => '60 GB SSD',
                ],
            ],
            'compat' => [
                'verdict' => 'Great',
                'rows' => [
                    ['label' => 'CPU', 'min' => 58, 'rec' => 78, 'you' => 88],
                    ['label' => 'GPU', 'min' => 52, 'rec' => 72, 'you' => 82],
                    ['label' => 'RAM', 'min' => 60, 'rec' => 80, 'you' => 100],
                    ['label' => 'Storage', 'min' => 40, 'rec' => 88, 'you' => 95],
                    ['label' => 'OS', 'min' => 70, 'rec' => 90, 'you' => 100],
                ],
            ],
            'screenshots' => [
                ['label' => 'The Lands Between', 'a' => '#3d2424', 'b' => '#140808'],
                ['label' => 'Stormveil Castle', 'a' => '#2a1f3a', 'b' => '#0b0c0e'],
                ['label' => 'Limgrave at dusk', 'a' => '#1a2d1a', 'b' => '#0a140a'],
                ['label' => 'Mountaintops of the Giants', 'a' => '#1a2d3a', 'b' => '#0a1418'],
                ['label' => 'Boss encounter', 'a' => '#3a1a1a', 'b' => '#140a0a'],
            ],
            'similar' => ['cyberpunk-2077', 'baldurs-gate-3', 'starfield', 'witcher-3'],
        ],

        'cyberpunk-2077' => [
            'title' => 'Cyberpunk 2077',
            'slug' => 'cyberpunk-2077',
            'year' => 2020,
            'releaseDate' => 'December 10, 2020',
            'genres' => ['Action', 'RPG', 'FPS'],
            'developer' => 'CD Projekt Red',
            'publisher' => 'CD Projekt',
            'platforms' => ['PC', 'PlayStation 5', 'Xbox Series X|S'],
            'gameMode' => 'Single-player',
            'gameSize' => '70 GB',
            'score' => 86,
            'description' =>
                "Cyberpunk 2077 is an open-world, action-adventure RPG set in the megalopolis of Night City, where you play as a mercenary outlaw named V. Customize your character's cyberware, skillset, and playstyle — then explore a vast city where your choices shape the story and the world around you. Now remastered with the free 2.0 update and Phantom Liberty expansion.",
            'tags' => ['Cyberpunk', 'Open World', 'Story Rich', 'First-Person'],
            'accentA' => '#2a2440',
            'accentB' => '#0c0a18',
            'requirements' => [
                'minimum' => [
                    'os' => 'Windows 10 (64-bit)',
                    'cpu' => 'Intel Core i7-6700 / AMD Ryzen 5 1600',
                    'ram' => '12 GB RAM',
                    'gpu' => 'NVIDIA GeForce GTX 1060 6GB / AMD Radeon RX 580 8GB',
                    'directx' => 'Version 12',
                    'storage' => '70 GB SSD',
                ],
                'recommended' => [
                    'os' => 'Windows 11 (64-bit)',
                    'cpu' => 'Intel Core i7-12700 / AMD Ryzen 7 7800X3D',
                    'ram' => '16 GB RAM',
                    'gpu' => 'NVIDIA GeForce RTX 2060 SUPER / AMD Radeon RX 5700 XT',
                    'directx' => 'Version 12',
                    'storage' => '70 GB NVMe SSD',
                ],
            ],
            'compat' => [
                'verdict' => 'Marginal',
                'rows' => [
                    ['label' => 'CPU', 'min' => 70, 'rec' => 88, 'you' => 76],
                    ['label' => 'GPU', 'min' => 62, 'rec' => 84, 'you' => 74],
                    ['label' => 'RAM', 'min' => 60, 'rec' => 80, 'you' => 60],
                    ['label' => 'Storage', 'min' => 55, 'rec' => 92, 'you' => 55],
                    ['label' => 'OS', 'min' => 75, 'rec' => 95, 'you' => 90],
                ],
            ],
            'screenshots' => [
                ['label' => 'Night City skyline', 'a' => '#2a2440', 'b' => '#0c0a18'],
                ['label' => 'Afterlife bar', 'a' => '#3a1a2d', 'b' => '#140a12'],
                ['label' => 'Badlands at sunrise', 'a' => '#3a2a1a', 'b' => '#140e08'],
                ['label' => 'Netrunner combat', 'a' => '#1a2d3a', 'b' => '#0a1418'],
                ['label' => 'Phantom Liberty — Dogtown', 'a' => '#1a1f2d', 'b' => '#0a0e14'],
            ],
            'similar' => ['elden-ring', 'starfield', 'helldivers-2', 'cod-black-ops-6'],
        ],

        'baldurs-gate-3' => [
            'title' => "Baldur's Gate 3",
            'slug' => 'baldurs-gate-3',
            'year' => 2023,
            'releaseDate' => 'August 3, 2023',
            'genres' => ['RPG', 'Adventure'],
            'developer' => 'Larian Studios',
            'publisher' => 'Larian Studios',
            'platforms' => ['PC', 'macOS', 'PlayStation 5', 'Xbox Series X|S'],
            'gameMode' => 'Single-player · Online Co-op',
            'gameSize' => '150 GB',
            'score' => 96,
            'description' =>
                'An ancient evil has awoken within you. Forge your own path through a forgotten realm, gather your party of misfits, and return to the Forgotten Realms in this story-rich, turn-based RPG from the creators of Divinity: Original Sin 2. Every choice matters — from the smallest dialogue branch to the largest world-changing decision.',
            'tags' => ['CRPG', 'Turn-Based', 'Story Rich', 'Co-op'],
            'accentA' => '#2a1f3a',
            'accentB' => '#120a18',
            'requirements' => [
                'minimum' => [
                    'os' => 'Windows 10 (64-bit)',
                    'cpu' => 'Intel Core i5-4690 / AMD FX 8350',
                    'ram' => '8 GB RAM',
                    'gpu' => 'NVIDIA GeForce GTX 970 / AMD Radeon RX 480 8GB',
                    'directx' => 'Version 11',
                    'storage' => '150 GB available space',
                ],
                'recommended' => [
                    'os' => 'Windows 11 (64-bit)',
                    'cpu' => 'Intel Core i7-8700K / AMD Ryzen 5 3600',
                    'ram' => '16 GB RAM',
                    'gpu' => 'NVIDIA GeForce RTX 2060 SUPER / AMD Radeon RX 5700 XT',
                    'directx' => 'Version 11',
                    'storage' => '150 GB SSD',
                ],
            ],
            'compat' => [
                'verdict' => 'Runs Great',
                'rows' => [
                    ['label' => 'CPU', 'min' => 45, 'rec' => 72, 'you' => 90],
                    ['label' => 'GPU', 'min' => 50, 'rec' => 80, 'you' => 88],
                    ['label' => 'RAM', 'min' => 40, 'rec' => 75, 'you' => 100],
                    ['label' => 'Storage', 'min' => 95, 'rec' => 95, 'you' => 95],
                    ['label' => 'OS', 'min' => 70, 'rec' => 90, 'you' => 100],
                ],
            ],
            'screenshots' => [
                ['label' => 'Shadow-cursed lands', 'a' => '#2a1f3a', 'b' => '#120a18'],
                ['label' => 'Camp at rest', 'a' => '#1a2d1a', 'b' => '#0a140a'],
                ['label' => 'Underdark depths', 'a' => '#1a1f2d', 'b' => '#0a0e14'],
                ['label' => 'Baldur\'s Gate at night', 'a' => '#2d1a1a', 'b' => '#140a0a'],
                ['label' => 'Companion dialogue', 'a' => '#3a2a1a', 'b' => '#140e08'],
            ],
            'similar' => ['elden-ring', 'witcher-3', 'diablo-4', 'starfield'],
        ],
    ];

    $slug = $slug ?? 'elden-ring';
    $game = $allGames[$slug] ?? $allGames['elden-ring'];

    /* Compact catalog for similar-games cards */
    $catalog = [
        'elden-ring' => [
            'title' => 'Elden Ring',
            'year' => 2022,
            'genre' => 'Action RPG',
            'score' => 96,
            'a' => '#3d2424',
            'b' => '#140808',
        ],
        'cyberpunk-2077' => [
            'title' => 'Cyberpunk 2077',
            'year' => 2020,
            'genre' => 'Action RPG',
            'score' => 86,
            'a' => '#2a2440',
            'b' => '#0c0a18',
        ],
        'baldurs-gate-3' => [
            'title' => "Baldur's Gate 3",
            'year' => 2023,
            'genre' => 'RPG',
            'score' => 96,
            'a' => '#2a1f3a',
            'b' => '#120a18',
        ],
        'starfield' => [
            'title' => 'Starfield',
            'year' => 2023,
            'genre' => 'Sci-Fi RPG',
            'score' => 84,
            'a' => '#1f2d3a',
            'b' => '#0a1418',
        ],
        'witcher-3' => [
            'title' => 'The Witcher 3: Wild Hunt',
            'year' => 2015,
            'genre' => 'RPG',
            'score' => 93,
            'a' => '#2a2a1a',
            'b' => '#12120a',
        ],
        'helldivers-2' => [
            'title' => 'Helldivers 2',
            'year' => 2024,
            'genre' => 'FPS',
            'score' => 82,
            'a' => '#1a1f2d',
            'b' => '#0a0e14',
        ],
        'cod-black-ops-6' => [
            'title' => 'Call of Duty: Black Ops 6',
            'year' => 2024,
            'genre' => 'FPS',
            'score' => 82,
            'a' => '#2a2a1a',
            'b' => '#12120a',
        ],
        'diablo-4' => [
            'title' => 'Diablo IV',
            'year' => 2023,
            'genre' => 'Action RPG',
            'score' => 88,
            'a' => '#2a1a1a',
            'b' => '#120a0a',
        ],
    ];
@endphp

@section('content')

    {{-- ============================================================
     SECTION 1 — GAME HERO
     ============================================================ --}}
    <section class="gd-hero" style="--game-accent-a: {{ $game['accentA'] }}; --game-accent-b: {{ $game['accentB'] }};">
        <div class="gd-hero__backdrop" aria-hidden="true"></div>

        <div class="container">
            <div class="gd-breadcrumbs">
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="/">Home</a>
                    <span class="breadcrumbs__sep" aria-hidden="true">/</span>
                    <a href="/games">Games</a>
                    <span class="breadcrumbs__sep" aria-hidden="true">/</span>
                    <span aria-current="page">{{ $game['title'] }}</span>
                </nav>
            </div>

            <div class="gd-hero__inner">
                <div class="gd-hero__cover">
                    <div class="gd-hero__cover-img"
                        style="background: linear-gradient(160deg, {{ $game['accentA'] }}, {{ $game['accentB'] }});"></div>
                    <span class="gd-hero__score">★ {{ $game['score'] }}</span>
                    <span class="gd-hero__cover-caption">{{ $game['genres'][0] }} · {{ $game['year'] }}</span>
                </div>

                <div class="gd-hero__copy">
                    <span class="gd-hero__eyebrow">
                        {{ $game['developer'] }} · {{ $game['releaseDate'] }}
                    </span>

                    <h1 class="gd-hero__title">{{ $game['title'] }}</h1>

                    <div class="gd-hero__meta">
                        @foreach ($game['genres'] as $genre)
                            <span class="badge badge--accent">{{ $genre }}</span>
                        @endforeach
                        <span class="badge badge--neutral">{{ $game['gameSize'] }}</span>
                    </div>

                    <p class="gd-hero__desc">{{ $game['description'] }}</p>

                    <div class="gd-hero__actions">
                        <a href="/checker?game={{ $game['slug'] }}" class="btn btn--primary btn--lg">
                            Check Compatibility
                            <span class="btn__icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </span>
                        </a>
                        <a href="#requirements" class="btn btn--outline btn--lg">View Requirements</a>
                    </div>

                    <div class="gd-hero__facts">
                        <div class="gd-fact">
                            <span class="gd-fact__label">Developer</span>
                            <span class="gd-fact__value">{{ $game['developer'] }}</span>
                        </div>
                        <div class="gd-fact">
                            <span class="gd-fact__label">Publisher</span>
                            <span class="gd-fact__value">{{ $game['publisher'] }}</span>
                        </div>
                        <div class="gd-fact">
                            <span class="gd-fact__label">Platforms</span>
                            <span class="gd-fact__value">{{ implode(' · ', array_slice($game['platforms'], 0, 2)) }}</span>
                        </div>
                        <div class="gd-fact">
                            <span class="gd-fact__label">Game mode</span>
                            <span class="gd-fact__value">{{ $game['gameMode'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================================
     SECTION 2 — GAME INFORMATION
     ============================================================ --}}
    <section class="gd-section">
        <div class="container">
            <div class="gd-section__head">
                <div>
                    <h2 class="gd-section__title">Game information</h2>
                    <p class="gd-section__subtitle">Release, publishing, and catalog details.</p>
                </div>
            </div>

            <div class="gd-info">
                <div class="gd-info__item">
                    <p class="gd-info__label">Release date</p>
                    <p class="gd-info__value">{{ $game['releaseDate'] }}</p>
                </div>
                <div class="gd-info__item">
                    <p class="gd-info__label">Developer</p>
                    <p class="gd-info__value">{{ $game['developer'] }}</p>
                </div>
                <div class="gd-info__item">
                    <p class="gd-info__label">Publisher</p>
                    <p class="gd-info__value">{{ $game['publisher'] }}</p>
                </div>
                <div class="gd-info__item">
                    <p class="gd-info__label">Genre</p>
                    <p class="gd-info__value">{{ implode(', ', $game['genres']) }}</p>
                </div>
                <div class="gd-info__item">
                    <p class="gd-info__label">Game mode</p>
                    <p class="gd-info__value">{{ $game['gameMode'] }}</p>
                </div>
                <div class="gd-info__item">
                    <p class="gd-info__label">Supported platforms</p>
                    <p class="gd-info__value">
                        @foreach ($game['platforms'] as $i => $p)
                            {{ $p }}@if (!$loop->last)
                                <span class="sep">·</span>
                            @endif
                        @endforeach
                    </p>
                </div>
                <div class="gd-info__item">
                    <p class="gd-info__label">Game size</p>
                    <p class="gd-info__value">{{ $game['gameSize'] }}</p>
                </div>
                <div class="gd-info__item">
                    <p class="gd-info__label">Tags</p>
                    <p class="gd-info__value">{{ implode(' · ', $game['tags']) }}</p>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================================
     SECTION 3 — SCREENSHOTS
     ============================================================ --}}
    <section class="gd-section">
        <div class="container">
            <div class="gd-section__head">
                <div>
                    <h2 class="gd-section__title">Screenshots</h2>
                    <p class="gd-section__subtitle">Click any image to expand.</p>
                </div>
                <span class="badge badge--neutral">{{ count($game['screenshots']) }} images</span>
            </div>

            <div class="gd-shots">
                @foreach ($game['screenshots'] as $i => $shot)
                    <button type="button" class="gd-shot {{ $i === 0 ? 'gd-shot--feature' : '' }}" data-shot
                        data-label="{{ $shot['label'] }}" aria-label="View screenshot: {{ $shot['label'] }}">
                        <span class="gd-shot__art"
                            style="--shot-a: {{ $shot['a'] }}; --shot-b: {{ $shot['b'] }};"></span>
                        <span class="gd-shot__label">{{ $shot['label'] }}</span>
                        <span class="gd-shot__zoom" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M15 3h6v6M14 10l7-7M9 21H3v-6M10 14l-7 7" />
                            </svg>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>


    {{-- ============================================================
     SECTION 4 — SYSTEM REQUIREMENTS
     ============================================================ --}}
    <section class="gd-section" id="requirements">
        <div class="container">
            <div class="gd-section__head">
                <div>
                    <h2 class="gd-section__title">System requirements</h2>
                    <p class="gd-section__subtitle">Minimum and recommended specs for {{ $game['title'] }} on PC.</p>
                </div>
            </div>

            {{-- Mobile-only tabs --}}
            <div class="req-tabs" role="tablist" data-req-tabs>
                <button role="tab" class="req-tabs__btn" data-tab="min" aria-selected="true">Minimum</button>
                <button role="tab" class="req-tabs__btn" data-tab="rec" aria-selected="false">Recommended</button>
            </div>

            <div class="req-grid">

                {{-- Minimum --}}
                <div class="req-panel" data-req-panel="min">
                    <div class="req-panel__head">
                        <span class="req-panel__badge">MIN</span>
                        <div>
                            <h3 class="req-panel__title">Minimum requirements</h3>
                            <p class="req-panel__subtitle">You can launch and play at low settings.</p>
                        </div>
                    </div>

                    <div class="req-list">
                        <div class="req-row">
                            <span class="req-row__label">OS</span>
                            <span class="req-row__value">{{ $game['requirements']['minimum']['os'] }}</span>
                        </div>
                        <div class="req-row">
                            <span class="req-row__label">Processor</span>
                            <span class="req-row__value">{{ $game['requirements']['minimum']['cpu'] }}</span>
                        </div>
                        <div class="req-row">
                            <span class="req-row__label">Memory</span>
                            <span class="req-row__value">{{ $game['requirements']['minimum']['ram'] }}</span>
                        </div>
                        <div class="req-row">
                            <span class="req-row__label">Graphics</span>
                            <span class="req-row__value">{{ $game['requirements']['minimum']['gpu'] }}</span>
                        </div>
                        <div class="req-row">
                            <span class="req-row__label">DirectX</span>
                            <span class="req-row__value">{{ $game['requirements']['minimum']['directx'] }}</span>
                        </div>
                        <div class="req-row">
                            <span class="req-row__label">Storage</span>
                            <span class="req-row__value">{{ $game['requirements']['minimum']['storage'] }}</span>
                        </div>
                    </div>
                </div>

                {{-- Recommended --}}
                <div class="req-panel req-panel--rec" data-req-panel="rec">
                    <div class="req-panel__head">
                        <span class="req-panel__badge">REC</span>
                        <div>
                            <h3 class="req-panel__title">Recommended requirements</h3>
                            <p class="req-panel__subtitle">Comfortable high settings and framerates.</p>
                        </div>
                    </div>

                    <div class="req-list">
                        <div class="req-row">
                            <span class="req-row__label">OS</span>
                            <span class="req-row__value">{{ $game['requirements']['recommended']['os'] }}</span>
                        </div>
                        <div class="req-row">
                            <span class="req-row__label">Processor</span>
                            <span class="req-row__value">{{ $game['requirements']['recommended']['cpu'] }}</span>
                        </div>
                        <div class="req-row">
                            <span class="req-row__label">Memory</span>
                            <span class="req-row__value">{{ $game['requirements']['recommended']['ram'] }}</span>
                        </div>
                        <div class="req-row">
                            <span class="req-row__label">Graphics</span>
                            <span class="req-row__value">{{ $game['requirements']['recommended']['gpu'] }}</span>
                        </div>
                        <div class="req-row">
                            <span class="req-row__label">DirectX</span>
                            <span class="req-row__value">{{ $game['requirements']['recommended']['directx'] }}</span>
                        </div>
                        <div class="req-row">
                            <span class="req-row__label">Storage</span>
                            <span class="req-row__value">{{ $game['requirements']['recommended']['storage'] }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- ============================================================
     SECTION 5 — COMPATIBILITY PREVIEW
     ============================================================ --}}
    <section class="gd-section">
        <div class="container">
            <div class="gd-section__head">
                <div>
                    <h2 class="gd-section__title">Compatibility preview</h2>
                    <p class="gd-section__subtitle">A sample rig compared against {{ $game['title'] }}'s requirements.</p>
                </div>
                <span class="badge badge--neutral">Sample rig</span>
            </div>

            <div class="compat">

                <div class="compat__panel">
                    <div class="compat__head">
                        <span class="compat__head-label">Your rig vs. requirements</span>
                        <span class="compat__verdict">{{ $game['compat']['verdict'] }}</span>
                    </div>

                    <div class="compat__rows">
                        @foreach ($game['compat']['rows'] as $row)
                            <div class="compat__row">
                                <div class="compat__row-head">
                                    <span class="compat__row-label">{{ $row['label'] }}</span>
                                    <span class="compat__row-value">min · rec</span>
                                </div>
                                <div class="compat__bars">
                                    <div class="compat__bar"><span class="compat__bar-fill compat__bar-fill--min"
                                            style="width: {{ $row['min'] }}%;"></span></div>
                                    <div class="compat__bar"><span class="compat__bar-fill compat__bar-fill--rec"
                                            style="width: {{ $row['rec'] }}%;"></span></div>
                                    <div class="compat__bar compat__bar--you"><span
                                            class="compat__bar-fill compat__bar-fill--you"
                                            style="width: {{ $row['you'] }}%;"></span></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="compat__legend" aria-hidden="true">
                        <span class="compat__legend-item"><span
                                class="compat__swatch compat__swatch--min"></span>Minimum</span>
                        <span class="compat__legend-item"><span
                                class="compat__swatch compat__swatch--rec"></span>Recommended</span>
                        <span class="compat__legend-item"><span class="compat__swatch compat__swatch--you"></span>Your
                            PC</span>
                    </div>
                </div>

                <div class="compat__aside">
                    <h3 class="compat__aside-title">Want a result based on <em>your</em> actual PC?</h3>
                    <p class="compat__aside-desc">
                        This panel is a preview using a sample rig. Save your specs once and every game
                        page will show a personalized verdict.
                    </p>
                    <ul class="compat__aside-list">
                        <li><span class="compat__check" aria-hidden="true">✓</span> Component-by-component comparison</li>
                        <li><span class="compat__check" aria-hidden="true">✓</span> Automatic detection of bottlenecks
                        </li>
                        <li><span class="compat__check" aria-hidden="true">✓</span> Playable settings suggestions</li>
                    </ul>
                    <a href="/checker?game={{ $game['slug'] }}" class="btn btn--primary btn--block">
                        Check your PC
                        <span class="btn__icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </span>
                    </a>
                </div>

            </div>
        </div>
    </section>


    {{-- ============================================================
     SECTION 6 — SIMILAR GAMES
     ============================================================ --}}
    <section class="gd-section" style="border-bottom: 0;">
        <div class="container">
            <div class="gd-section__head">
                <div>
                    <h2 class="gd-section__title">Similar games</h2>
                    <p class="gd-section__subtitle">Players who checked {{ $game['title'] }} also explored these.</p>
                </div>
                <a href="/games" class="btn btn--ghost btn--sm">View all games →</a>
            </div>

            <div class="gd-similar">
                @foreach ($game['similar'] as $slugKey)
                    @php $s = $catalog[$slugKey] ?? null; @endphp
                    @if ($s)
                        <article class="game-card">
                            <a href="/games/{{ $slugKey }}" class="game-card__media"
                                aria-label="{{ $s['title'] }}">
                                <span class="game-card__score">{{ $s['score'] }}</span>
                                <div class="game-card__cover"
                                    style="background: linear-gradient(160deg, {{ $s['a'] }}, {{ $s['b'] }});">
                                </div>
                            </a>
                            <div class="game-card__body">
                                <h3 class="game-card__title"><a
                                        href="/games/{{ $slugKey }}">{{ $s['title'] }}</a></h3>
                                <p class="game-card__meta">
                                    <span>{{ $s['genre'] }}</span>
                                    <span class="dot" aria-hidden="true"></span>
                                    <span>{{ $s['year'] }}</span>
                                </p>
                            </div>
                            <div class="game-card__footer">
                                <span class="badge badge--neutral">View</span>
                                <a href="/games/{{ $slugKey }}" class="text-accent"
                                    style="font-weight:600;font-size:12px;">Open →</a>
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>
        </div>
    </section>


    {{-- ============================================================
     LIGHTBOX
     ============================================================ --}}
    <div class="lightbox" data-lightbox aria-hidden="true" role="dialog" aria-modal="true"
        aria-label="Screenshot viewer">
        <div data-lightbox-backdrop style="position:absolute;inset:0;"></div>

        <button type="button" class="lightbox__nav lightbox__nav--prev" data-lightbox-prev
            aria-label="Previous screenshot">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2">
                <path d="m15 6-6 6 6 6" />
            </svg>
        </button>

        <button type="button" class="lightbox__nav lightbox__nav--next" data-lightbox-next aria-label="Next screenshot">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2">
                <path d="m9 6 6 6-6 6" />
            </svg>
        </button>

        <button type="button" class="lightbox__close" data-lightbox-close aria-label="Close viewer">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2">
                <path d="M18 6 6 18M6 6l12 12" />
            </svg>
        </button>

        <div class="lightbox__stage">
            <div class="lightbox__image" data-lightbox-image></div>
            <div class="lightbox__caption" data-lightbox-caption></div>
            <div class="lightbox__counter" data-lightbox-counter></div>
        </div>
    </div>

@endsection