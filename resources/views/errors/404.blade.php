<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Page not found — RigMatch.gg</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/pages/system.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>

<body data-page="system" style="--sys-glow-a: rgba(96, 165, 250, 0.05); --sys-glow-b: rgba(182, 255, 60, 0.04);">

    <div class="sys-shell">

        <header class="sys-nav">
            <a href="/" class="site-brand">
                <span class="site-brand__mark" aria-hidden="true">PC</span>
                <span class="site-brand__name">RigMatch<em>.gg</em></span>
            </a>
            <a href="/" class="btn btn--ghost btn--sm">Back to home</a>
        </header>

        <main class="sys-main">
            <div class="sys-card">
                <span class="sys-eyebrow">404 · Not found</span>

                <div class="sys-numeral">404</div>

                <h1 class="sys-title">This page doesn't exist.</h1>
                <p class="sys-desc">
                    The page you're looking for may have been moved, deleted, or never existed.
                    Nothing is broken — just misplaced.
                </p>

                <div class="sys-actions">
                    <a href="/" class="btn btn--primary btn--lg">Back home</a>
                    <a href="/games" class="btn btn--outline btn--lg">Explore games</a>
                </div>

                <span class="sys-meta">error code · 404</span>
            </div>
        </main>

        <footer class="sys-foot">
            © 2025 RigMatch.gg · Frontend prototype
        </footer>

    </div>

    <script type="module" src="{{ asset('js/main.js') }}"></script>
</body>

</html>