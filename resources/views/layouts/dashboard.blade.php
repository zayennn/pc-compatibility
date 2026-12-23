<?php
$name = auth()->user()->name;
$initial = Str::of($name)->explode(' ')->map(fn($kata) => Str::substr($kata, 0, 1))->join('');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Dashboard — RigMatch.gg')</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet" />
</head>

<body data-page="dashboard" @stack('body_attrs')>

    <div class="dash-shell">

        {{-- SIDEBAR --}}
        <aside class="dash-sidebar" data-dash-sidebar aria-label="Dashboard sidebar">
            <div class="dash-sidebar__brand">
                <a href="/" class="site-brand">
                    <span class="site-brand__mark" aria-hidden="true">PC</span>
                    <span class="site-brand__name">RigMatch<em>.gg</em></span>
                </a>
                <button type="button" class="dash-sidebar__close" data-dash-sidebar-close
                    aria-label="Close navigation">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            @include('components.dash-nav')

            <div class="dash-sidebar__footer">
                <div class="dash-sidebar__user">
                    <div class="dash-avatar" aria-hidden="true">{{ $initial }}</div>
                    <div class="dash-sidebar__user-meta">
                        <div class="dash-sidebar__user-name">{{ auth()->user()->name }}</div>
                        <div class="dash-sidebar__user-email">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <a href="/" class="dash-sidebar__exit">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <path d="m16 17 5-5-5-5M21 12H9" />
                    </svg>
                    Exit dashboard
                </a>
            </div>
        </aside>

        {{-- BACKDROP for mobile drawer --}}
        <div class="dash-backdrop" data-dash-backdrop></div>

        {{-- MAIN --}}
        <main class="dash-main">

            {{-- TOPBAR --}}
            <div class="dash-topbar">
                <div class="dash-topbar__left">
                    <button type="button" class="dash-topbar__menu" data-dash-sidebar-open
                        aria-label="Open navigation">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M3 6h18M3 12h18M3 18h18" />
                        </svg>
                    </button>

                    <nav class="dash-breadcrumbs" aria-label="Breadcrumb">
                        <a href="/dashboard">Dashboard</a>
                        @hasSection('breadcrumb')
                            <span class="dash-breadcrumbs__sep" aria-hidden="true">/</span>
                            <span aria-current="page">@yield('breadcrumb')</span>
                        @endif
                    </nav>
                </div>

                <div class="dash-topbar__right">
                    @yield('dashboard_header_actions')
                    <div class="dropdown dash-topbar__account">
                        <button class="dropdown__trigger dash-account-trigger" type="button">
                            <span class="dash-avatar dash-avatar--sm" aria-hidden="true">{{ $initial }}</span>
                            <span class="dash-account-trigger__name">{{ auth()->user()->name }}</span>
                            <svg class="dropdown__chevron" width="12" height="12" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="dropdown__menu">
                            <a href="{{ route('dashboard.profile') }}" class="dropdown__item">Profile</a>
                            <a href="{{ route('dashboard.settings') }}" class="dropdown__item">Account settings</a>
                            <div class="dropdown__divider"></div>
                            <a href="{{ route('dashboard.history') }}" class="dropdown__item">Check history</a>
                            <div class="dropdown__divider"></div>
                            <a href="/" class="dropdown__item">Back to site</a>
                            @auth
                                <form method="POST" action="{{ url('/logout') }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="dropdown__item dropdown__item--danger" role="menuitem">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                            <path d="m16 17 5-5-5-5M21 12H9" />
                                        </svg>
                                        Sign out
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            {{-- PAGE HEADER --}}
            <div class="dash-page-head">
                <h1 class="dash-page-title">@yield('page_title', 'Overview')</h1>
                @hasSection('page_subtitle')
                    <p class="dash-page-subtitle">@yield('page_subtitle')</p>
                @endif
            </div>

            {{-- PAGE CONTENT --}}
            @yield('content')

            <p class="dash-footnote">Frontend prototype · no data is persisted</p>
        </main>

    </div>


    <script>
        window.flashMessages =
            {{ Js::from([
                'success' => session('success'),
                'error' => session('error'),
                'warning' => session('warning'),
                'info' => session('info'),
                'errors' => $errors->all(),
            ]) }};
    </script>
    
    <script type="module" src="{{ asset('js/main.js') }}"></script>
    @yield('page_scripts')
</body>

</html>
