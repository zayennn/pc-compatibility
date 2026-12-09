<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>We'll be right back — RigMatch.gg</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/pages/system.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>

<body data-page="system" style="--sys-glow-a: rgba(251, 191, 36, 0.05); --sys-glow-b: rgba(182, 255, 60, 0.04);">

    <div class="sys-shell">

        <header class="sys-nav">
            <a href="/" class="site-brand">
                <span class="site-brand__mark" aria-hidden="true">PC</span>
                <span class="site-brand__name">RigMatch<em>.gg</em></span>
            </a>
            <span class="sys-meta">maintenance mode</span>
        </header>

        <main class="sys-main">
            <div class="sys-card">

                <div class="sys-icon" aria-hidden="true">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">
                        <path d="M14.7 6.3a4 4 0 0 0-5.6 5.6l-6 6a1.4 1.4 0 0 0 2 2l6-6a4 4 0 0 0 5.6-5.6z" />
                        <circle cx="6" cy="18" r="1" fill="currentColor" stroke="none" />
                    </svg>
                </div>

                <div class="sys-status">
                    <span class="sys-status__dot sys-status__dot--pulse" aria-hidden="true"></span>
                    Scheduled maintenance
                </div>

                <h1 class="sys-title">We're upgrading things.</h1>
                <p class="sys-desc">
                    RigMatch is currently under maintenance while we ship some improvements.
                    The platform will be back shortly. Thanks for your patience.
                </p>

                <div class="sys-progress">
                    <div class="sys-progress__label">
                        <span>Rollout</span>
                        <span>Step 2 of 3</span>
                    </div>
                    <div class="sys-progress__bar">
                        <span class="sys-progress__fill" style="width: 66%;"></span>
                    </div>
                </div>

                <span class="sys-meta">estimated return · 30 min</span>
            </div>
        </main>

        <footer class="sys-foot">
            © 2025 RigMatch.gg · Frontend prototype
        </footer>

    </div>

    <script type="module" src="{{ asset('js/main.js') }}"></script>
</body>

</html>