@extends('layouts.admin')

@section('title', 'System — Admin')
@section('breadcrumb', 'Configuration')
@section('page_title', 'System configuration')
@section('page_subtitle', 'Platform-wide settings, feature toggles, and maintenance mode.')

@section('content')

    <form data-admin-system-form>
        <div class="ad-grid ad-grid--2">

            {{-- PLATFORM --}}
            <div class="ad-card">
                <div class="ad-card__head">
                    <div class="ad-card__title">Platform</div>
                </div>
                <div class="ad-card__body">
                    <div style="display:grid;gap:var(--space-4);">
                        <div class="field">
                            <label class="field__label">Site name</label>
                            <input class="input" type="text" value="RigMatch.gg" />
                        </div>
                        <div class="field">
                            <label class="field__label">Support email</label>
                            <input class="input" type="email" value="hello@rigmatch.gg" />
                        </div>
                        <div class="field">
                            <label class="field__label">Default locale</label>
                            <select class="select">
                                <option selected>English</option>
                                <option>Español</option>
                                <option>Deutsch</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FEATURE FLAGS --}}
            <div class="ad-card">
                <div class="ad-card__head">
                    <div class="ad-card__title">Feature flags</div>
                </div>
                <div class="ad-card__body">
                    <div style="display:grid;gap:0;">

                        @php
                            $flags = [
                                [
                                    'label' => 'Public registration',
                                    'desc' => 'Allow new users to create accounts',
                                    'on' => true,
                                ],
                                [
                                    'label' => 'Compatibility checker',
                                    'desc' => 'Enable the Can I Run It page',
                                    'on' => true,
                                ],
                                [
                                    'label' => 'Compare page',
                                    'desc' => 'Enable side-by-side PC comparison',
                                    'on' => true,
                                ],
                                [
                                    'label' => 'Maintenance mode',
                                    'desc' => 'Show maintenance page to all visitors',
                                    'on' => false,
                                ],
                            ];
                        @endphp

                        @foreach ($flags as $f)
                            <div
                                style="display:flex;align-items:center;justify-content:space-between;gap:var(--space-3);padding:var(--space-3) 0;border-bottom:1px solid var(--border-subtle);">
                                <div>
                                    <div
                                        style="font-size:var(--fs-sm);font-weight:var(--fw-medium);color:var(--text-primary);">
                                        {{ $f['label'] }}</div>
                                    <div style="font-size:var(--fs-xs);color:var(--text-muted);margin-top:2px;">
                                        {{ $f['desc'] }}</div>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" {{ $f['on'] ? 'checked' : '' }}
                                        onchange="window.showToast('{{ $f['label'] }} ' + (this.checked ? 'enabled' : 'disabled') + ' (prototype).', 'success');" />
                                </label>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

        </div>

        <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:var(--space-4);">
            <button type="reset" class="btn btn--ghost">Reset</button>
            <button type="submit" class="btn btn--admin">Save configuration</button>
        </div>

    </form>

    {{-- SUPPORT LINKS --}}
    <div class="ad-card" style="margin-top:var(--space-5);">
        <div class="ad-card__head">
            <div class="ad-card__title">Resources</div>
        </div>
        <div class="ad-card__body">
            <div style="display:flex;gap:var(--space-2);flex-wrap:wrap;">
                <a href="#" class="btn btn--secondary btn--sm">Audit log</a>
                <a href="#" class="btn btn--secondary btn--sm">Background jobs</a>
                <a href="#" class="btn btn--secondary btn--sm">Database backup</a>
                <a href="#" class="btn btn--secondary btn--sm">API keys</a>
                <a href="#" class="btn btn--ghost btn--sm">Read documentation</a>
            </div>
        </div>
    </div>

@endsection