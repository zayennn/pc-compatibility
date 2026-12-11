@extends('layouts.admin')

@section('title', 'Users — Admin')
@section('breadcrumb', 'Users')
@section('page_title', 'User management')
@section('page_subtitle', 'Search, filter, and moderate user accounts.')

@section('admin_header_actions')
    <a href="#" class="btn btn--admin btn--sm">+ Invite user</a>
@endsection

@section('page_meta')
    <span data-users-count>6</span> of 6 users
@endsection

@section('content')

    <div data-users-root>

        <div class="ad-toolbar">
            <div class="ad-toolbar__left">
                <div class="ad-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input type="search" placeholder="Search by name, username, or email…" data-users-search
                        aria-label="Search users" />
                </div>
                <select class="ad-select" data-users-role aria-label="Filter by role">
                    <option value="all">All roles</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
                <select class="ad-select" data-users-status aria-label="Filter by status">
                    <option value="all">All statuses</option>
                    <option value="active">Active</option>
                    <option value="banned">Banned</option>
                </select>
            </div>
        </div>

        <div class="ad-table-wrap">
            <table class="ad-table" aria-label="Users">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Checks</th>
                        <th>Joined</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @php
                        $users = [
                            [
                                'name' => 'Admin Jane',
                                'username' => 'admin_jane',
                                'email' => 'jane@rigmatch.gg',
                                'role' => 'admin',
                                'status' => 'active',
                                'checks' => 1247,
                                'joined' => 'Feb 2022',
                            ],
                            [
                                'name' => 'Player One',
                                'username' => 'player_one',
                                'email' => 'player@example.com',
                                'role' => 'user',
                                'status' => 'active',
                                'checks' => 248,
                                'joined' => 'Feb 2022',
                            ],
                            [
                                'name' => 'Sam Chen',
                                'username' => 'samchen',
                                'email' => 'sam@example.com',
                                'role' => 'user',
                                'status' => 'active',
                                'checks' => 412,
                                'joined' => 'Jun 2023',
                            ],
                            [
                                'name' => 'Alex Doe',
                                'username' => 'alex_doe',
                                'email' => 'alex@example.com',
                                'role' => 'user',
                                'status' => 'active',
                                'checks' => 86,
                                'joined' => 'Nov 2023',
                            ],
                            [
                                'name' => 'Maria Garcia',
                                'username' => 'mariag',
                                'email' => 'maria@example.com',
                                'role' => 'admin',
                                'status' => 'active',
                                'checks' => 963,
                                'joined' => 'Jan 2023',
                            ],
                            [
                                'name' => 'Spammy McSpam',
                                'username' => 'cheater_9001',
                                'email' => 'spam@example.com',
                                'role' => 'user',
                                'status' => 'banned',
                                'checks' => 3,
                                'joined' => 'Dec 2024',
                            ],
                        ];
                    @endphp

                    @foreach ($users as $u)
                        @php
                            $initials = collect(explode(' ', $u['name']))
                                ->map(fn($w) => mb_substr($w, 0, 1))
                                ->take(2)
                                ->join('');
                        @endphp
                        <tr data-user-row data-name="{{ $u['name'] }}" data-email="{{ $u['email'] }}"
                            data-username="{{ $u['username'] }}" data-role="{{ $u['role'] }}"
                            data-status="{{ $u['status'] }}">
                            <td data-label="User">
                                <div class="ad-user-cell">
                                    <div class="ad-user-cell__avatar" aria-hidden="true">{{ $initials }}</div>
                                    <div class="ad-user-cell__body">
                                        <div class="ad-user-cell__name">{{ $u['name'] }}</div>
                                        <div class="ad-user-cell__email">{{ $u['email'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Role">
                                @if ($u['role'] === 'admin')
                                    <span class="ad-pill ad-pill--admin">Admin</span>
                                @else
                                    <span class="ad-pill ad-pill--user">User</span>
                                @endif
                            </td>
                            <td data-label="Status" data-user-status-cell>
                                @if ($u['status'] === 'active')
                                    <span class="ad-pill ad-pill--success"><span class="ad-pill__dot"></span>Active</span>
                                @else
                                    <span class="ad-pill ad-pill--danger"><span class="ad-pill__dot"></span>Banned</span>
                                @endif
                            </td>
                            <td data-label="Checks">{{ number_format($u['checks']) }}</td>
                            <td data-label="Joined">{{ $u['joined'] }}</td>
                            <td data-label="Actions">
                                <div class="ad-table__actions">
                                    <button type="button" class="ad-iconbtn ad-iconbtn--accent" data-action="ban-user"
                                        title="Toggle ban">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="m5.6 5.6 12.8 12.8" />
                                        </svg>
                                    </button>
                                    <button type="button" class="ad-iconbtn ad-iconbtn--danger" data-action="delete-user"
                                        title="Delete user">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>

            <div data-users-empty
                style="display:none; padding: var(--space-6); text-align: center; color: var(--text-muted); font-size: var(--fs-sm);">
                No users match the current filters.
            </div>
        </div>

    </div>

@endsection