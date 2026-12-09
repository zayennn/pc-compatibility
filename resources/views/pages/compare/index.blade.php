{{-- resources/views/pages/compare/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Compare PCs — RigMatch.gg')
@section('meta_description', 'Compare two PC configurations side-by-side across CPU, GPU, RAM, storage, and OS.')

@section('page_styles')
    <link rel="stylesheet" href="{{ asset('css/pages/compare.css') }}" />
@endsection

@push('body_attrs')
    data-page="compare"
@endpush

@section('content')

    {{-- ============================================================
     PAGE INTRO
     ============================================================ --}}
    <section class="cmp-hero">
        <div class="container">
            <div class="cmp-hero__inner">
                <div>
                    <span class="page__eyebrow">PC comparison</span>
                    <h1 class="cmp-hero__title">Compare <em>Two PCs</em> Side-by-Side</h1>
                    <p class="cmp-hero__lede">
                        Put two configurations head-to-head across CPU, GPU, RAM, storage, and OS.
                        See where one rig pulls ahead, and which games each is best suited for.
                    </p>
                    <p class="cmp-hero__note">
                        <strong>Note:</strong> Prototype only — scores and verdicts are illustrative, not benchmarked.
                    </p>
                </div>

                <div class="cmp-hero__stats">
                    <div class="cmp-hero__stat">
                        <span class="cmp-hero__stat-value">4</span>
                        <span class="cmp-hero__stat-label">Presets</span>
                    </div>
                    <div class="cmp-hero__stat">
                        <span class="cmp-hero__stat-value">5</span>
                        <span class="cmp-hero__stat-label">Components</span>
                    </div>
                    <div class="cmp-hero__stat">
                        <span class="cmp-hero__stat-value">3</span>
                        <span class="cmp-hero__stat-label">Metrics</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
     COMPARE
     ============================================================ --}}
    <section class="cmp" data-compare-root>
        <div class="container">

            {{-- CONTROL BAR --}}
            <div class="cmp-controls">
                <span class="cmp-controls__label">Comparison options</span>
                <div class="cmp-controls__actions">
                    <button type="button" class="cmp-controls__btn" data-swap>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M7 16V4M7 4 3 8M7 4l4 4M17 8v12M17 20l4-4M17 20l-4-4" />
                        </svg>
                        Swap A ↔ B
                    </button>
                    <button type="button" class="cmp-controls__btn" data-reset>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                            <path d="M3 3v5h5" />
                        </svg>
                        Reset
                    </button>
                    <a href="/can-i-run-it" class="btn btn--primary btn--sm cmp-controls__btn--primary">
                        Check your own PC
                        <span class="btn__icon" aria-hidden="true">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </span>
                    </a>
                </div>
            </div>

            {{-- TWO COLUMNS --}}
            <div class="cmp-grid">

                {{-- COLUMN A --}}
                <div class="cmp-col cmp-col--a" data-col-a>
                    <div class="cmp-col__head">
                        <span class="cmp-col__eyebrow">
                            <span class="cmp-col__eyebrow-dot" aria-hidden="true"></span>
                            Configuration A
                        </span>
                        <select class="cmp-col__select" data-select-a aria-label="Select configuration A"></select>
                        <p class="cmp-col__tagline" data-col-tagline>—</p>
                    </div>
                    <div class="cmp-col__body">
                        <div class="cmp-summary">
                            <div class="cmp-summary__headline" data-col-headline>—</div>
                            <div class="cmp-summary__score">
                                <div class="cmp-summary__score-bar">
                                    <span class="cmp-summary__score-fill" data-col-score-fill style="width:0%;"></span>
                                </div>
                                <span class="cmp-summary__score-value" data-col-score>—</span>
                            </div>
                        </div>
                        <div class="cmp-hw" data-col-hw></div>
                    </div>
                </div>

                {{-- COLUMN B --}}
                <div class="cmp-col cmp-col--b" data-col-b>
                    <div class="cmp-col__head">
                        <span class="cmp-col__eyebrow">
                            <span class="cmp-col__eyebrow-dot" aria-hidden="true"></span>
                            Configuration B
                        </span>
                        <select class="cmp-col__select" data-select-b aria-label="Select configuration B"></select>
                        <p class="cmp-col__tagline" data-col-tagline>—</p>
                    </div>
                    <div class="cmp-col__body">
                        <div class="cmp-summary">
                            <div class="cmp-summary__headline" data-col-headline>—</div>
                            <div class="cmp-summary__score">
                                <div class="cmp-summary__score-bar">
                                    <span class="cmp-summary__score-fill" data-col-score-fill style="width:0%;"></span>
                                </div>
                                <span class="cmp-summary__score-value" data-col-score>—</span>
                            </div>
                        </div>
                        <div class="cmp-hw" data-col-hw></div>
                    </div>
                </div>

            </div>

            {{-- ============================================================
         HARDWARE DIFFERENCE ROWS
         ============================================================ --}}
            <div class="cmp-diff">
                <div class="cmp-diff__head">
                    <span>Component</span>
                    <span class="cmp-diff__head-a">Configuration A</span>
                    <span style="text-align:center;">Difference</span>
                    <span class="cmp-diff__head-b">Configuration B</span>
                </div>
                <div data-diff-body></div>
            </div>

            {{-- ============================================================
         PERFORMANCE OVERVIEW
         ============================================================ --}}
            <section class="perf">
                <div class="section__head">
                    <div>
                        <h2 class="section__title">Performance overview</h2>
                        <p class="section__subtitle">Illustrative scores — not real benchmark data.</p>
                    </div>
                </div>
                <div class="perf__panel" data-perf-panel></div>
            </section>

            {{-- ============================================================
         SUGGESTED GAMES
         ============================================================ --}}
            <section class="suggest">
                <div class="section__head">
                    <div>
                        <h2 class="section__title">Suggested games</h2>
                        <p class="section__subtitle">Each configuration's best-fit titles.</p>
                    </div>
                </div>
                <div class="suggest__grid">
                    <div class="suggest__col suggest__col--a">
                        <div class="suggest__col-head">
                            <span class="suggest__col-title">
                                <span class="suggest__col-title-dot" aria-hidden="true"></span>
                                Best for <span data-suggest-a-title>Configuration A</span>
                            </span>
                            <span class="suggest__col-meta">4 titles</span>
                        </div>
                        <div class="suggest__cards" data-suggest-a></div>
                    </div>
                    <div class="suggest__col suggest__col--b">
                        <div class="suggest__col-head">
                            <span class="suggest__col-title">
                                <span class="suggest__col-title-dot" aria-hidden="true"></span>
                                Best for <span data-suggest-b-title>Configuration B</span>
                            </span>
                            <span class="suggest__col-meta">4 titles</span>
                        </div>
                        <div class="suggest__cards" data-suggest-b></div>
                    </div>
                </div>
            </section>

        </div>
    </section>

@endsection