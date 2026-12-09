@extends('layouts.dashboard')

@section('title', 'Profile — Dashboard')
@section('breadcrumb', 'Profile')
@section('page_title', 'Profile')
@section('page_subtitle', 'Your public identity on RigMatch.gg. Changes are prototype-only.')

@section('dashboard_header_actions')
    <a href="{{ route('dashboard.settings') }}" class="btn btn--secondary btn--sm">
        Account settings
    </a>
@endsection

@section('content')

    <div class="profile-shell" data-profile-page>

        {{-- ============================================================
       LEFT COLUMN — MAIN FORM
       ============================================================ --}}
        <div>

            {{-- Avatar block --}}
            <div class="profile-avatar">
                <div class="profile-avatar__preview" data-avatar-preview aria-hidden="true">PW</div>
                <div class="profile-avatar__meta">
                    <div class="profile-avatar__name" data-profile-name>Player One</div>
                    <div class="profile-avatar__sub">
                        Member since February 2022 · 248 checks performed · 42 games saved
                    </div>
                    <div class="profile-avatar__controls">
                        <button type="button" class="btn btn--secondary btn--sm" data-toggle-avatar-picker
                            aria-expanded="false">
                            Change avatar
                        </button>
                        <button type="button" class="btn btn--ghost btn--sm"
                            onclick="window.showToast('Avatar upload is a frontend prototype — nothing was uploaded.', 'warning');">
                            Upload image
                        </button>
                    </div>
                </div>

                {{-- Avatar color picker --}}
                <div class="avatar-picker" data-avatar-picker>
                    <button type="button" class="avatar-picker__swatch"
                        data-avatar-swatch="linear-gradient(160deg, #2a2440, #0c0a18)" aria-pressed="true"
                        aria-label="Purple avatar"></button>
                    <button type="button" class="avatar-picker__swatch"
                        data-avatar-swatch="linear-gradient(160deg, #3d2424, #140808)" aria-pressed="false"
                        aria-label="Red avatar" style="background: linear-gradient(160deg, #3d2424, #140808);"></button>
                    <button type="button" class="avatar-picker__swatch"
                        data-avatar-swatch="linear-gradient(160deg, #2a1f3a, #120a18)" aria-pressed="false"
                        aria-label="Violet avatar" style="background: linear-gradient(160deg, #2a1f3a, #120a18);"></button>
                    <button type="button" class="avatar-picker__swatch"
                        data-avatar-swatch="linear-gradient(160deg, #1f2d3a, #0a1418)" aria-pressed="false"
                        aria-label="Blue avatar" style="background: linear-gradient(160deg, #1f2d3a, #0a1418);"></button>
                    <button type="button" class="avatar-picker__swatch"
                        data-avatar-swatch="linear-gradient(160deg, #1a2d1a, #0a140a)" aria-pressed="false"
                        aria-label="Green avatar" style="background: linear-gradient(160deg, #1a2d1a, #0a140a);"></button>
                    <button type="button" class="avatar-picker__swatch"
                        data-avatar-swatch="linear-gradient(160deg, #3a2a1a, #140e08)" aria-pressed="false"
                        aria-label="Amber avatar" style="background: linear-gradient(160deg, #3a2a1a, #140e08);"></button>
                </div>
            </div>

            {{-- Main card with tabs --}}
            <div class="d-card">
                <div class="d-card__body">

                    {{-- Tabs --}}
                    <div class="profile-tabs" role="tablist">
                        <button class="profile-tab" data-profile-tab="profile" role="tab"
                            aria-selected="true">Profile</button>
                        <button class="profile-tab" data-profile-tab="social" role="tab" aria-selected="false">Social
                            links</button>
                        <button class="profile-tab" data-profile-tab="security" role="tab"
                            aria-selected="false">Security</button>
                    </div>

                    {{-- PANEL: PROFILE --}}
                    <div class="profile-panel is-active" data-profile-panel="profile" role="tabpanel">
                        <form data-profile-form data-success-message="Profile updated (prototype — not saved).">
                            <div class="dash-stack">

                                <div class="field">
                                    <label class="field__label" for="username">Username</label>
                                    <input class="input" id="username" name="username" type="text" value="player_one"
                                        required minlength="3" maxlength="24" autocomplete="username" />
                                    <span class="field__hint">3–24 characters. Letters, numbers, and underscores.</span>
                                    <span class="field__error">Please enter a valid username.</span>
                                </div>

                                <div class="field">
                                    <label class="field__label" for="display_name">Display name</label>
                                    <input class="input" id="display_name" name="display_name" type="text"
                                        value="Player One" required maxlength="48" autocomplete="name" />
                                    <span class="field__hint">Shown on your public profile.</span>
                                    <span class="field__error">Display name is required.</span>
                                </div>

                                <div class="field">
                                    <label class="field__label" for="email">Email</label>
                                    <input class="input" id="email" name="email" type="email"
                                        value="player@example.com" required autocomplete="email" />
                                    <span class="field__hint">Not visible to other players.</span>
                                    <span class="field__error">Please enter a valid email address.</span>
                                </div>

                                <div class="field">
                                    <label class="field__label" for="bio">Bio</label>
                                    <div class="bio-wrap">
                                        <textarea class="textarea" id="bio" name="bio" maxlength="280"
                                            placeholder="Tell other players a bit about yourself…" style="min-height: 110px;">Long-time PC gamer. Mostly RPGs and story-driven adventures. Currently saving for a new GPU.</textarea>
                                        <div class="bio-counter" data-bio-counter>0 / 280</div>
                                    </div>
                                    <span class="field__error">Bio must be 280 characters or fewer.</span>
                                </div>

                                <div
                                    style="display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap;padding-top:var(--space-3);border-top:1px solid var(--border-subtle);">
                                    <button type="reset" class="btn btn--ghost">Discard</button>
                                    <button type="submit" class="btn btn--primary">Save changes</button>
                                </div>

                            </div>
                        </form>
                    </div>

                    {{-- PANEL: SOCIAL --}}
                    <div class="profile-panel" data-profile-panel="social" role="tabpanel">
                        <form data-profile-form data-success-message="Social links updated (prototype — not saved).">
                            <div class="dash-stack">

                                <div class="field">
                                    <label class="field__label" for="website">Website</label>
                                    <div class="social-input">
                                        <span class="social-input__icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="9" />
                                                <path
                                                    d="M3 12h18M12 3c2.5 3 4 6 4 9s-1.5 6-4 9c-2.5-3-4-6-4-9s1.5-6 4-9z" />
                                            </svg>
                                        </span>
                                        <input id="website" name="website" type="url"
                                            placeholder="https://yoursite.com" />
                                    </div>
                                </div>

                                <div class="field">
                                    <label class="field__label" for="twitter">Twitter / X</label>
                                    <div class="social-input">
                                        <span class="social-input__icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M18 3h3l-7 8 8 10h-6l-5-6-5 6H3l8-9L3 3h6l4 5z" />
                                            </svg>
                                        </span>
                                        <input id="twitter" name="twitter" type="text" placeholder="@yourhandle" />
                                    </div>
                                </div>

                                <div class="field">
                                    <label class="field__label" for="discord">Discord</label>
                                    <div class="social-input">
                                        <span class="social-input__icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M20.3 4.4A19.3 19.3 0 0 0 15.5 3l-.3.6a17.5 17.5 0 0 1 4.3 1.3 15.6 15.6 0 0 0-4.4-1.3 13.5 13.5 0 0 0-2.1-.2 13.5 13.5 0 0 0-2.1.2 15.6 15.6 0 0 0-4.4 1.3A17.5 17.5 0 0 1 8.8 3.6L8.5 3a19.3 19.3 0 0 0-4.8 1.4C1 8.5.4 12.4.7 16.3a19.1 19.1 0 0 0 5.8 3l.7-1.2a12.7 12.7 0 0 1-1.9-.9l.5-.4a13.6 13.6 0 0 0 12.4 0l.5.4c-.6.4-1.2.7-1.9.9l.7 1.2a19.1 19.1 0 0 0 5.8-3c.4-4.5-.6-8.3-3-11.9zM9 13.9c-.9 0-1.7-.9-1.7-2s.8-2 1.7-2 1.7.9 1.7 2-.8 2-1.7 2zm6 0c-.9 0-1.7-.9-1.7-2s.8-2 1.7-2 1.7.9 1.7 2-.8 2-1.7 2z" />
                                            </svg>
                                        </span>
                                        <input id="discord" name="discord" type="text"
                                            placeholder="username#0000" />
                                    </div>
                                </div>

                                <div class="field">
                                    <label class="field__label" for="steam">Steam profile</label>
                                    <div class="social-input">
                                        <span class="social-input__icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M12 2a10 10 0 0 0-10 9.8l5.3 2.2a2.8 2.8 0 0 1 1.6-.5l2.4-3.4v-.1a3.8 3.8 0 1 1 3.8 3.8h-.1l-3.4 2.4a2.8 2.8 0 0 1-5.4 1l-3.8-1.6A10 10 0 1 0 12 2z" />
                                            </svg>
                                        </span>
                                        <input id="steam" name="steam" type="text"
                                            placeholder="https://steamcommunity.com/id/..." />
                                    </div>
                                </div>

                                <div
                                    style="display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap;padding-top:var(--space-3);border-top:1px solid var(--border-subtle);">
                                    <button type="reset" class="btn btn--ghost">Discard</button>
                                    <button type="submit" class="btn btn--primary">Save social links</button>
                                </div>

                            </div>
                        </form>
                    </div>

                    {{-- PANEL: SECURITY --}}
                    <div class="profile-panel" data-profile-panel="security" role="tabpanel">
                        <form data-profile-form data-success-message="Password change is a prototype — nothing was saved.">
                            <div class="dash-stack">

                                <div class="security-block">
                                    <div class="security-block__head">
                                        <div>
                                            <div class="security-block__title">Password</div>
                                            <div class="security-block__desc">Last changed 3 months ago. Choose a strong,
                                                unique password.</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="field">
                                    <label class="field__label" for="current_password">Current password</label>
                                    <input class="input" id="current_password" name="current_password" type="password"
                                        placeholder="••••••••" required autocomplete="current-password" />
                                    <span class="field__error">Please enter your current password.</span>
                                </div>

                                <div class="field">
                                    <label class="field__label" for="new_password">New password</label>
                                    <input class="input" id="new_password" name="new_password" type="password"
                                        placeholder="At least 8 characters" required minlength="8"
                                        autocomplete="new-password" />
                                    <span class="field__hint">Use at least 8 characters with a mix of letters, numbers, and
                                        symbols.</span>
                                    <span class="field__error">Password must be at least 8 characters.</span>
                                </div>

                                <div class="field">
                                    <label class="field__label" for="confirm_password">Confirm new password</label>
                                    <input class="input" id="confirm_password" name="confirm_password" type="password"
                                        placeholder="Repeat your password" required data-match="new_password"
                                        autocomplete="new-password" />
                                    <span class="field__error">Passwords don't match.</span>
                                </div>

                                <div
                                    style="display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap;padding-top:var(--space-3);border-top:1px solid var(--border-subtle);">
                                    <button type="reset" class="btn btn--ghost">Discard</button>
                                    <button type="submit" class="btn btn--primary">Update password</button>
                                </div>

                            </div>
                        </form>
                    </div>

                </div>
            </div>

        </div>

        {{-- ============================================================
       RIGHT COLUMN — SIDEBAR
       ============================================================ --}}
        <aside class="dash-stack">

            {{-- Account info --}}
            <div class="d-card">
                <div class="d-card__head">
                    <div class="d-card__title">Account</div>
                </div>
                <div class="d-card__body">
                    <div class="dash-stack">
                        <div>
                            <div class="settings-row__label">Member since</div>
                            <div class="settings-row__desc">February 2022</div>
                        </div>
                        <div>
                            <div class="settings-row__label">Total checks</div>
                            <div class="settings-row__desc">248</div>
                        </div>
                        <div>
                            <div class="settings-row__label">Saved games</div>
                            <div class="settings-row__desc">42</div>
                        </div>
                        <div>
                            <div class="settings-row__label">Profile visibility</div>
                            <div class="settings-row__desc">Public</div>
                        </div>
                        <hr style="border:0;border-top:1px solid var(--border-subtle);margin:0;">
                        <a href="{{ route('dashboard.settings') }}" class="btn btn--secondary btn--block">Account
                            settings</a>
                    </div>
                </div>
            </div>

            {{-- Sessions --}}
            <div class="d-card">
                <div class="d-card__head">
                    <div>
                        <div class="d-card__title">Active sessions</div>
                        <div class="d-card__sub">Devices signed into your account</div>
                    </div>
                </div>
                <div class="d-card__body">
                    <div class="session-list">
                        <div class="session-item">
                            <div class="session-item__icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="4" width="20" height="14" rx="2" />
                                    <path d="M8 22h8M12 18v4" />
                                </svg>
                            </div>
                            <div class="session-item__body">
                                <div class="session-item__title">
                                    Chrome on Windows
                                    <span class="session-item__current">This device</span>
                                </div>
                                <div class="session-item__meta">Jakarta, Indonesia · just now</div>
                            </div>
                        </div>

                        <div class="session-item">
                            <div class="session-item__icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <rect x="5" y="2" width="14" height="20" rx="2" />
                                    <path d="M12 18h.01" />
                                </svg>
                            </div>
                            <div class="session-item__body">
                                <div class="session-item__title">Safari on iPhone</div>
                                <div class="session-item__meta">Jakarta, Indonesia · 2 days ago</div>
                            </div>
                            <button type="button" class="btn btn--ghost btn--sm" data-revoke-session>Revoke</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Danger zone --}}
            <div class="d-card danger-card">
                <div class="d-card__head">
                    <div class="d-card__title">Danger zone</div>
                </div>
                <div class="d-card__body">
                    <p class="settings-row__desc" style="margin-bottom:12px;">
                        Deleting your account is permanent. All saved games, check history, and profile data will be
                        removed.
                    </p>
                    <button type="button" class="btn btn--outline btn--block" data-open-delete-account>
                        Delete account
                    </button>
                </div>
            </div>

        </aside>

    </div>

    {{-- ============================================================
     DELETE ACCOUNT MODAL
     ============================================================ --}}
    <div class="modal" id="delete-account-modal" aria-hidden="true" role="dialog"
        aria-labelledby="delete-account-title">
        <div class="modal__backdrop" data-modal-close></div>
        <div class="modal__dialog">
            <div class="modal__header">
                <h2 class="modal__title" id="delete-account-title" style="color: var(--status-danger);">Delete account
                </h2>
                <button class="modal__close" data-modal-close aria-label="Close">✕</button>
            </div>
            <div class="modal__body">
                <p style="color: var(--text-secondary); line-height: 1.5;">
                    This action is <strong style="color: var(--text-primary);">permanent</strong> and cannot be undone.
                    All your saved games, check history, profile data, and preferences will be removed.
                </p>
                <div class="field" style="margin-top: var(--space-4);">
                    <label class="field__label" for="delete-confirm">Type <strong
                            style="color: var(--status-danger);">DELETE</strong> to confirm</label>
                    <input class="input" id="delete-confirm" type="text" placeholder="DELETE" autocomplete="off" />
                </div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn--ghost" data-modal-close>Cancel</button>
                <button type="button" class="btn btn--primary" data-confirm-delete
                    style="background: var(--status-danger); border-color: var(--status-danger);">
                    Delete my account
                </button>
            </div>
        </div>
    </div>

@endsection