<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin — RigMatch.gg')</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/pages/admin.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet" />
</head>

<body data-page="admin" @stack('body_attrs')>

    @php
        $admin = Auth::user();
        $adminName = $admin?->name ?? ($admin?->username ?? 'Administrator');
        $adminEmail = $admin?->email ?? 'admin@rigmatch.gg';
        $adminInitials =
            collect(explode(' ', $adminName))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->join('') ?: 'AD';
    @endphp

    <div class="admin-shell">

        {{-- SIDEBAR --}}
        <aside class="admin-sidebar" data-admin-sidebar aria-label="Admin sidebar">
            <div class="admin-sidebar__brand">
                <a href="/" class="site-brand">
                    <span class="site-brand__mark" aria-hidden="true">PC</span>
                    <span class="site-brand__name">RigMatch<em>.gg</em></span>
                </a>
                <span class="admin-badge">Admin</span>
                <button type="button" class="admin-sidebar__close" data-admin-sidebar-close
                    aria-label="Close navigation">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            @include('components.admin-nav')

            <div class="admin-sidebar__footer">
                <div class="admin-sidebar__user">
                    <div class="admin-avatar" aria-hidden="true">{{ $adminInitials }}</div>
                    <div class="admin-sidebar__user-meta">
                        <div class="admin-sidebar__user-name">{{ $adminName }}</div>
                        <div class="admin-sidebar__user-email">{{ $adminEmail }}</div>
                    </div>
                </div>
                <a href="/" class="admin-sidebar__exit">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <path d="m16 17 5-5-5-5M21 12H9" />
                    </svg>
                    View site
                </a>
            </div>
        </aside>

        <div class="admin-backdrop" data-admin-backdrop></div>

        {{-- MAIN --}}
        <main class="admin-main">

            {{-- TOPBAR --}}
            <div class="admin-topbar">
                <div class="admin-topbar__left">
                    <button type="button" class="admin-topbar__menu" data-admin-sidebar-open
                        aria-label="Open navigation">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M3 6h18M3 12h18M3 18h18" />
                        </svg>
                    </button>

                    <nav class="admin-breadcrumbs" aria-label="Breadcrumb">
                        <a href="{{ route('admin.index') }}">Admin</a>
                        @hasSection('breadcrumb')
                            <span class="admin-breadcrumbs__sep" aria-hidden="true">/</span>
                            <span aria-current="page">@yield('breadcrumb')</span>
                        @endif
                    </nav>
                </div>

                <div class="admin-topbar__right">
                    @yield('admin_header_actions')

                    <a href="/" class="admin-topbar__link" title="View public site">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M3 12a9 9 0 1 0 18 0 9 9 0 0 0-18 0z" />
                            <path d="M3 12h18M12 3c2.5 3 4 6 4 9s-1.5 6-4 9c-2.5-3-4-6-4-9s1.5-6 4-9z" />
                        </svg>
                        View site
                    </a>

                    <div class="dropdown">
                        <button class="dropdown__trigger admin-account-trigger" type="button">
                            <span class="admin-avatar admin-avatar--sm" aria-hidden="true">{{ $adminInitials }}</span>
                            <span class="admin-account-trigger__name">{{ $adminName }}</span>
                            <svg class="dropdown__chevron" width="12" height="12" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="dropdown__menu">
                            <div class="dropdown__user">
                                <div class="dropdown__user-name">{{ $adminName }}</div>
                                <div class="dropdown__user-email">{{ $adminEmail }}</div>
                            </div>
                            <div class="dropdown__divider"></div>
                            <a href="{{ route('admin.system') }}" class="dropdown__item">System settings</a>
                            <a href="{{ route('dashboard.profile') }}" class="dropdown__item">My profile</a>
                            <div class="dropdown__divider"></div>
                            <form method="POST" action="/logout" style="margin:0;">
                                @csrf
                                <button type="submit" class="dropdown__item dropdown__item--danger">Sign out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PAGE HEAD --}}
            <div class="admin-page-head">
                <div>
                    <h1 class="admin-page-title">@yield('page_title', 'Admin overview')</h1>
                    @hasSection('page_subtitle')
                        <p class="admin-page-subtitle">@yield('page_subtitle')</p>
                    @endif
                </div>
                @hasSection('page_meta')
                    <div class="admin-page-meta">@yield('page_meta')</div>
                @endif
            </div>

            @yield('content')

            <p class="admin-footnote">Admin panel · frontend prototype · no data is persisted</p>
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
</body>

</html>
