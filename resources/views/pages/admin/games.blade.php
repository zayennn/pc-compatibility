@extends('layouts.admin')

@section('title', 'Games — Admin')
@section('breadcrumb', 'Games')
@section('page_title', 'Game catalog')
@section('page_subtitle', 'Manage games, requirements, and publish state.')

@section('admin_header_actions')
    <button type="button" class="btn btn--admin btn--sm" data-admin-modal-open="add-game-modal">+ Add game</button>
@endsection

@section('page_meta')
    <span data-games-count>6</span> of 6 games
@endsection

@section('content')

    <div data-games-admin-root>

        <div class="ad-toolbar">
            <div class="ad-toolbar__left">
                <div class="ad-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input type="search" placeholder="Search by title or developer…" data-games-search
                        aria-label="Search games" />
                </div>
                <select class="ad-select" data-games-status aria-label="Filter by status">
                    <option value="all">All statuses</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                </select>
            </div>
        </div>

        <div class="ad-table-wrap">
            <table class="ad-table" aria-label="Games">
                <thead>
                    <tr>
                        <th>Game</th>
                        <th>Developer</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @php
                        $games = [
                            [
                                'title' => 'Elden Ring',
                                'developer' => 'FromSoftware',
                                'year' => 2022,
                                'status' => 'published',
                                'updated' => '2 days ago',
                                'a' => '#3d2424',
                                'b' => '#140808',
                            ],
                            [
                                'title' => 'Cyberpunk 2077',
                                'developer' => 'CD Projekt Red',
                                'year' => 2020,
                                'status' => 'published',
                                'updated' => '5 days ago',
                                'a' => '#2a2440',
                                'b' => '#0c0a18',
                            ],
                            [
                                'title' => "Baldur's Gate 3",
                                'developer' => 'Larian Studios',
                                'year' => 2023,
                                'status' => 'published',
                                'updated' => '1 week ago',
                                'a' => '#2a1f3a',
                                'b' => '#120a18',
                            ],
                            [
                                'title' => 'Hades II',
                                'developer' => 'Supergiant Games',
                                'year' => 2024,
                                'status' => 'draft',
                                'updated' => '12 minutes ago',
                                'a' => '#2d1a2d',
                                'b' => '#120a12',
                            ],
                            [
                                'title' => 'Starfield',
                                'developer' => 'Bethesda Game Studios',
                                'year' => 2023,
                                'status' => 'published',
                                'updated' => '3 weeks ago',
                                'a' => '#1f2d3a',
                                'b' => '#0a1418',
                            ],
                            [
                                'title' => 'Alan Wake 2',
                                'developer' => 'Remedy Entertainment',
                                'year' => 2023,
                                'status' => 'draft',
                                'updated' => '1 month ago',
                                'a' => '#1a1a2a',
                                'b' => '#0a0a12',
                            ],
                        ];
                    @endphp

                    @foreach ($games as $g)
                        <tr data-game-row data-title="{{ $g['title'] }}" data-developer="{{ $g['developer'] }}"
                            data-status="{{ $g['status'] }}">
                            <td data-label="Game">
                                <div class="ad-user-cell">
                                    <div class="ad-user-cell__avatar"
                                        style="background: linear-gradient(160deg, {{ $g['a'] }}, {{ $g['b'] }}); border-radius: 4px; width: 24px; height: 32px;"
                                        aria-hidden="true"></div>
                                    <div class="ad-user-cell__body">
                                        <div class="ad-user-cell__name">{{ $g['title'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Developer">{{ $g['developer'] }}</td>
                            <td data-label="Year">{{ $g['year'] }}</td>
                            <td data-label="Status" data-game-status-cell>
                                @if ($g['status'] === 'published')
                                    <span class="ad-pill ad-pill--success"><span
                                            class="ad-pill__dot"></span>Published</span>
                                @else
                                    <span class="ad-pill ad-pill--warning"><span class="ad-pill__dot"></span>Draft</span>
                                @endif
                            </td>
                            <td data-label="Updated">{{ $g['updated'] }}</td>
                            <td data-label="Actions">
                                <div class="ad-table__actions">
                                    <button type="button" class="ad-iconbtn ad-iconbtn--accent"
                                        data-action="toggle-publish" title="Toggle publish state">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M12 2v20M2 12h20" />
                                        </svg>
                                    </button>
                                    <button type="button" class="ad-iconbtn ad-iconbtn--danger" title="Delete game">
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

            <div data-games-empty
                style="display:none; padding: var(--space-6); text-align: center; color: var(--text-muted); font-size: var(--fs-sm);">
                No games match the current filters.
            </div>
        </div>

    </div>

    {{-- ADD GAME MODAL --}}
    <div class="modal" id="add-game-modal" aria-hidden="true" role="dialog" aria-labelledby="add-game-title">
        <div class="modal__backdrop" data-admin-modal-close></div>
        <div class="modal__dialog">
            <div class="modal__header">
                <h2 class="modal__title" id="add-game-title">Add a new game</h2>
                <button class="modal__close" data-admin-modal-close aria-label="Close">✕</button>
            </div>
            <form class="admin-modal-form"
                onsubmit="event.preventDefault(); window.showToast('Game creation is a prototype.', 'success');">
                <div class="field">
                    <label class="field__label">Title</label>
                    <input class="input" type="text" placeholder="e.g. Hades II" required />
                </div>
                <div class="field">
                    <label class="field__label">Developer</label>
                    <input class="input" type="text" placeholder="e.g. Supergiant Games" required />
                </div>
                <div class="field">
                    <label class="field__label">Release year</label>
                    <input class="input" type="number" placeholder="2024" min="1980" max="2030" required />
                </div>
                <div class="field">
                    <label class="field__label">Status</label>
                    <select class="select">
                        <option>Draft</option>
                        <option>Published</option>
                    </select>
                </div>
            </form>
            <div class="modal__footer">
                <button type="button" class="btn btn--ghost" data-admin-modal-close>Cancel</button>
                <button type="button" class="btn btn--admin" data-admin-modal-close
                    onclick="window.showToast('Game saved (prototype).', 'success');">Save game</button>
            </div>
        </div>
    </div>

@endsection