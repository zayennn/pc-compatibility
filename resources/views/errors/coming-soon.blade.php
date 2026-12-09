<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Coming soon — RigMatch.gg</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/pages/system.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>

<body data-page="system" style="--sys-glow-a: rgba(182, 255, 60, 0.08); --sys-glow-b: rgba(96, 165, 250, 0.05);">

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
                <span class="sys-eyebrow">Coming soon</span>

                <div class="sys-icon" aria-hidden="true">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">
                        <path d="M12 2l2.4 6.6L21 9.2l-5.2 4.4L17 21l-5-3.6L7 21l1.2-7.4L3 9.2l6.6-.6z" />
                    </svg>
                </div>

                <h1 class="sys-title">Something new is on the way.</h1>
                <p class="sys-desc">
                    We're building a feature that makes it even easier to keep your rig, wishlist,
                    and check history in sync — across every device you play on.
                </p>

                <div class="sys-actions">
                    <a href="/" class="btn btn--primary btn--lg">Back home</a>
                    <a href="/games" class="btn btn--outline btn--lg">Explore games</a>
                </div>

                <span class="sys-meta">status · in development</span>
            </div>
        </main>

        <footer class="sys-foot">
            © 2025 RigMatch.gg · Frontend prototype
        </footer>

    </div>

    <script type="module" src="{{ asset('js/main.js') }}"></script>
</body>

</html>