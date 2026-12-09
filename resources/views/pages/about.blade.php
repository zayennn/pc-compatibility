@extends('layouts.app')

@section('title', 'About — RigMatch.gg')
@section('meta_description', 'Learn about RigMatch.gg — a frontend prototype for PC gaming compatibility checks.')

@section('page_styles')
    <link rel="stylesheet" href="{{ asset('css/pages/info.css') }}" />
@endsection

@push('body_attrs')
    data-page="info-about"
@endpush

@section('content')

    <section class="info-intro">
        <div class="container">
            <div class="info-intro__inner">
                <div>
                    <span class="page__eyebrow">About RigMatch</span>
                    <h1 class="info-intro__title">Every game. <em>Every rig.</em> One answer.</h1>
                    <p class="info-intro__lede">
                        RigMatch is a compatibility-first catalog for PC gamers. Not a store, not a benchmark
                        site — a place where the question "will this run on my PC?" gets a straight answer.
                    </p>
                </div>

                <div class="info-intro__aside">
                    <div class="info-intro__aside-item">
                        <span class="info-intro__aside-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M3 12h4l3-9 4 18 3-9h4" />
                            </svg>
                        </span>
                        Frontend prototype
                    </div>
                    <div class="info-intro__aside-item">
                        <span class="info-intro__aside-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M3 3v18h18" />
                                <path d="m7 14 4-4 4 4 5-5" />
                            </svg>
                        </span>
                        18,400+ game records
                    </div>
                    <div class="info-intro__aside-item">
                        <span class="info-intro__aside-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M9 12l2 2 4-4" />
                                <circle cx="12" cy="12" r="9" />
                            </svg>
                        </span>
                        No sign-up required to browse
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MISSION --}}
    <section class="info-section">
        <div class="container">
            <div class="about-mission">
                <div class="about-mission__body">
                    <span class="page__eyebrow">Our mission</span>
                    <h2 class="info-section__title" style="margin-bottom: var(--space-4);">Make "will it run?" a one-second
                        question.</h2>
                    <p>
                        For most players, buying a game is a gamble. You read the Steam requirements tab,
                        squint at a table of part numbers, and hope your rig clears the bar. That's friction
                        nobody needs. <strong>RigMatch exists to remove it.</strong>
                    </p>
                    <p>
                        We index minimum and recommended requirements for thousands of PC titles, translate
                        them into something you can compare against your own hardware, and give you a verdict
                        you can act on — before you spend money on a game you can't run.
                    </p>
                    <p>
                        This build is a frontend prototype. There is no backend, no account system, and no
                        real hardware detection. But every page here is built around the answer we think
                        matters: does your PC meet the bar?
                    </p>
                </div>

                <aside class="about-mission__aside">
                    <div class="about-mission__stat">
                        <span class="about-mission__stat-value">18,400+</span>
                        <span class="about-mission__stat-label">games indexed</span>
                    </div>
                    <div class="about-mission__stat">
                        <span class="about-mission__stat-value">Min + Rec</span>
                        <span class="about-mission__stat-label">full spec coverage on every title</span>
                    </div>
                    <div class="about-mission__stat">
                        <span class="about-mission__stat-value">30s</span>
                        <span class="about-mission__stat-label">average time to a verdict</span>
                    </div>
                    <div class="about-mission__stat">
                        <span class="about-mission__stat-value">0</span>
                        <span class="about-mission__stat-label">downloads, installs, or logins required</span>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section class="info-section">
        <div class="container">
            <div class="info-section__head">
                <span class="page__eyebrow">How it works</span>
                <h2 class="info-section__title">From a game to a verdict, in three steps.</h2>
                <p class="info-section__lede">No sign-up, no installation, no hardware scan.</p>
            </div>

            <div class="about-steps">
                <article class="about-step">
                    <span class="about-step__num" aria-hidden="true">01</span>
                    <h3 class="about-step__title">Pick a game</h3>
                    <p class="about-step__desc">
                        Search the catalog or browse by genre. Each listing ships with minimum and
                        recommended requirements across all major components.
                    </p>
                </article>
                <article class="about-step">
                    <span class="about-step__num" aria-hidden="true">02</span>
                    <h3 class="about-step__title">Add your rig</h3>
                    <p class="about-step__desc">
                        Choose your CPU, GPU, RAM, storage, and OS from realistic hardware lists.
                        Save it once and every future check is instant.
                    </p>
                </article>
                <article class="about-step">
                    <span class="about-step__num" aria-hidden="true">03</span>
                    <h3 class="about-step__title">Read the verdict</h3>
                    <p class="about-step__desc">
                        Get a clear, component-by-component breakdown of where your rig meets the bar,
                        and where it needs an upgrade.
                    </p>
                </article>
            </div>
        </div>
    </section>

    {{-- BENEFITS --}}
    <section class="info-section">
        <div class="container">
            <div class="info-section__head">
                <span class="page__eyebrow">Benefits</span>
                <h2 class="info-section__title">Built for players, not spec-sheet archaeologists.</h2>
            </div>

            <div class="about-benefits">
                <article class="about-benefit">
                    <span class="about-benefit__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M14 3h7v7M21 3l-9 9M10 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="about-benefit__title">Understand requirements</h3>
                        <p class="about-benefit__desc">Every game lists minimum and recommended specs in plain terms — no
                            more deciphering terse hardware tables.</p>
                    </div>
                </article>

                <article class="about-benefit">
                    <span class="about-benefit__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="about-benefit__title">Discover compatible games</h3>
                        <p class="about-benefit__desc">Filter the catalog to only show titles your current rig can handle
                            comfortably, at the settings you care about.</p>
                    </div>
                </article>

                <article class="about-benefit">
                    <span class="about-benefit__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M7 16V4M7 4 3 8M7 4l4 4M17 8v12M17 20l4-4M17 20l-4-4" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="about-benefit__title">Compare PC specifications</h3>
                        <p class="about-benefit__desc">Put your build head-to-head with a game's requirements, or with
                            another player's rig — no spreadsheets required.</p>
                    </div>
                </article>

                <article class="about-benefit">
                    <span class="about-benefit__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="2" y="4" width="20" height="14" rx="2" />
                            <path d="M8 22h8M12 18v4" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="about-benefit__title">Detailed hardware info</h3>
                        <p class="about-benefit__desc">In-depth pages on CPUs, GPUs, and gaming hardware — specs,
                            benchmarks, and real-world context, no fluff.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- HARDWARE --}}
    <section class="info-section">
        <div class="container">
            <div class="info-section__head">
                <span class="page__eyebrow">Hardware we cover</span>
                <h2 class="info-section__title">The components that decide your verdict.</h2>
                <p class="info-section__lede">Every game on the platform is indexed against these five components.</p>
            </div>

            <div class="about-hardware">
                <div class="about-hw">
                    <div class="about-hw__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="4" y="4" width="16" height="16" rx="2" />
                            <rect x="9" y="9" width="6" height="6" />
                        </svg>
                    </div>
                    <div class="about-hw__label">CPU</div>
                    <div class="about-hw__title">Processors</div>
                    <div class="about-hw__desc">Intel, AMD, desktop and laptop</div>
                </div>
                <div class="about-hw">
                    <div class="about-hw__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="2" y="6" width="20" height="12" rx="2" />
                            <path d="M6 10h2M6 14h6" />
                        </svg>
                    </div>
                    <div class="about-hw__label">GPU</div>
                    <div class="about-hw__title">Graphics cards</div>
                    <div class="about-hw__desc">NVIDIA, AMD, Intel Arc</div>
                </div>
                <div class="about-hw">
                    <div class="about-hw__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="2" y="8" width="20" height="8" rx="2" />
                            <path d="M6 8v8M12 8v8M18 8v8" />
                        </svg>
                    </div>
                    <div class="about-hw__label">RAM</div>
                    <div class="about-hw__title">Memory</div>
                    <div class="about-hw__desc">DDR4, DDR5, dual &amp; single channel</div>
                </div>
                <div class="about-hw">
                    <div class="about-hw__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <ellipse cx="12" cy="6" rx="8" ry="3" />
                            <path d="M4 6v12c0 1.66 3.58 3 8 3s8-1.34 8-3V6" />
                        </svg>
                    </div>
                    <div class="about-hw__label">Storage</div>
                    <div class="about-hw__title">SSD &amp; HDD</div>
                    <div class="about-hw__desc">NVMe, SATA, and legacy drives</div>
                </div>
                <div class="about-hw">
                    <div class="about-hw__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="2" y="4" width="20" height="14" rx="2" />
                            <path d="M8 22h8M12 18v4" />
                        </svg>
                    </div>
                    <div class="about-hw__label">OS</div>
                    <div class="about-hw__title">Operating systems</div>
                    <div class="about-hw__desc">Windows 10/11, Linux via Proton</div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="info-section">
        <div class="container">
            <div class="about-cta">
                <div>
                    <h2 class="about-cta__title">Ready to see how your rig stacks up?</h2>
                    <p class="about-cta__desc">
                        Run a compatibility check in under a minute. No sign-up, no downloads, no hardware scans.
                    </p>
                </div>
                <div class="about-cta__actions">
                    <a href="/can-i-run-it" class="btn btn--primary btn--lg">Check Your PC</a>
                    <a href="/games" class="btn btn--outline btn--lg">Explore Games</a>
                </div>
            </div>
        </div>
    </section>

@endsection