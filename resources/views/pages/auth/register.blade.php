@extends('layouts.auth')

@section('title', 'Create account — RigMatch.gg')

@push('body_attrs')
    data-page="auth-register"
@endpush

@section('auth_aside')
    <span class="auth-aside__eyebrow">
        <span class="auth-aside__eyebrow-dot" aria-hidden="true"></span>
        Create your account
    </span>

    <h2 class="auth-aside__quote">
        One saved rig. <em>Every compatibility check, solved.</em>
    </h2>
    <p class="auth-aside__desc">
        Free to create. No credit card. Frontend prototype — nothing is stored.
    </p>

    <div class="auth-visual">
        <div class="auth-visual__profile">
            <div class="auth-visual__avatar" aria-hidden="true">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.6">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8" />
                </svg>
                <span class="auth-visual__avatar-plus">+</span>
            </div>
            <div class="auth-visual__profile-name">New player</div>
            <div class="auth-visual__profile-meta">Ready to check compatibility</div>
        </div>
    </div>
@endsection

@section('content')
    <header class="auth-card__head">
        <span class="auth-card__eyebrow">Create account</span>
        <h1 class="auth-card__title">Set up your profile</h1>
        <p class="auth-card__subtitle">It's free, no credit card, and you can save your PC specs right after.</p>
    </header>

    <form class="auth-form" data-auth-form
        data-success-message="Registration is a frontend prototype — no account was created.">
        <div class="auth-card__field">
            <label class="auth-label" for="username">Username</label>
            <div class="field auth-field" style="display:block;">
                <input class="input" id="username" name="username" type="text" placeholder="player_one"
                    autocomplete="username" required minlength="3" />
                <span class="auth-field__error">Please choose a username.</span>
            </div>
        </div>

        <div class="auth-card__field">
            <label class="auth-label" for="email">Email</label>
            <div class="field auth-field" style="display:block;">
                <input class="input" id="email" name="email" type="email" placeholder="you@example.com"
                    autocomplete="email" required />
                <span class="auth-field__error">Please enter a valid email address.</span>
            </div>
        </div>

        <div class="auth-card__field">
            <label class="auth-label" for="password">Password</label>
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
            <label class="auth-label" for="password_confirm">Confirm password</label>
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

        <div class="auth-card__field">
            <div class="field auth-field" style="display:block;">
                <label class="checkbox">
                    <input type="checkbox" name="terms" required />
                    I agree to the <a href="#" class="text-accent">Terms of Service</a> and <a href="#"
                        class="text-accent">Privacy Policy</a>.
                </label>
                <span class="auth-field__error">You must accept the terms to continue.</span>
            </div>
        </div>

        <button type="submit" class="btn btn--primary auth-submit">Create account</button>

        <p class="auth-note">Prototype only — no account is created, no data is stored.</p>
    </form>

    <p class="auth-switch">
        Already have an account? <a href="/login">Sign in</a>
    </p>
@endsection