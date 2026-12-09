{{-- resources/views/pages/checker/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Can I Run It? — RigMatch.gg')
@section('meta_description', 'Check whether your PC meets the minimum and recommended requirements for the games you
    want to play.')

@section('page_styles')
    <link rel="stylesheet" href="{{ asset('css/pages/checker.css') }}" />
@endsection

@push('body_attrs')
    data-page="checker"
@endpush

@section('content')

    {{-- ============================================================
     SECTION 1 — INTRO
     ============================================================ --}}
    <section class="chk-hero">
        <div class="container">
            <div class="chk-hero__inner">
                <div>
                    <span class="page__eyebrow">Compatibility checker</span>
                    <h1 class="chk-hero__title">Can Your PC <em>Run This Game?</em></h1>
                    <p class="chk-hero__lede">
                        Find out whether your hardware meets the minimum and recommended requirements
                        of your favorite games — pick a title, enter your specs, and get a clear answer.
                    </p>
                    <p class="chk-hero__note">
                        <strong>Note:</strong> Prototype only — results are illustrative, not computed.
                    </p>
                </div>

                <div class="chk-hero__stats">
                    <div class="chk-hero__stat">
                        <span class="chk-hero__stat-value">18k+</span>
                        <span class="chk-hero__stat-label">Games</span>
                    </div>
                    <div class="chk-hero__stat">
                        <span class="chk-hero__stat-value">Min + Rec</span>
                        <span class="chk-hero__stat-label">Coverage</span>
                    </div>
                    <div class="chk-hero__stat">
                        <span class="chk-hero__stat-value">30s</span>
                        <span class="chk-hero__stat-label">Avg. check</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
     MAIN — two columns
     ============================================================ --}}
    <section class="chk" data-checker-root>
        <div class="container">
            <div class="chk__shell">

                {{-- ---------- LEFT COLUMN ---------- --}}
                <div class="chk__col">

                    {{-- SELECT GAME --}}
                    <div class="chk-panel" data-field="game">
                        <div class="chk-panel__head">
                            <div class="chk-panel__head-left">
                                <span class="chk-panel__num">01</span>
                                <div>
                                    <h2 class="chk-panel__title">Select a game</h2>
                                    <p class="chk-panel__subtitle">Search the catalog or pick a title below.</p>
                                </div>
                            </div>
                        </div>
                        <div class="chk-panel__body">
                            <div class="game-picker" data-game-picker>
                                <button type="button" class="game-picker__trigger" data-game-trigger
                                    aria-haspopup="listbox" aria-expanded="false">
                                    <span class="game-picker__thumb" data-game-thumb aria-hidden="true">Pick</span>
                                    <span class="game-picker__meta">
                                        <span class="game-picker__title" data-game-title>Select a game…</span>
                                        <span class="game-picker__sub" data-game-sub>Search any title in the catalog</span>
                                    </span>
                                    <svg class="game-picker__chevron" width="14" height="14" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <div class="game-picker__menu" data-game-menu role="listbox">
                                    <div class="game-picker__search">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            aria-hidden="true">
                                            <circle cx="11" cy="11" r="7" />
                                            <path d="m21 21-4.3-4.3" />
                                        </svg>
                                        <input type="search" placeholder="Search games…" data-game-search
                                            aria-label="Search games" autocomplete="off" />
                                    </div>
                                    <div class="game-picker__list" data-game-list></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PC SPECS --}}
                    <div class="chk-panel">
                        <div class="chk-panel__head">
                            <div class="chk-panel__head-left">
                                <span class="chk-panel__num">02</span>
                                <div>
                                    <h2 class="chk-panel__title">Your PC</h2>
                                    <p class="chk-panel__subtitle">Pick a preset, or set each component manually.</p>
                                </div>
                            </div>
                        </div>
                        <div class="chk-panel__body">
                            <form class="pc-form" data-pc-form onsubmit="return false;">

                                {{-- Presets --}}
                                <div class="pc-presets">
                                    <span class="pc-presets__label">Quick presets</span>
                                    <button type="button" class="pc-preset" data-preset="main-rig" aria-pressed="false">
                                        <span class="pc-preset__dot"></span> My Main Rig
                                    </button>
                                    <button type="button" class="pc-preset" data-preset="laptop" aria-pressed="false">
                                        <span class="pc-preset__dot"></span> My Laptop
                                    </button>
                                    <button type="button" class="pc-preset" data-preset="stream-pc" aria-pressed="false">
                                        <span class="pc-preset__dot"></span> Streaming PC
                                    </button>
                                </div>

                                {{-- CPU --}}
                                <div class="pc-field">
                                    <label class="pc-field__label" for="pc-cpu">
                                        Processor (CPU)
                                        <span class="pc-field__hint">Required</span>
                                    </label>
                                    <select id="pc-cpu" name="cpu" required>
                                        <option value="">Choose your CPU…</option>
                                        <optgroup label="AMD">
                                            <option value="ryzen-5-5600x">AMD Ryzen 5 5600X</option>
                                            <option value="ryzen-9-6900hx">AMD Ryzen 9 6900HX</option>
                                        </optgroup>
                                        <optgroup label="Intel">
                                            <option value="intel-i5-12400f">Intel Core i5-12400F</option>
                                            <option value="intel-i7-12700k">Intel Core i7-12700K</option>
                                            <option value="intel-i9-13900k">Intel Core i9-13900K</option>
                                        </optgroup>
                                    </select>
                                    <span class="pc-field__error">Please select a CPU.</span>
                                </div>

                                {{-- GPU --}}
                                <div class="pc-field">
                                    <label class="pc-field__label" for="pc-gpu">
                                        Graphics card (GPU)
                                        <span class="pc-field__hint">Required</span>
                                    </label>
                                    <select id="pc-gpu" name="gpu" required>
                                        <option value="">Choose your GPU…</option>
                                        <optgroup label="NVIDIA">
                                            <option value="gtx-1660-super">NVIDIA GeForce GTX 1660 Super</option>
                                            <option value="rtx-3060">NVIDIA GeForce RTX 3060</option>
                                            <option value="rtx-4060">NVIDIA GeForce RTX 4060</option>
                                            <option value="rtx-4070">NVIDIA GeForce RTX 4070</option>
                                        </optgroup>
                                        <optgroup label="AMD">
                                            <option value="rx-6700-xt">AMD Radeon RX 6700 XT</option>
                                        </optgroup>
                                    </select>
                                    <span class="pc-field__error">Please select a GPU.</span>
                                </div>

                                {{-- RAM --}}
                                <div class="pc-field">
                                    <label class="pc-field__label" for="pc-ram">
                                        RAM
                                        <span class="pc-field__hint">Required</span>
                                    </label>
                                    <select id="pc-ram" name="ram" required>
                                        <option value="">Choose your RAM…</option>
                                        <option value="8">8 GB</option>
                                        <option value="12">12 GB</option>
                                        <option value="16">16 GB</option>
                                        <option value="32">32 GB</option>
                                        <option value="64">64 GB</option>
                                    </select>
                                    <span class="pc-field__error">Please select your RAM size.</span>
                                </div>

                                {{-- OS --}}
                                <div class="pc-field">
                                    <label class="pc-field__label" for="pc-os">
                                        Operating system
                                        <span class="pc-field__hint">Required</span>
                                    </label>
                                    <select id="pc-os" name="os" required>
                                        <option value="">Choose your OS…</option>
                                        <option value="windows-10">Windows 10 (64-bit)</option>
                                        <option value="windows-11">Windows 11 (64-bit)</option>
                                        <option value="linux">Linux (Proton)</option>
                                    </select>
                                    <span class="pc-field__error">Please select your operating system.</span>
                                </div>

                                {{-- Storage --}}
                                <div class="pc-field">
                                    <label class="pc-field__label" for="pc-storage">
                                        Available storage
                                        <span class="pc-field__hint">Required</span>
                                    </label>
                                    <select id="pc-storage" name="storage" required>
                                        <option value="">Choose your available storage…</option>
                                        <option value="128">128 GB SSD</option>
                                        <option value="256">256 GB SSD</option>
                                        <option value="500">500 GB SSD</option>
                                        <option value="1000">1 TB SSD</option>
                                        <option value="2000">2 TB SSD</option>
                                    </select>
                                    <span class="pc-field__error">Please select available storage.</span>
                                </div>

                                {{-- Submit --}}
                                <div class="pc-submit">
                                    <button type="button" class="btn btn--primary pc-submit__btn" data-check-btn>
                                        Check compatibility
                                        <span class="btn__icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.5">
                                                <path d="M5 12h14M13 6l6 6-6 6" />
                                            </svg>
                                        </span>
                                    </button>
                                    <p class="pc-submit__note">Prototype only — no data leaves this page.</p>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>

                {{-- ---------- RIGHT COLUMN — RESULT ---------- --}}
                <div class="chk__col">
                    <div class="result" data-result aria-live="polite">

                        {{-- IDLE --}}
                        <div class="result__state result__state--idle is-active">
                            <div class="result__idle-icon" aria-hidden="true">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5">
                                    <rect x="2" y="4" width="20" height="14" rx="2" />
                                    <path d="M8 22h8M12 18v4" />
                                </svg>
                            </div>
                            <div>
                                <div class="result__idle-title">Your result will appear here</div>
                                <p class="result__idle-desc">
                                    Pick a game and enter your specs, then click “Check compatibility” to see a sample
                                    verdict.
                                </p>
                            </div>
                        </div>

                        {{-- LOADING --}}
                        <div class="result__state result__state--loading">
                            <div class="result__spinner" aria-hidden="true"></div>
                            <div class="result__loading-title">Checking compatibility…</div>
                            <div class="result__loading-steps">
                                <div class="result__step"><span class="result__step-dot"></span> Reading game requirements
                                </div>
                                <div class="result__step"><span class="result__step-dot"></span> Comparing CPU</div>
                                <div class="result__step"><span class="result__step-dot"></span> Comparing GPU</div>
                                <div class="result__step"><span class="result__step-dot"></span> Comparing RAM & storage
                                </div>
                            </div>
                        </div>

                        {{-- RESULT --}}
                        <div class="result__state result__state--result">

                            <div class="result__verdict" data-verdict>
                                <div class="result__verdict-label">Result for <span data-verdict-game>—</span></div>
                                <div class="result__verdict-title" data-verdict-title>CAN RUN</div>
                                <p class="result__verdict-sub" data-verdict-sub></p>
                                <div class="result__percent">
                                    <div class="result__percent-bar"><span class="result__percent-fill" data-percent-fill
                                            style="width:0%"></span></div>
                                    <span class="result__percent-value" data-percent-value>0%</span>
                                </div>
                            </div>

                            <div class="result__components" data-components></div>

                            <div class="result__foot">
                                <button type="button" class="btn btn--secondary" data-result-reset>Reset</button>
                                <a href="/can-i-run-it" class="btn btn--primary">Try another game</a>
                            </div>

                        </div>
                    </div>

                    {{-- COMPARISON placeholder --}}
                    <div class="compare">
                        <div class="section__head">
                            <div>
                                <h2 class="section__title">Requirement comparison</h2>
                                <p class="section__subtitle">Your PC vs. minimum and recommended specs.</p>
                            </div>
                        </div>

                        <div class="compare__placeholder" data-compare-placeholder>
                            Run a compatibility check to see a full component-by-component comparison.
                        </div>

                        <table class="compare__table" aria-label="Requirement comparison">
                            <thead>
                                <tr>
                                    <th scope="col">Component</th>
                                    <th scope="col">Your PC</th>
                                    <th scope="col">Minimum</th>
                                    <th scope="col">Recommended</th>
                                </tr>
                            </thead>
                            <tbody data-compare-body></tbody>
                        </table>
                    </div>

                </div>
            </div>

            {{-- ============================================================
         SECTION 6 — OTHER SUGGESTIONS
         ============================================================ --}}
            <section class="chk-suggests">
                <div class="section__head">
                    <div>
                        <h2 class="section__title">Other games to try</h2>
                        <p class="section__subtitle">Games with similar system requirements.</p>
                    </div>
                    <a href="/games" class="btn btn--ghost btn--sm">View all games →</a>
                </div>
                <div class="chk-suggests__grid" data-suggestions></div>
            </section>

        </div>
    </section>

@endsection