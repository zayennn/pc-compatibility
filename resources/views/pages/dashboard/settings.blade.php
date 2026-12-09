@extends('layouts.dashboard')

@section('title', 'Account settings — Dashboard')
@section('breadcrumb', 'Settings')
@section('page_title', 'Account settings')
@section('page_subtitle', 'Preferences, notifications, and privacy. Changes are prototype-only.')

@section('content')

    <div data-settings-tabs>

        <div class="settings-tabs" role="tablist">
            <button role="tab" class="settings-tab" data-tab="theme" aria-selected="true">Theme</button>
            <button role="tab" class="settings-tab" data-tab="notifications" aria-selected="false">Notifications</button>
            <button role="tab" class="settings-tab" data-tab="privacy" aria-selected="false">Privacy</button>
            <button role="tab" class="settings-tab" data-tab="account" aria-selected="false">Preferences</button>
        </div>

        {{-- THEME --}}
        <div class="settings-panel" data-settings-panel="theme">
            <div class="settings-group">
                <div class="settings-group__title">Appearance</div>
                <div class="settings-group__desc">Choose how RigMatch looks on your device. Prototype — nothing is
                    persisted.</div>

                <div class="theme-cards" data-theme-cards>
                    <button type="button" class="theme-card" data-theme="dark" aria-pressed="true">
                        <div class="theme-card__preview theme-card__preview--dark"></div>
                        <div class="theme-card__label">Dark</div>
                    </button>
                    <button type="button" class="theme-card" data-theme="darker" aria-pressed="false">
                        <div class="theme-card__preview theme-card__preview--darker"></div>
                        <div class="theme-card__label">Darker</div>
                    </button>
                    <button type="button" class="theme-card" data-theme="auto" aria-pressed="false">
                        <div class="theme-card__preview theme-card__preview--auto"></div>
                        <div class="theme-card__label">System</div>
                    </button>
                </div>
            </div>
        </div>

        {{-- NOTIFICATIONS --}}
        <div class="settings-panel" data-settings-panel="notifications">
            <div class="settings-group">
                <div class="settings-group__title">Email notifications</div>
                <div class="settings-group__desc">Choose which emails you receive.</div>

                <div class="settings-row">
                    <div>
                        <div class="settings-row__label">Weekly compatibility digest</div>
                        <div class="settings-row__desc">A short summary of your new checks and library changes.</div>
                    </div>
                    <label class="switch"><input type="checkbox" checked data-settings-toggle="Weekly digest"></label>
                </div>
                <div class="settings-row">
                    <div>
                        <div class="settings-row__label">New game releases</div>
                        <div class="settings-row__desc">Get notified when a game on your wishlist releases.</div>
                    </div>
                    <label class="switch"><input type="checkbox" data-settings-toggle="New releases"></label>
                </div>
                <div class="settings-row">
                    <div>
                        <div class="settings-row__label">Compatibility alerts</div>
                        <div class="settings-row__desc">Notify me when a game I saved gets new requirements.</div>
                    </div>
                    <label class="switch"><input type="checkbox" checked
                            data-settings-toggle="Compatibility alerts"></label>
                </div>
            </div>

            <div class="settings-group">
                <div class="settings-group__title">In-app notifications</div>
                <div class="settings-group__desc">Toast-style notifications inside the app.</div>

                <div class="settings-row">
                    <div>
                        <div class="settings-row__label">Show toasts</div>
                        <div class="settings-row__desc">Enable inline notifications for actions like saving a game.</div>
                    </div>
                    <label class="switch"><input type="checkbox" checked data-settings-toggle="Toasts"></label>
                </div>
                <div class="settings-row">
                    <div>
                        <div class="settings-row__label">Sounds</div>
                        <div class="settings-row__desc">Play a short sound when a check completes.</div>
                    </div>
                    <label class="switch"><input type="checkbox" data-settings-toggle="Sounds"></label>
                </div>
            </div>
        </div>

        {{-- PRIVACY --}}
        <div class="settings-panel" data-settings-panel="privacy">
            <div class="settings-group">
                <div class="settings-group__title">Profile visibility</div>
                <div class="settings-group__desc">Control what other players can see.</div>

                <div class="settings-row">
                    <div>
                        <div class="settings-row__label">Public profile</div>
                        <div class="settings-row__desc">Allow other users to view your profile and saved games.</div>
                    </div>
                    <label class="switch"><input type="checkbox" checked data-settings-toggle="Public profile"></label>
                </div>
                <div class="settings-row">
                    <div>
                        <div class="settings-row__label">Show saved games</div>
                        <div class="settings-row__desc">Display your saved game library on your public profile.</div>
                    </div>
                    <label class="switch"><input type="checkbox" data-settings-toggle="Saved games visible"></label>
                </div>
                <div class="settings-row">
                    <div>
                        <div class="settings-row__label">Show check history</div>
                        <div class="settings-row__desc">Display your check history on your public profile.</div>
                    </div>
                    <label class="switch"><input type="checkbox" data-settings-toggle="History visible"></label>
                </div>
            </div>

            <div class="settings-group">
                <div class="settings-group__title">Data</div>
                <div class="settings-group__desc">Export or delete your account data.</div>

                <div class="settings-row">
                    <div>
                        <div class="settings-row__label">Download my data</div>
                        <div class="settings-row__desc">Get a copy of your profile, saved games, and history.</div>
                    </div>
                    <button type="button" class="btn btn--secondary btn--sm"
                        onclick="window.showToast('Data export is a frontend prototype — nothing happens.', 'warning');">Export</button>
                </div>
                <div class="settings-row">
                    <div>
                        <div class="settings-row__label">Clear check history</div>
                        <div class="settings-row__desc">Permanently delete all past compatibility checks.</div>
                    </div>
                    <button type="button" class="btn btn--outline btn--sm"
                        onclick="window.showToast('History clearing is a prototype — nothing is deleted.', 'warning');">Clear</button>
                </div>
            </div>
        </div>

        {{-- PREFERENCES --}}
        <div class="settings-panel" data-settings-panel="account">
            <form data-settings-form>
                <div class="settings-group">
                    <div class="settings-group__title">General preferences</div>
                    <div class="settings-group__desc">Language, timezone, and default landing page.</div>

                    <div class="settings-row">
                        <div>
                            <div class="settings-row__label">Language</div>
                            <div class="settings-row__desc">App interface language.</div>
                        </div>
                        <select class="select" style="width:auto;height:36px;">
                            <option>English</option>
                            <option>Español</option>
                            <option>Deutsch</option>
                            <option>日本語</option>
                        </select>
                    </div>

                    <div class="settings-row">
                        <div>
                            <div class="settings-row__label">Timezone</div>
                            <div class="settings-row__desc">Used for dates and notifications.</div>
                        </div>
                        <select class="select" style="width:auto;height:36px;">
                            <option>UTC</option>
                            <option>UTC−05:00 (EST)</option>
                            <option>UTC+00:00 (GMT)</option>
                            <option>UTC+01:00 (CET)</option>
                            <option>UTC+09:00 (JST)</option>
                        </select>
                    </div>

                    <div class="settings-row">
                        <div>
                            <div class="settings-row__label">Default landing page</div>
                            <div class="settings-row__desc">Where you land after signing in.</div>
                        </div>
                        <select class="select" style="width:auto;height:36px;">
                            <option>Dashboard</option>
                            <option>Explore games</option>
                            <option>Can I run it?</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap;margin-top: var(--space-4);">
                    <button type="button" class="btn btn--ghost">Discard</button>
                    <button type="submit" class="btn btn--primary">Save preferences</button>
                </div>
            </form>
        </div>

    </div>

@endsection