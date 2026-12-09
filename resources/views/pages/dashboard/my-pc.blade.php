@extends('layouts.dashboard')

@section('title', 'My PC — Dashboard')
@section('breadcrumb', 'My PC')
@section('page_title', 'My PC')
@section('page_subtitle', 'Your saved configuration. Used to power every compatibility check.')

@section('dashboard_header_actions')
    <button type="button" class="btn btn--primary btn--sm" data-open-edit-pc>
        Edit configuration
    </button>
@endsection

@section('content')

    <div class="mypc">

        {{-- SUMMARY --}}
        <div class="mypc__summary">
            <div class="mypc__summary-head">
                <div class="mypc__summary-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <rect x="2" y="4" width="20" height="14" rx="2" />
                        <path d="M8 22h8M12 18v4" />
                    </svg>
                </div>
                <div>
                    <div class="mypc__summary-name">Mid-Range Sweet Spot</div>
                    <div class="mypc__summary-tag">Primary rig · 1080p / 1440p gaming</div>
                </div>
            </div>

            <div class="mypc__summary-score">
                <div class="mypc__score-bar">
                    <span class="mypc__score-fill" style="width: 72%;"></span>
                </div>
                <span class="mypc__score-value">72</span>
            </div>

            <p
                style="color: var(--text-secondary); font-size: var(--fs-sm); line-height: var(--lh-snug); margin-top: var(--space-2);">
                This rig comfortably runs most modern games at high settings and 1440p medium.
                Consider a GPU upgrade for ray-tracing-heavy titles.
            </p>

            <button type="button" class="btn btn--secondary btn--block" data-open-edit-pc
                style="margin-top: var(--space-3);">
                Edit configuration
            </button>
        </div>

        {{-- SPECS --}}
        <div class="d-card">
            <div class="d-card__head">
                <div>
                    <div class="d-card__title">Hardware specifications</div>
                    <div class="d-card__sub">Saved from your last edit</div>
                </div>
            </div>
            <div class="mypc__specs">
                <div class="mypc__spec">
                    <span class="mypc__spec-label">CPU</span>
                    <span class="mypc__spec-value" data-my-pc-cpu>Intel Core i5-12400F</span>
                </div>
                <div class="mypc__spec">
                    <span class="mypc__spec-label">GPU</span>
                    <span class="mypc__spec-value" data-my-pc-gpu>NVIDIA GeForce RTX 3060</span>
                </div>
                <div class="mypc__spec">
                    <span class="mypc__spec-label">RAM</span>
                    <span class="mypc__spec-value" data-my-pc-ram>16 GB</span>
                </div>
                <div class="mypc__spec">
                    <span class="mypc__spec-label">Storage</span>
                    <span class="mypc__spec-value" data-my-pc-storage>1 TB SSD</span>
                </div>
                <div class="mypc__spec">
                    <span class="mypc__spec-label">OS</span>
                    <span class="mypc__spec-value" data-my-pc-os>Windows 11 (64-bit)</span>
                </div>
            </div>
        </div>

    </div>

    {{-- EDIT MODAL --}}
    <div class="modal modal--wide" id="edit-pc-modal" aria-hidden="true" role="dialog" aria-labelledby="edit-pc-title">
        <div class="modal__backdrop" data-modal-close></div>
        <div class="modal__dialog">
            <div class="modal__header">
                <h2 class="modal__title" id="edit-pc-title">Edit PC configuration</h2>
                <button class="modal__close" data-modal-close aria-label="Close">✕</button>
            </div>

            <form>
                <div class="dash-modal-form">
                    <div class="field">
                        <label class="field__label" for="edit-cpu">Processor (CPU)</label>
                        <select id="edit-cpu" name="cpu">
                            <option value="ryzen-5-5600x">AMD Ryzen 5 5600X</option>
                            <option value="intel-i5-12400f" selected>Intel Core i5-12400F</option>
                            <option value="intel-i7-12700k">Intel Core i7-12700K</option>
                            <option value="ryzen-9-6900hx">AMD Ryzen 9 6900HX</option>
                        </select>
                    </div>

                    <div class="field">
                        <label class="field__label" for="edit-gpu">Graphics card (GPU)</label>
                        <select id="edit-gpu" name="gpu">
                            <option value="gtx-1660-super">NVIDIA GeForce GTX 1660 Super</option>
                            <option value="rtx-3060" selected>NVIDIA GeForce RTX 3060</option>
                            <option value="rtx-4060">NVIDIA GeForce RTX 4060</option>
                            <option value="rtx-4070">NVIDIA GeForce RTX 4070</option>
                        </select>
                    </div>

                    <div class="field">
                        <label class="field__label" for="edit-ram">RAM</label>
                        <select id="edit-ram" name="ram">
                            <option value="8">8 GB</option>
                            <option value="16" selected>16 GB</option>
                            <option value="32">32 GB</option>
                            <option value="64">64 GB</option>
                        </select>
                    </div>

                    <div class="field">
                        <label class="field__label" for="edit-storage">Available storage</label>
                        <select id="edit-storage" name="storage">
                            <option value="256">256 GB SSD</option>
                            <option value="500">500 GB SSD</option>
                            <option value="1000" selected>1 TB SSD</option>
                            <option value="2000">2 TB SSD</option>
                        </select>
                    </div>

                    <div class="field">
                        <label class="field__label" for="edit-os">Operating system</label>
                        <select id="edit-os" name="os">
                            <option value="windows-10">Windows 10 (64-bit)</option>
                            <option value="windows-11" selected>Windows 11 (64-bit)</option>
                            <option value="linux">Linux (Proton)</option>
                        </select>
                    </div>
                </div>

                <div class="modal__footer">
                    <button type="button" class="btn btn--ghost" data-modal-close>Cancel</button>
                    <button type="submit" class="btn btn--primary">Save configuration</button>
                </div>
            </form>
        </div>
    </div>

@endsection