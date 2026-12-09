@extends('layouts.auth')

@section('title', 'Reset password — RigMatch.gg')

@push('body_attrs')
    data-page="auth-reset"
@endpush

@section('auth_aside')
    <span class="auth-aside__eyebrow">
        <span class="auth-aside__eyebrow-dot" aria-hidden="true"></span>
        Set a new password
    </span>

    <h2 class="auth-aside__quote">
        Choose something <em>memorable and strong</em>.
    </h2>
    <p class="auth-aside__desc">
        Use at least 8 characters with a mix of letters, numbers, and symbols.
    </p>

    <div class="auth-visual">
        <div class="auth-visual__lock">
            <div class="auth-visual__lock-ring" aria-hidden="true">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.6">
                    <rect x="4" y="10" width="16" height="11" rx="2" />
                    <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                    <circle cx="12" cy="15.5" r="1.5" fill="currentColor" stroke="none" />
                </svg>
            </div>
            <span class="auth-visual__lock-text">New password required</span>
        </div>
    </div>
@endsection

@section('content')
    <header class="auth-card__head">
        <span class="auth-card__eyebrow">Reset password</span>
        <h1 class="auth-card__title">Set your new password</h1>
        <p class="auth-card__subtitle">Your reset link is valid for a limited time. Choose a strong password.</p>
    </header>

    <form class="auth-form" data-auth-form data-success-message="Password reset is a prototype — nothing was saved.">
        <div class="auth-card__field">
            <label class="auth-label" for="password">New password</label>
            <div class="field auth-field" style="display:block;">
                <div class="auth-input-group">
                    <input class="input" id="password" name="password" type="password" placeholder="At least 8 characters"
                        autocomplete="new-password" required minlength="8" />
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
                <div class="auth-pw-strength" data-pw-strength-for="password" data-strength="0">
                    <div class="auth-pw-strength__bars" aria-hidden="true">
                        <span class="auth-pw-strength__seg"></span>
                        <span class="auth-pw-strength__seg"></span>
                        <span class="auth-pw-strength__seg"></span>
                        <span class="auth-pw-strength__seg"></span>
                    </div>
                    <div class="auth-pw-strength__label" data-pw-label>Enter a password</div>
                </div>
                <span class="auth-field__error">Password must be at least 8 characters.</span>
            </div>
        </div>

        <div class="auth-card__field">
            <label class="auth-label" for="password_confirm">Confirm new password</label>
            <div class="field auth-field" style="display:block;">
                <div class="auth-input-group">
                    <input class="input" id="password_confirm" name="password_confirm" type="password"
                        placeholder="Repeat your password" autocomplete="new-password" required data-match="password" />
                    <button type="button" class="auth-input-group__toggle" data-toggle-pw="password_confirm"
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
                <span class="auth-field__error">Passwords don't match.</span>
            </div>
        </div>

        <button type="submit" class="btn btn--primary auth-submit">Update password</button>

        <p class="auth-note">
            Remembered your password? <a href="/login">Back to sign in</a>
        </p>
    </form>

    <p class="auth-switch">
        New to RigMatch? <a href="/register">Create an account</a>
    </p>
@endsection