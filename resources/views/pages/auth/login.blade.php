@extends('layouts.auth')

@section('title', 'Sign in — RigMatch.gg')

@push('body_attrs')
    data-page="auth-login"
@endpush

@section('auth_aside')
    <span class="auth-aside__eyebrow">
        <span class="auth-aside__eyebrow-dot" aria-hidden="true"></span>
        Welcome back
    </span>

    <h2 class="auth-aside__quote">
        Sign in and get answers <em>without the spec-sheet archaeology</em>.
    </h2>
    <p class="auth-aside__desc">
        One saved rig powers every compatibility check across the entire catalog.
    </p>

    <div class="auth-visual">
        <div class="auth-visual__checks">
            <div class="auth-visual__check">
                <span class="auth-visual__check-icon" aria-hidden="true">✓</span>
                Saved PC specifications
            </div>
            <div class="auth-visual__check">
                <span class="auth-visual__check-icon" aria-hidden="true">✓</span>
                Check history &amp; results
            </div>
            <div class="auth-visual__check">
                <span class="auth-visual__check-icon" aria-hidden="true">✓</span>
                Saved game wishlist
            </div>
        </div>
    </div>
@endsection

@section('content')
    <header class="auth-card__head">
        <span class="auth-card__eyebrow">Sign in</span>
        <h1 class="auth-card__title">Welcome back</h1>
        <p class="auth-card__subtitle">Sign in to save your PC specs and check compatibility faster.</p>
    </header>

    <form class="auth-form" data-auth-form
        data-success-message="Sign-in is a frontend prototype — no authentication happens.">
        <div class="auth-card__field">
            <label class="auth-label" for="email">Email</label>
            <div class="field auth-field" style="display:block;">
                <input class="input" id="email" name="email" type="email" placeholder="you@example.com"
                    autocomplete="email" required />
                <span class="auth-field__error">Please enter a valid email address.</span>
            </div>
        </div>

        <div class="auth-card__field">
            <div class="auth-label">
                <label for="password">Password</label>
                <a href="/forgot-password" class="auth-label__link">Forgot password?</a>
            </div>
            <div class="field auth-field" style="display:block;">
                <div class="auth-input-group">
                    <input class="input" id="password" name="password" type="password" placeholder="••••••••"
                        autocomplete="current-password" required />
                    <button type="button" class="auth-input-group__toggle" data-toggle-pw="password"
                        aria-label="Show password" aria-pressed="false">
                        <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 3l18 18" />
                            <path d="M10.6 6.1A10.9 10.9 0 0 1 12 6c6.5 0 10 7 10 7a16 16 0 0 1-3.4 3.9" />
                            <path d="M6.7 6.7A15.5 15.5 0 0 0 2 13s3.5 7 10 7a10.7 10.7 0 0 0 5.3-1.4" />
                            <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                        </svg>
                    </button>
                </div>
                <span class="auth-field__error">Please enter your password.</span>
            </div>
        </div>

        <div class="auth-row">
            <label class="checkbox">
                <input type="checkbox" name="remember" value="1" />
                Remember me on this device
            </label>
        </div>

        <button type="submit" class="btn btn--primary auth-submit">Sign in</button>

        <div class="auth-divider">or continue with</div>

        <div class="social-buttons">
            <button type="button" class="social-btn" data-social="Google">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M22 12c0-.7-.06-1.4-.18-2H12v3.8h5.6a4.8 4.8 0 0 1-2.1 3.1v2.6h3.4A10 10 0 0 0 22 12z"
                        fill="#4285F4" />
                    <path d="M12 22a10 10 0 0 0 6.9-2.5l-3.4-2.6a6 6 0 0 1-9-3.2H3v2.7A10 10 0 0 0 12 22z" fill="#34A853" />
                    <path d="M6.6 13.7a6 6 0 0 1 0-3.4V7.6H3a10 10 0 0 0 0 8.8l3.6-2.7z" fill="#FBBC05" />
                    <path d="M12 5.5c1.4 0 2.7.5 3.7 1.4l2.8-2.8A10 10 0 0 0 3 7.6l3.6 2.7A6 6 0 0 1 12 5.5z"
                        fill="#EA4335" />
                </svg>
                Google
            </button>
            <button type="button" class="social-btn" data-social="Steam">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path
                        d="M12 2a10 10 0 0 0-10 9.8l5.3 2.2a2.8 2.8 0 0 1 1.6-.5l2.4-3.4v-.1a3.8 3.8 0 1 1 3.8 3.8h-.1l-3.4 2.4a2.8 2.8 0 0 1-5.4 1l-3.8-1.6A10 10 0 1 0 12 2z" />
                    <circle cx="15.5" cy="8.5" r="2.5" fill="var(--surface-1)" />
                </svg>
                Steam
            </button>
        </div>

        <p class="auth-note">Prototype only — no data is stored or sent.</p>
    </form>

    <p class="auth-switch">
        Don't have an account? <a href="/register">Create one</a>
    </p>
@endsection