@extends('layouts.app')

@section('title', 'FAQ — RigMatch.gg')
@section('meta_description', 'Frequently asked questions about RigMatch.gg, compatibility, hardware, games, and
    accounts.')

@section('page_styles')
    <link rel="stylesheet" href="{{ asset('css/pages/info.css') }}" />
@endsection

@push('body_attrs')
    data-page="info-faq"
@endpush

@php
    $faq = [
        'General' => [
            [
                'q' => 'What is RigMatch?',
                'a' =>
                    'RigMatch is a compatibility-first catalog for PC gamers. We index minimum and recommended requirements for thousands of PC titles so you can answer the question "will this run on my PC?" without digging through spec sheets.',
            ],
            [
                'q' => 'Is RigMatch free to use?',
                'a' =>
                    'Browsing the catalog and running compatibility checks is free. This is a frontend prototype, so no billing, subscriptions, or accounts are wired up yet.',
            ],
            [
                'q' => 'Do I need to install anything?',
                'a' =>
                    'No. Everything runs in your browser. There is no download, no browser extension, and no hardware scan — you enter your specs manually.',
            ],
            [
                'q' => 'Which countries is RigMatch available in?',
                'a' => 'Everywhere. The platform is fully browser-based and works on any modern device.',
            ],
        ],
        'Compatibility' => [
            [
                'q' => 'How accurate are the compatibility results?',
                'a' =>
                    'The result is based on whether your PC meets the game\'s published minimum or recommended requirements. That gives you a reliable "can it run?" answer, but it is not a benchmark — real-world FPS depends on many factors beyond the spec sheet.',
            ],
            [
                'q' => 'What is the difference between minimum and recommended requirements?',
                'a' =>
                    'Minimum requirements are the floor for the game to launch and be playable at low settings. Recommended requirements are what the developer suggests for a comfortable experience at higher settings and framerates.',
            ],
            [
                'q' => 'What does "playable" mean?',
                'a' =>
                    '"Playable" means your PC meets minimum specs but falls short of recommended. You can expect to run the game, but you may need to lower settings or accept lower framerates to keep it smooth.',
            ],
            [
                'q' => 'Why do some games not have full requirements?',
                'a' =>
                    'Some titles (especially indie releases and early-access games) publish partial requirements. When we only have minimum specs, the verdict will reflect that.',
            ],
            [
                'q' => 'Can my PC be "too good" for a game?',
                'a' =>
                    'Never. Being above the recommended specs just means you have headroom to run at higher settings.',
            ],
        ],
        'Hardware' => [
            [
                'q' => 'Which components does RigMatch check?',
                'a' =>
                    'The five core components are CPU, GPU, RAM, storage, and operating system. Those are what most games publish requirements for, and what most compatibility issues stem from.',
            ],
            [
                'q' => 'Does RigMatch detect my hardware automatically?',
                'a' =>
                    'Not in this prototype. You enter your specs manually using dropdowns of real hardware options. Real hardware detection is planned but not yet implemented.',
            ],
            [
                'q' => 'Which GPU brands are supported?',
                'a' =>
                    'NVIDIA and AMD are the primary vendors covered. Intel Arc support is partial and depends on the game.',
            ],
            [
                'q' => 'Is a laptop as good as a desktop with the same specs?',
                'a' =>
                    'Not always. Laptop GPUs and CPUs often use lower-power versions of their desktop counterparts, so a mobile RTX 4060 does not perform the same as a desktop RTX 4060. Where we know this matters, we try to flag it.',
            ],
            [
                'q' => 'Does the resolution of my monitor affect compatibility?',
                'a' =>
                    'Yes. Requirements are typically published for 1080p. If you play at 1440p or 4K, you should assume you need higher specs than the published recommended requirements.',
            ],
            [
                'q' => 'Do I need to know my exact part numbers?',
                'a' =>
                    'No. Our dropdowns use common marketing names (e.g., "RTX 3060" rather than the full SKU). Pick the closest match — the verdict is designed to be useful, not exact.',
            ],
        ],
        'Games' => [
            [
                'q' => 'How do I find a specific game?',
                'a' =>
                    'Use the search box in the header or the one on the Explore Games page. Search works by title, genre, and developer.',
            ],
            [
                'q' => 'Can I save games for later?',
                'a' =>
                    'Yes — use the bookmark/save action on any game card. Saved games appear under your dashboard. This requires an account in the future; today it is a prototype.',
            ],
            [
                'q' => 'Why does a game say "Not recommended" for my PC?',
                'a' =>
                    'It means at least one component is below the minimum requirement. Common culprits are GPU and RAM. You can see the exact breakdown in the compatibility panel for that game.',
            ],
            [
                'q' => 'How often are requirements updated?',
                'a' =>
                    'We aim to refresh requirements whenever a developer publishes an update. In this prototype, all data is static mock data — in the real product it would be continuously maintained.',
            ],
        ],
        'Account' => [
            [
                'q' => 'Do I need an account to use RigMatch?',
                'a' =>
                    'No. Browsing and checking compatibility work without signing up. An account is only useful for saving your rig, bookmarking games, and keeping history.',
            ],
            [
                'q' => 'How do I change my email address?',
                'a' =>
                    'Once accounts are wired up, you will be able to update your email from Account Settings. In this prototype, all account pages are visual-only.',
            ],
            [
                'q' => 'How do I delete my account?',
                'a' =>
                    'Account deletion will live in Account Settings under the Privacy section. Deletion is permanent and removes all saved data.',
            ],
            [
                'q' => 'I forgot my password — what do I do?',
                'a' =>
                    'Use the Forgot Password link on the sign-in page. You will receive a reset link at the email address on file (in the real product). Today, that flow is a visual prototype.',
            ],
        ],
    ];
@endphp

@section('content')

    <section class="info-intro">
        <div class="container">
            <div class="info-intro__inner">
                <div>
                    <span class="page__eyebrow">FAQ</span>
                    <h1 class="info-intro__title">Questions, <em>answered</em>.</h1>
                    <p class="info-intro__lede">
                        Everything you might want to know about RigMatch, compatibility results, and hardware.
                        Still stuck? <a href="/contact" style="color: var(--accent); text-decoration: underline;">Contact
                            us</a>.
                    </p>
                </div>

                <div class="info-intro__aside">
                    <div class="info-intro__aside-item">
                        <span class="info-intro__aside-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3M12 17h.01" />
                            </svg>
                        </span>
                        20+ answers across 5 categories
                    </div>
                    <div class="info-intro__aside-item">
                        <span class="info-intro__aside-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </span>
                        Search or browse by topic
                    </div>
                    <div class="info-intro__aside-item">
                        <span class="info-intro__aside-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                        </span>
                        Can't find it? Send us a message
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="info-section">
        <div class="container" data-faq-root>

            <div class="faq-shell">

                {{-- SIDEBAR --}}
                <aside class="faq-sidebar">
                    <div class="faq-sidebar__search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        <input type="search" placeholder="Search FAQ…" data-faq-search aria-label="Search FAQ" />
                    </div>

                    <nav class="faq-cats" aria-label="FAQ categories">
                        <button class="faq-cat" data-faq-cat="all" aria-pressed="true">
                            All questions <span class="faq-cat__count">20</span>
                        </button>
                        @foreach (array_keys($faq) as $cat)
                            <button class="faq-cat" data-faq-cat="{{ $cat }}" aria-pressed="false">
                                {{ $cat }} <span class="faq-cat__count">{{ count($faq[$cat]) }}</span>
                            </button>
                        @endforeach
                    </nav>

                    <div class="faq-sidebar__actions">
                        <button type="button" class="btn btn--secondary btn--sm" data-expand-all>Expand all</button>
                        <button type="button" class="btn btn--ghost btn--sm" data-collapse-all>Collapse</button>
                    </div>
                </aside>

                {{-- MAIN --}}
                <div class="faq-main">

                    <div class="faq-toolbar">
                        <div class="faq-toolbar__count"><strong data-faq-count>20</strong> questions</div>
                    </div>

                    @foreach ($faq as $catName => $items)
                        <section class="faq-category" data-faq-category="{{ $catName }}">
                            <header class="faq-category__head">
                                <h2 class="faq-category__title">{{ $catName }}</h2>
                                <span class="faq-category__count">{{ count($items) }}</span>
                            </header>

                            <div class="faq-list">
                                @foreach ($items as $item)
                                    <details class="faq-item" data-faq-item data-category="{{ $catName }}"
                                        data-question="{{ $item['q'] }}">
                                        <summary class="faq-item__summary">
                                            <span>{{ $item['q'] }}</span>
                                            <svg class="faq-item__chevron" width="16" height="16" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                                <path d="m6 9 6 6 6-6" />
                                            </svg>
                                        </summary>
                                        <div class="faq-item__body">
                                            <p>{{ $item['a'] }}</p>
                                        </div>
                                    </details>
                                @endforeach
                            </div>
                        </section>
                    @endforeach

                    {{-- EMPTY --}}
                    <div class="faq-empty" data-faq-empty>
                        <h3 class="faq-empty__title">No questions match your search</h3>
                        <p class="faq-empty__desc">Try a different keyword, or browse by category. If you still can't find
                            an answer, get in touch.</p>
                        <a href="/contact" class="btn btn--primary">Contact support</a>
                    </div>

                </div>

            </div>

        </div>
    </section>

@endsection