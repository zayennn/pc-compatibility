<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Account — RigMatch.gg')</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/pages/auth.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet" />
</head>

<body @stack('body_attrs')>
    <div class="auth-shell">
        <aside class="auth-shell__aside">
            <a href="/" class="site-brand">
                <span class="site-brand__mark" aria-hidden="true">PC</span>
                <span class="site-brand__name">RigMatch<em>.gg</em></span>
            </a>

            <div class="auth-shell__aside-body">
                @yield('auth_aside')
            </div>

            <small class="text-muted auth-shell__footnote">Frontend prototype · No data stored</small>
        </aside>

        <main class="auth-shell__main">
            <div class="auth-card">
                @yield('content')
            </div>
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
