@extends('layouts.admin')

@section('title', 'Hardware — Admin')
@section('breadcrumb', 'Hardware')
@section('page_title', 'Hardware database')
@section('page_subtitle', 'CPUs, GPUs, RAM kits, and storage drives used in requirements.')

@section('admin_header_actions')
    <button type="button" class="btn btn--admin btn--sm" data-admin-modal-open="add-hardware-modal">+ Add hardware</button>
@endsection

@section('page_meta')
    <span data-hw-count>6</span> of 6 entries
@endsection

@section('content')

    <div data-hardware-root>

        <div class="ad-toolbar">
            <div class="ad-toolbar__left">
                <div class="ad-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input type="search" placeholder="Search by name or brand…" data-hw-search
                        aria-label="Search hardware" />
                </div>
                <select class="ad-select" data-hw-type aria-label="Filter by type">
                    <option value="all">All types</option>
                    <option value="CPU">CPU</option>
                    <option value="GPU">GPU</option>
                    <option value="RAM">RAM</option>
                    <option value="Storage">Storage</option>
                </select>
            </div>
        </div>

        <div class="ad-table-wrap">
            <table class="ad-table" aria-label="Hardware">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Type</th>
                        <th>Tier</th>
                        <th>Used in</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @php
                        $hw = [
                            [
                                'name' => 'Intel Core i5-12400F',
                                'brand' => 'Intel',
                                'type' => 'CPU',
                                'tier' => 'Mid',
                                'used' => '412 games',
                            ],
                            [
                                'name' => 'AMD Ryzen 5 5600X',
                                'brand' => 'AMD',
                                'type' => 'CPU',
                                'tier' => 'Mid',
                                'used' => '387 games',
                            ],
                            [
                                'name' => 'NVIDIA GeForce RTX 3060',
                                'brand' => 'NVIDIA',
                                'type' => 'GPU',
                                'tier' => 'Mid',
                                'used' => '654 games',
                            ],
                            [
                                'name' => 'NVIDIA GeForce RTX 4070',
                                'brand' => 'NVIDIA',
                                'type' => 'GPU',
                                'tier' => 'High',
                                'used' => '289 games',
                            ],
                            [
                                'name' => '16 GB DDR4-3200',
                                'brand' => 'Generic',
                                'type' => 'RAM',
                                'tier' => 'Mid',
                                'used' => '1,240 games',
                            ],
                            [
                                'name' => '1 TB NVMe SSD (PCIe 4.0)',
                                'brand' => 'Generic',
                                'type' => 'Storage',
                                'tier' => 'Fast',
                                'used' => '732 games',
                            ],
                        ];
                    @endphp

                    @foreach ($hw as $h)
                        <tr data-hw-row data-name="{{ $h['name'] }}" data-brand="{{ $h['brand'] }}"
                            data-type="{{ $h['type'] }}">
                            <td data-label="Name">{{ $h['name'] }}</td>
                            <td data-label="Brand">{{ $h['brand'] }}</td>
                            <td data-label="Type"><span class="ad-pill ad-pill--info">{{ $h['type'] }}</span></td>
                            <td data-label="Tier">{{ $h['tier'] }}</td>
                            <td data-label="Used in">{{ $h['used'] }}</td>
                            <td data-label="Actions">
                                <div class="ad-table__actions">
                                    <button type="button" class="ad-iconbtn ad-iconbtn--accent" title="Edit">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M12 20h9M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="ad-iconbtn ad-iconbtn--danger" title="Delete">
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

            <div data-hw-empty
                style="display:none; padding: var(--space-6); text-align: center; color: var(--text-muted); font-size: var(--fs-sm);">
                No hardware matches the current filters.
            </div>
        </div>

    </div>

    {{-- ADD HARDWARE MODAL --}}
    <div class="modal" id="add-hardware-modal" aria-hidden="true" role="dialog" aria-labelledby="add-hw-title">
        <div class="modal__backdrop" data-admin-modal-close></div>
        <div class="modal__dialog">
            <div class="modal__header">
                <h2 class="modal__title" id="add-hw-title">Add hardware</h2>
                <button class="modal__close" data-admin-modal-close aria-label="Close">✕</button>
            </div>
            <form class="admin-modal-form"
                onsubmit="event.preventDefault(); window.showToast('Hardware creation is a prototype.', 'success');">
                <div class="field">
                    <label class="field__label">Name</label>
                    <input class="input" type="text" placeholder="e.g. Intel Core i7-14700K" required />
                </div>
                <div class="field">
                    <label class="field__label">Brand</label>
                    <select class="select">
                        <option>Intel</option>
                        <option>AMD</option>
                        <option>NVIDIA</option>
                        <option>Generic</option>
                    </select>
                </div>
                <div class="field">
                    <label class="field__label">Type</label>
                    <select class="select">
                        <option>CPU</option>
                        <option>GPU</option>
                        <option>RAM</option>
                        <option>Storage</option>
                    </select>
                </div>
                <div class="field">
                    <label class="field__label">Tier</label>
                    <select class="select">
                        <option>Entry</option>
                        <option>Mid</option>
                        <option>High</option>
                        <option>Enthusiast</option>
                    </select>
                </div>
            </form>
            <div class="modal__footer">
                <button type="button" class="btn btn--ghost" data-admin-modal-close>Cancel</button>
                <button type="button" class="btn btn--admin" data-admin-modal-close
                    onclick="window.showToast('Hardware saved (prototype).', 'success');">Save hardware</button>
            </div>
        </div>
    </div>

@endsection