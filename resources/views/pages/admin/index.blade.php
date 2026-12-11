@extends('layouts.admin')

@section('title', 'Admin overview — RigMatch.gg')
@section('breadcrumb', 'Overview')
@section('page_title', 'Admin overview')
@section('page_subtitle', 'Platform health, recent activity, and pending moderation.')

@section('admin_header_actions')
    <a href="{{ route('admin.games') }}" class="btn btn--admin btn--sm">Manage games</a>
@endsection

@section('page_meta')
    Last refreshed · just now
@endsection

@section('content')

    {{-- STATS --}}
    <div class="ad-grid ad-grid--4" style="margin-bottom: var(--space-4);">
        <div class="ad-stat ad-stat--admin">
            <span class="ad-stat__label">Total users</span>
            <span class="ad-stat__value">12,847</span>
            <span class="ad-stat__delta">↑ 214 this week</span>
        </div>
        <div class="ad-stat">
            <span class="ad-stat__label">Games indexed</span>
            <span class="ad-stat__value">18,412</span>
            <span class="ad-stat__delta">↑ 86 this week</span>
        </div>
        <div class="ad-stat">
            <span class="ad-stat__label">Checks today</span>
            <span class="ad-stat__value">3,204</span>
            <span class="ad-stat__delta ad-stat__delta--down">↓ 12% vs yesterday</span>
        </div>
        <div class="ad-stat">
            <span class="ad-stat__label">Open reports</span>
            <span class="ad-stat__value">17</span>
            <span class="ad-stat__delta ad-stat__delta--muted">5 high priority</span>
        </div>
    </div>

    <div class="ad-grid ad-grid--2" style="margin-bottom: var(--space-4);">

        {{-- ACTIVITY --}}
        <div class="ad-card">
            <div class="ad-card__head">
                <div>
                    <div class="ad-card__title">Recent admin activity</div>
                    <div class="ad-card__sub">Actions taken across the platform</div>
                </div>
                <a href="{{ route('admin.reports') }}" class="btn btn--ghost btn--sm">View reports →</a>
            </div>
            <div class="ad-activity">
                <div class="ad-activity__row">
                    <div class="ad-activity__icon" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M9 12l2 2 4-4" />
                            <circle cx="12" cy="12" r="9" />
                        </svg>
                    </div>
                    <div class="ad-activity__body">
                        <div class="ad-activity__text">Published <strong>Hades II</strong> — requirements verified</div>
                        <div class="ad-activity__meta">Admin · 12 minutes ago</div>
                    </div>
                </div>
                <div class="ad-activity__row">
                    <div class="ad-activity__icon" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="9" cy="8" r="3" />
                            <path d="M2 21c0-3.9 3.1-7 7-7s7 3.1 7 7" />
                        </svg>
                    </div>
                    <div class="ad-activity__body">
                        <div class="ad-activity__text">Banned user <strong>cheater_9001</strong> — spam reports</div>
                        <div class="ad-activity__meta">Admin · 47 minutes ago</div>
                    </div>
                </div>
                <div class="ad-activity__row">
                    <div class="ad-activity__icon" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="4" y="4" width="16" height="16" rx="2" />
                            <rect x="9" y="9" width="6" height="6" />
                        </svg>
                    </div>
                    <div class="ad-activity__body">
                        <div class="ad-activity__text">Added <strong>RX 9070 XT</strong> to hardware database</div>
                        <div class="ad-activity__meta">Admin · 2 hours ago</div>
                    </div>
                </div>
                <div class="ad-activity__row">
                    <div class="ad-activity__icon" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M4 22V4M4 4h11l-1.5 4L15 12H4" />
                        </svg>
                    </div>
                    <div class="ad-activity__body">
                        <div class="ad-activity__text">Resolved report <strong>#4821</strong> — incorrect requirement</div>
                        <div class="ad-activity__meta">Admin · 4 hours ago</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SYSTEM HEALTH --}}
        <div class="ad-card">
            <div class="ad-card__head">
                <div>
                    <div class="ad-card__title">System health</div>
                    <div class="ad-card__sub">Static mock — reflects nothing real</div>
                </div>
                <span class="ad-pill ad-pill--success"><span class="ad-pill__dot"></span>Operational</span>
            </div>
            <div class="ad-card__body">
                <div style="display: grid; gap: var(--space-4);">
                    <div class="ad-meter">
                        <div class="ad-meter__head"><span>API uptime</span><span class="ad-meter__value">99.98%</span></div>
                        <div class="ad-meter__bar"><span class="ad-meter__fill ad-meter__fill--success"
                                style="width: 99.98%;"></span></div>
                    </div>
                    <div class="ad-meter">
                        <div class="ad-meter__head"><span>Avg. response time</span><span
                                class="ad-meter__value">142ms</span></div>
                        <div class="ad-meter__bar"><span class="ad-meter__fill" style="width: 32%;"></span></div>
                    </div>
                    <div class="ad-meter">
                        <div class="ad-meter__head"><span>DB size</span><span class="ad-meter__value">4.2 GB / 8 GB</span>
                        </div>
                        <div class="ad-meter__bar"><span class="ad-meter__fill" style="width: 52%;"></span></div>
                    </div>
                    <div class="ad-meter">
                        <div class="ad-meter__head"><span>Storage used</span><span class="ad-meter__value">12.8 GB / 50
                                GB</span></div>
                        <div class="ad-meter__bar"><span class="ad-meter__fill ad-meter__fill--warning"
                                style="width: 26%;"></span></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- QUICK ACTIONS --}}
    <div class="ad-card">
        <div class="ad-card__head">
            <div class="ad-card__title">Quick actions</div>
        </div>
        <div class="ad-card__body">
            <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                <a href="{{ route('admin.games') }}" class="btn btn--admin btn--sm">Add game</a>
                <a href="{{ route('admin.hardware') }}" class="btn btn--secondary btn--sm">Add hardware</a>
                <a href="{{ route('admin.users') }}" class="btn btn--secondary btn--sm">Manage users</a>
                <a href="{{ route('admin.reports') }}" class="btn btn--secondary btn--sm">Review reports</a>
                <a href="{{ route('admin.system') }}" class="btn btn--ghost btn--sm">System settings</a>
            </div>
        </div>
    </div>

@endsection