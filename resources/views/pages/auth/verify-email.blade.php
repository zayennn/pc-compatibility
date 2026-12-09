@extends('layouts.auth')

@section('title', 'Verify email — RigMatch.gg')

@push('body_attrs')
    data-page="auth-verify"
@endpush

@section('auth_aside')
    <span class="auth-aside__eyebrow">
        <span class="auth-aside__eyebrow-dot" aria-hidden="true"></span>
        Verify your email
    </span>

    <h2 class="auth-aside__quote">
        One last step to <em>unlock everything</em>.
    </h2>
    <p class="auth-aside__desc">
        Verifying your email keeps your account secure and lets you save your PC specs
        across devices.
    </p>

    <div class="auth-visual">
        <div class="auth-visual__mail" aria-hidden="true">
            <span class="auth-visual__mail-badge">Check inbox</span>
            <svg class="auth-visual__mail-icon" width="52" height="52" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.4">
                <rect x="3" y="5" width="18" height="14" rx="2" />
                <path d="m3 7 9 6 9-6" />
                <circle cx="19" cy="7" r="3" fill="var(--accent)" stroke="none" />
            </svg>
        </div>
    </div>
@endsection

@section('content')
    <div class="verify-card">
        <div class="verify-card__icon" aria-hidden="true">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                <rect x="3" y="5" width="18" height="14" rx="2" />
                <path d="m3 7 9 6 9-6" />
            </svg>
        </div>

        <h1 class="verify-card__title">Verify your email</h1>
        <p class="verify-card__desc">
            We sent a verification link to:
        </p>
        <div class="verify-card__email">you@example.com</div>
        <p class="verify-card__desc">
            Click the link in the email to activate your account.
            If you didn't receive it, check your spam folder or resend below.
        </p>

        <div class="verify-card__status">
            <span class="verify-card__status-dot" aria-hidden="true"></span>
            Awaiting verification
        </div>

        <div class="verify-card__actions">
            <button type="button" class="btn btn--primary btn--block" data-resend>
                Resend verification
            </button>
            <div class="verify-card__cooldown" data-resend-cooldown></div>
        </div>

        <a href="/login" class="btn btn--ghost btn--block">Back to sign in</a>

        <p class="auth-note" style="margin-top: var(--space-4);">
            Prototype only — no email is actually sent.
        </p>
    </div>
@endsection