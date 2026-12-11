@extends('layouts.admin')

@section('title', 'Reports — Admin')
@section('breadcrumb', 'Reports')
@section('page_title', 'Moderation reports')
@section('page_subtitle', 'User reports about incorrect data, abuse, or bugs.')

@section('page_meta')
    4 pending
@endsection

@section('content')

    <div data-reports-root>

        <div class="ad-table-wrap">
            <table class="ad-table" aria-label="Reports">
                <thead>
                    <tr>
                        <th>Report</th>
                        <th>Type</th>
                        <th>Target</th>
                        <th>Reporter</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @php
                        $reports = [
                            [
                                'id' => '#4821',
                                'type' => 'Data',
                                'target' => 'Elden Ring — Min GPU',
                                'reporter' => 'samchen',
                                'status' => 'open',
                                'priority' => 'high',
                            ],
                            [
                                'id' => '#4820',
                                'type' => 'Abuse',
                                'target' => 'User: cheater_9001',
                                'reporter' => 'alex_doe',
                                'status' => 'open',
                                'priority' => 'high',
                            ],
                            [
                                'id' => '#4819',
                                'type' => 'Bug',
                                'target' => 'Check history empty state',
                                'reporter' => 'player_one',
                                'status' => 'open',
                                'priority' => 'medium',
                            ],
                            [
                                'id' => '#4818',
                                'type' => 'Data',
                                'target' => 'Starfield — Storage req',
                                'reporter' => 'mariag',
                                'status' => 'open',
                                'priority' => 'low',
                            ],
                        ];
                    @endphp

                    @foreach ($reports as $r)
                        <tr data-report-row>
                            <td data-label="Report">{{ $r['id'] }}</td>
                            <td data-label="Type"><span class="ad-pill ad-pill--info">{{ $r['type'] }}</span></td>
                            <td data-label="Target">{{ $r['target'] }}</td>
                            <td data-label="Reporter">{{ $r['reporter'] }}</td>
                            <td data-label="Status" data-report-status-cell>
                                <span class="ad-pill ad-pill--warning"><span class="ad-pill__dot"></span>Open</span>
                            </td>
                            <td data-label="Priority">
                                @if ($r['priority'] === 'high')
                                    <span class="ad-pill ad-pill--danger">High</span>
                                @elseif($r['priority'] === 'medium')
                                    <span class="ad-pill ad-pill--warning">Medium</span>
                                @else
                                    <span class="ad-pill ad-pill--info">Low</span>
                                @endif
                            </td>
                            <td data-label="Actions">
                                <div class="ad-table__actions">
                                    <button type="button" class="ad-iconbtn ad-iconbtn--accent"
                                        data-action="resolve-report" title="Resolve">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </button>
                                    <button type="button" class="ad-iconbtn ad-iconbtn--danger"
                                        data-action="dismiss-report" title="Dismiss">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M18 6 6 18M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

    </div>

@endsection