<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Server error — RigMatch.gg</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/pages/system.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>

<body data-page="system" style="--sys-glow-a: rgba(248, 113, 113, 0.05); --sys-glow-b: rgba(182, 255, 60, 0.04);">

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
                <span class="sys-eyebrow sys-eyebrow--danger">500 · Server error</span>

                <div class="sys-numeral sys-numeral--danger">500</div>

                <h1 class="sys-title">Something went wrong on our end.</h1>
                <p class="sys-desc">
                    The server hit an unexpected error while processing this request.
                    We've been notified. In the meantime, try reloading or head back home.
                </p>

                <div class="sys-actions">
                    <button type="button" class="btn btn--primary btn--lg" data-retry>Retry request</button>
                    <a href="/" class="btn btn--outline btn--lg">Back home</a>
                </div>

                <span class="sys-meta">error code · 500</span>
            </div>
        </main>

        <footer class="sys-foot">
            © 2025 RigMatch.gg · Frontend prototype
        </footer>

    </div>

    <script type="module" src="{{ asset('js/main.js') }}"></script>
</body>

</html>