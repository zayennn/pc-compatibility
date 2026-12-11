<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'RigMatch.gg — PC Compatibility Checker')</title>
    <meta name="description" content="@yield('meta_description', 'Explore PC games, browse system requirements, and check your rig’s fit.')" />

    {{-- When porting to Laravel, use asset() helper: --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/base.css') }}" /> --}}
    <link rel="stylesheet" href="/css/base.css" />
    <link rel="stylesheet" href="/css/layout.css" />
    <link rel="stylesheet" href="/css/components.css" />
    <link rel="stylesheet" href="/css/responsive.css" />
    @yield('page_styles')

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet" />
</head>

<body @stack('body_attrs')>
    @include('components.navbar')

    <main id="main">
        @yield('content')
    </main>

    @include('components.footer')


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
    <script type="module" src="/js/main.js"></script>
    @yield('page_scripts')
</body>

</html>