@extends('layouts.app')

@section('title', 'Contact — RigMatch.gg')
@section('meta_description', 'Get in touch with the RigMatch team.')

@section('page_styles')
    <link rel="stylesheet" href="{{ asset('css/pages/info.css') }}" />
@endsection

@push('body_attrs')
    data-page="info-contact"
@endpush

@section('content')

    <section class="info-intro">
        <div class="container">
            <div class="info-intro__inner">
                <div>
                    <span class="page__eyebrow">Contact</span>
                    <h1 class="info-intro__title">Get in <em>touch</em>.</h1>
                    <p class="info-intro__lede">
                        Found a bug? Have a feature idea? Want to say hi? We read everything. This form is a
                        frontend prototype — nothing is sent — but the intent is real.
                    </p>
                </div>

                <div class="info-intro__aside">
                    <div class="info-intro__aside-item">
                        <span class="info-intro__aside-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg>
                        </span>
                        Replies usually within 1–2 business days
                    </div>
                    <div class="info-intro__aside-item">
                        <span class="info-intro__aside-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M4 4h16v16H4z" />
                                <path d="m4 6 8 6 8-6" />
                            </svg>
                        </span>
                        hello@rigmatch.gg
                    </div>
                    <div class="info-intro__aside-item">
                        <span class="info-intro__aside-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M3 12h18M12 3c2.5 3 4 6 4 9s-1.5 6-4 9c-2.5-3-4-6-4-9s1.5-6 4-9z" />
                            </svg>
                        </span>
                        Remote-first, worldwide
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="info-section">
        <div class="container">
            <div class="contact-grid">

                {{-- FORM --}}
                <form class="contact-form" data-contact-form>
                    <div class="contact-form__head">
                        <h2 class="contact-form__title">Send us a message</h2>
                        <p class="contact-form__desc">Fill in the details below and we'll route it to the right place.</p>
                    </div>

                    <div class="contact-form__body">
                        <div class="contact-form__row">
                            <div class="field">
                                <label class="field__label" for="contact-name">Your name</label>
                                <input class="input" id="contact-name" name="name" type="text" placeholder="Jane Doe"
                                    required />
                                <span class="field__error">Please enter your name.</span>
                            </div>
                            <div class="field">
                                <label class="field__label" for="contact-email">Email</label>
                                <input class="input" id="contact-email" name="email" type="email"
                                    placeholder="you@example.com" required />
                                <span class="field__error">Please enter a valid email address.</span>
                            </div>
                        </div>

                        <div class="field">
                            <label class="field__label" for="contact-subject">Subject</label>
                            <select class="select" id="contact-subject" name="subject" required>
                                <option value="">Choose a subject…</option>
                                <optgroup label="Support">
                                    <option value="bug">Report a bug</option>
                                    <option value="account">Account issue</option>
                                    <option value="data">Data correction</option>
                                </optgroup>
                                <optgroup label="Business">
                                    <option value="partnership">Partnership inquiry</option>
                                    <option value="press">Press &amp; media</option>
                                    <option value="advertising">Advertising</option>
                                </optgroup>
                                <optgroup label="Other">
                                    <option value="feedback">General feedback</option>
                                    <option value="other">Something else</option>
                                </optgroup>
                            </select>
                            <span class="field__error">Please choose a subject.</span>
                        </div>

                        <div class="field">
                            <label class="field__label" for="contact-message">Message</label>
                            <textarea class="textarea" id="contact-message" name="message"
                                placeholder="Tell us what's on your mind (at least 20 characters)…" required minlength="20"
                                style="min-height: 160px;"></textarea>
                            <span class="field__hint">Please don't include passwords or sensitive personal
                                information.</span>
                            <span class="field__error">Please write a message of at least 20 characters.</span>
                        </div>

                        <div class="contact-form__actions">
                            <span class="contact-form__note">Prototype only — no data is sent.</span>
                            <button type="submit" class="btn btn--primary">
                                Send message
                                <span class="btn__icon" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.5">
                                        <path d="m22 2-7 20-4-9-9-4 20-7z" />
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>
                </form>

                {{-- INFO SIDE --}}
                <aside class="contact-info">
                    <div class="contact-card">
                        <div class="contact-card__title">Contact</div>
                        <div class="contact-card__item">
                            <span class="contact-card__icon" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M4 4h16v16H4z" />
                                    <path d="m4 6 8 6 8-6" />
                                </svg>
                            </span>
                            <div>
                                <strong>General inquiries</strong>
                                <a href="mailto:hello@rigmatch.gg">hello@rigmatch.gg</a>
                            </div>
                        </div>
                        <div class="contact-card__item">
                            <span class="contact-card__icon" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M12 2v20M2 12h20" />
                                </svg>
                            </span>
                            <div>
                                <strong>Press &amp; partnerships</strong>
                                <a href="mailto:press@rigmatch.gg">press@rigmatch.gg</a>
                            </div>
                        </div>
                        <div class="contact-card__item">
                            <span class="contact-card__icon" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg>
                            </span>
                            <div>
                                <strong>Response time</strong>
                                1–2 business days
                            </div>
                        </div>
                    </div>

                    <div class="contact-card">
                        <div class="contact-card__title">Follow along</div>
                        <div class="contact-social">
                            <a href="#" aria-label="Twitter / X" data-social="Twitter">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"
                                    aria-hidden="true">
                                    <path d="M18 3h3l-7 8 8 10h-6l-5-6-5 6H3l8-9L3 3h6l4 5z" />
                                </svg>
                            </a>
                            <a href="#" aria-label="GitHub" data-social="GitHub">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"
                                    aria-hidden="true">
                                    <path
                                        d="M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-1.7c-2.8.6-3.4-1.3-3.4-1.3-.5-1.2-1.1-1.5-1.1-1.5-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.3 1.1 2.9.8.1-.7.4-1.1.6-1.4-2.2-.2-4.6-1.1-4.6-5 0-1.1.4-2 1-2.7-.1-.3-.4-1.3.1-2.7 0 0 .8-.3 2.7 1a9.4 9.4 0 0 1 5 0c1.9-1.3 2.7-1 2.7-1 .5 1.4.2 2.4.1 2.7.6.7 1 1.6 1 2.7 0 3.9-2.4 4.8-4.6 5 .4.3.7 1 .7 2v2.9c0 .3.2.6.7.5A10 10 0 0 0 12 2z" />
                                </svg>
                            </a>
                            <a href="#" aria-label="Discord" data-social="Discord">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"
                                    aria-hidden="true">
                                    <path
                                        d="M20.3 4.4A19.3 19.3 0 0 0 15.5 3l-.3.6a17.5 17.5 0 0 1 4.3 1.3 15.6 15.6 0 0 0-4.4-1.3 13.5 13.5 0 0 0-2.1-.2 13.5 13.5 0 0 0-2.1.2 15.6 15.6 0 0 0-4.4 1.3A17.5 17.5 0 0 1 8.8 3.6L8.5 3a19.3 19.3 0 0 0-4.8 1.4C1 8.5.4 12.4.7 16.3a19.1 19.1 0 0 0 5.8 3l.7-1.2a12.7 12.7 0 0 1-1.9-.9l.5-.4a13.6 13.6 0 0 0 12.4 0l.5.4c-.6.4-1.2.7-1.9.9l.7 1.2a19.1 19.1 0 0 0 5.8-3c.4-4.5-.6-8.3-3-11.9zM9 13.9c-.9 0-1.7-.9-1.7-2s.8-2 1.7-2 1.7.9 1.7 2-.8 2-1.7 2zm6 0c-.9 0-1.7-.9-1.7-2s.8-2 1.7-2 1.7.9 1.7 2-.8 2-1.7 2z" />
                                </svg>
                            </a>
                            <a href="#" aria-label="YouTube" data-social="YouTube">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"
                                    aria-hidden="true">
                                    <path
                                        d="M23 7.5a3 3 0 0 0-2.1-2.1C19 4.9 12 4.9 12 4.9s-7 0-8.9.5A3 3 0 0 0 1 7.5C.5 9.4.5 12 .5 12s0 2.6.5 4.5a3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1c.5-1.9.5-4.5.5-4.5s0-2.6-.5-4.5zM9.8 15.5v-7l6 3.5-6 3.5z" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="contact-card" style="background: var(--accent-dim); border-color: var(--border-accent);">
                        <div class="contact-card__title" style="color: var(--accent);">Note</div>
                        <p class="contact-card__item" style="color: var(--text-primary); font-weight: 500;">
                            This build is a frontend prototype. The form validates locally and shows a toast,
                            but no message is ever sent and no data is stored.
                        </p>
                    </div>
                </aside>

            </div>
        </div>
    </section>

@endsection