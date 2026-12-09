@extends('layouts.auth')

@section('title', 'Forgot password — RigMatch.gg')

@push('body_attrs')
    data-page="auth-forgot"
@endpush

@section('auth_aside')
    <span class="auth-aside__eyebrow">
        <span class="auth-aside__eyebrow-dot" aria-hidden="true"></span>
        Password recovery
    </span>

    <h2 class="auth-aside__quote">
        We'll send a <em>reset link</em> to your inbox.
    </h2>
    <p class="auth-aside__desc">
        If the email matches an account, you'll receive instructions shortly.
        Prototype only — no email is actually sent.
    </p>

    <div class="auth-visual">
        <div class="auth-visual__mail" aria-hidden="true">
            <span class="auth-visual__mail-badge">Sent</span>
            <svg class="auth-visual__mail-icon" width="52" height="52" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.4">
                <rect x="3" y="5" width="18" height="14" rx="2" />
                <path d="m3 7 9 6 9-6" />
            </svg>
        </div>
    </div>
@endsection

@section('content')
    <header class="auth-card__head">
        <span class="auth-card__eyebrow">Forgot password</span>
        <h1 class="auth-card__title">Reset your password</h1>
        <p class="auth-card__subtitle">
            Enter the email address associated with your account and we'll send a reset link.
        </p>
    </header>

    <form class="auth-form" data-auth-form data-success-message="Reset instructions are a prototype — no email was sent.">
        <div class="auth-card__field">
            <label class="auth-label" for="email">Email</label>
            <div class="field auth-field" style="display:block;">
                <input class="input" id="email" name="email" type="email" placeholder="you@example.com"
                    autocomplete="email" required />
                <span class="auth-field__error">Please enter a valid email address.</span>
            </div>
        </div>

        <button type="submit" class="btn btn--primary auth-submit">Send reset link</button>

        <p class="auth-note">
            Remembered your password? <a href="/login">Back to sign in</a>
        </p>
    </form>

    <p class="auth-switch">
        Don't have an account? <a href="/register">Create one</a>
    </p>
@endsection