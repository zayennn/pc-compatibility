@extends('layouts.dashboard')

@section('title', 'Check history — Dashboard')
@section('breadcrumb', 'Check history')
@section('page_title', 'Check history')
@section('page_subtitle', 'Every game you have checked, against every configuration you have saved.')

@section('dashboard_header_actions')
    <a href="/can-i-run-it" class="btn btn--primary btn--sm">New check</a>
@endsection

@section('content')

    <div data-history-root>

        <div class="history-toolbar">
            <div class="history-toolbar__controls">
                <select data-history-filter aria-label="Filter by status">
                    <option value="all">All statuses</option>
                    <option value="can-run">Can run</option>
                    <option value="playable">Playable</option>
                    <option value="not-recommended">Not recommended</option>
                </select>
                <select data-history-sort aria-label="Sort by">
                    <option value="recent">Most recent</option>
                    <option value="oldest">Oldest first</option>
                    <option value="name">Game name (A–Z)</option>
                    <option value="status">Status</option>
                </select>
            </div>
        </div>

        <table class="history-table" data-history-table aria-label="Check history">
            <thead>
                <tr>
                    <th scope="col"><button type="button" data-sort-col="title">Game</button></th>
                    <th scope="col"><button type="button" data-sort-col="date">Checked</button></th>
                    <th scope="col"><button type="button" data-sort-col="status">Status</button></th>
                    <th scope="col">Hardware</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                <tr data-title="Elden Ring" data-status="can-run" data-ts="202512030945">
                    <td data-label="Game">Elden Ring</td>
                    <td data-label="Checked">Dec 3, 2025</td>
                    <td data-label="Status"><span class="badge badge--success"><span class="badge__dot"></span>Can
                            run</span></td>
                    <td data-label="Hardware" class="history-table__hw">i5-12400F · RTX 3060 · 16 GB</td>
                    <td data-label=""><a href="#" class="text-accent" style="font-size:12px;font-weight:600;">View
                            →</a></td>
                </tr>
                <tr data-title="Cyberpunk 2077" data-status="playable" data-ts="202512021030">
                    <td data-label="Game">Cyberpunk 2077</td>
                    <td data-label="Checked">Dec 2, 2025</td>
                    <td data-label="Status"><span class="badge badge--warning"><span
                                class="badge__dot"></span>Playable</span></td>
                    <td data-label="Hardware" class="history-table__hw">i5-12400F · RTX 3060 · 16 GB</td>
                    <td data-label=""><a href="#" class="text-accent" style="font-size:12px;font-weight:600;">View
                            →</a></td>
                </tr>
                <tr data-title="Baldur's Gate 3" data-status="can-run" data-ts="202512011700">
                    <td data-label="Game">Baldur's Gate 3</td>
                    <td data-label="Checked">Dec 1, 2025</td>
                    <td data-label="Status"><span class="badge badge--success"><span class="badge__dot"></span>Can
                            run</span></td>
                    <td data-label="Hardware" class="history-table__hw">i5-12400F · RTX 3060 · 16 GB</td>
                    <td data-label=""><a href="#" class="text-accent" style="font-size:12px;font-weight:600;">View
                            →</a></td>
                </tr>
                <tr data-title="Alan Wake 2" data-status="not-recommended" data-ts="202511290800">
                    <td data-label="Game">Alan Wake 2</td>
                    <td data-label="Checked">Nov 29, 2025</td>
                    <td data-label="Status"><span class="badge badge--danger"><span class="badge__dot"></span>Not
                            recommended</span></td>
                    <td data-label="Hardware" class="history-table__hw">i5-12400F · RTX 3060 · 16 GB</td>
                    <td data-label=""><a href="#" class="text-accent" style="font-size:12px;font-weight:600;">View
                            →</a></td>
                </tr>
                <tr data-title="Starfield" data-status="playable" data-ts="202511281500">
                    <td data-label="Game">Starfield</td>
                    <td data-label="Checked">Nov 28, 2025</td>
                    <td data-label="Status"><span class="badge badge--warning"><span
                                class="badge__dot"></span>Playable</span></td>
                    <td data-label="Hardware" class="history-table__hw">i5-12400F · RTX 3060 · 16 GB</td>
                    <td data-label=""><a href="#" class="text-accent" style="font-size:12px;font-weight:600;">View
                            →</a></td>
                </tr>
                <tr data-title="Hogwarts Legacy" data-status="can-run" data-ts="202511271200">
                    <td data-label="Game">Hogwarts Legacy</td>
                    <td data-label="Checked">Nov 27, 2025</td>
                    <td data-label="Status"><span class="badge badge--success"><span class="badge__dot"></span>Can
                            run</span></td>
                    <td data-label="Hardware" class="history-table__hw">Ryzen 5 5600X · GTX 1660 Super · 16 GB</td>
                    <td data-label=""><a href="#" class="text-accent"
                            style="font-size:12px;font-weight:600;">View →</a></td>
                </tr>
                <tr data-title="Red Dead Redemption 2" data-status="can-run" data-ts="202511241030">
                    <td data-label="Game">Red Dead Redemption 2</td>
                    <td data-label="Checked">Nov 24, 2025</td>
                    <td data-label="Status"><span class="badge badge--success"><span class="badge__dot"></span>Can
                            run</span></td>
                    <td data-label="Hardware" class="history-table__hw">Ryzen 5 5600X · GTX 1660 Super · 16 GB</td>
                    <td data-label=""><a href="#" class="text-accent"
                            style="font-size:12px;font-weight:600;">View →</a></td>
                </tr>
            </tbody>
        </table>

        <div class="history-empty" data-history-empty>
            No records match the current filter.
        </div>

    </div>

@endsection