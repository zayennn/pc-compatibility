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
                    <div class="mypc__summary-name" data-summary-name>
                        Not yet configured
                    </div>
                    <div class="mypc__summary-tag" data-summary-tag>
                        No configuration
                    </div>
                </div>
            </div>

            <div class="mypc__summary-score">
                <div class="mypc__score-bar">
                    <span class="mypc__score-fill" data-completion-bar style="width: 0%;"></span>
                </div>
                <span class="mypc__score-value" data-completion-value>0%</span>
            </div>

            <p
                style="color: var(--text-secondary); font-size: var(--fs-sm); line-height: var(--lh-snug); margin-top: var(--space-2);">
                Complete your hardware configuration to get more accurate
                compatibility results. You can update your configuration at any time.
            </p>

            <button type="button" class="btn btn--secondary btn--block" data-open-edit-pc
                style="margin-top: var(--space-3);">
                Edit configuration
            </button>
        </div>

        {{-- HARDWARE SPECIFICATIONS --}}
        <div class="d-card">
            <div class="d-card__head">
                <div>
                    <div class="d-card__title">Hardware specifications</div>
                    <div class="d-card__sub">Your current PC configuration</div>
                </div>
            </div>

            <div class="mypc__specs">
                <div class="mypc__spec">
                    <span class="mypc__spec-label">CPU</span>
                    <span class="mypc__spec-value" data-my-pc-cpu>-</span>
                </div>

                <div class="mypc__spec">
                    <span class="mypc__spec-label">GPU</span>
                    <span class="mypc__spec-value" data-my-pc-gpu>-</span>
                </div>

                <div class="mypc__spec">
                    <span class="mypc__spec-label">RAM</span>
                    <span class="mypc__spec-value" data-my-pc-ram>-</span>
                </div>

                <div class="mypc__spec">
                    <span class="mypc__spec-label">Storage</span>
                    <span class="mypc__spec-value" data-my-pc-storage>-</span>
                </div>

                <div class="mypc__spec">
                    <span class="mypc__spec-label">OS</span>
                    <span class="mypc__spec-value" data-my-pc-os>-</span>
                </div>
            </div>
        </div>

    </div>

    {{-- EDIT PC MODAL --}}
    <div class="modal modal--wide" id="edit-pc-modal" aria-hidden="true" role="dialog" aria-labelledby="edit-pc-title">

        <div class="modal__backdrop" data-modal-close></div>

        <div class="modal__dialog">

            <div class="modal__header">
                <h2 class="modal__title" id="edit-pc-title">
                    Edit PC configuration
                </h2>

                <button type="button" class="modal__close" data-modal-close aria-label="Close">
                    ✕
                </button>
            </div>

            <form id="edit-pc-form" data-hardware-catalog="true">

                <div class="dash-modal-form">

                    {{-- CPU --}}
                    <div class="field">
                        <label class="field__label" for="edit-cpu-search">
                            Search processor
                        </label>

                        <input type="search" id="edit-cpu-search" class="field__input"
                            placeholder="Search CPU, e.g. Ryzen 9 6900HX" autocomplete="off" />

                        <label class="field__label" for="edit-cpu" style="margin-top: var(--space-2);">
                            Processor (CPU)
                        </label>

                        <select id="edit-cpu" name="cpu">
                            <option value="">Loading processors...</option>
                        </select>

                        <small id="cpu-search-status" style="color: var(--text-secondary);">
                            Loading hardware database...
                        </small>
                    </div>

                    {{-- GPU --}}
                    <div class="field">
                        <label class="field__label" for="edit-gpu-search">
                            Search graphics card
                        </label>

                        <input type="search" id="edit-gpu-search" class="field__input"
                            placeholder="Search GPU, e.g. RTX 3060" autocomplete="off" />

                        <label class="field__label" for="edit-gpu-category" style="margin-top: var(--space-2);">
                            GPU category
                        </label>

                        <select id="edit-gpu-category">
                            <option value="">All categories</option>
                            <option value="desktop">Desktop GPU</option>
                            <option value="laptop">Laptop GPU</option>
                            <option value="integrated">Integrated GPU</option>
                            <option value="workstation">Workstation GPU</option>
                        </select>

                        <label class="field__label" for="edit-gpu" style="margin-top: var(--space-2);">
                            Graphics card (GPU)
                        </label>

                        <select id="edit-gpu" name="gpu">
                            <option value="">Loading graphics cards...</option>
                        </select>

                        <small id="gpu-search-status" style="color: var(--text-secondary);">
                            Loading hardware database...
                        </small>
                    </div>

                    {{-- RAM --}}
                    <div class="field">
                        <label class="field__label" for="edit-ram">
                            RAM capacity
                        </label>

                        <select id="edit-ram" name="ram">
                            <option value="">Select RAM capacity</option>
                            <option value="4">4 GB</option>
                            <option value="8">8 GB</option>
                            <option value="16">16 GB</option>
                            <option value="24">24 GB</option>
                            <option value="32">32 GB</option>
                            <option value="48">48 GB</option>
                            <option value="64">64 GB</option>
                            <option value="96">96 GB</option>
                            <option value="128">128 GB</option>
                            <option value="256">256 GB</option>
                        </select>
                    </div>

                    {{-- STORAGE --}}
                    <div class="field">
                        <label class="field__label" for="edit-storage">
                            Available storage
                        </label>

                        <select id="edit-storage" name="storage">
                            <option value="">Select storage capacity</option>
                            <option value="128">128 GB</option>
                            <option value="256">256 GB</option>
                            <option value="512">512 GB</option>
                            <option value="1024">1 TB</option>
                            <option value="2048">2 TB</option>
                            <option value="4096">4 TB</option>
                            <option value="8192">8 TB</option>
                        </select>
                    </div>

                    {{-- OPERATING SYSTEM --}}
                    <div class="field">
                        <label class="field__label" for="edit-os">
                            Operating system
                        </label>

                        <select id="edit-os" name="os">
                            <option value="">Select operating system</option>
                            <option value="Windows 11">Windows 11</option>
                            <option value="Windows 10">Windows 10</option>
                            <option value="Windows 8.1">Windows 8.1</option>
                            <option value="Ubuntu">Ubuntu</option>
                            <option value="Linux Mint">Linux Mint</option>
                            <option value="Fedora">Fedora</option>
                            <option value="Arch Linux">Arch Linux</option>
                            <option value="Other Linux">Other Linux</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                </div>

                <div class="modal__footer">
                    <button type="button" class="btn btn--ghost" data-modal-close>
                        Cancel
                    </button>

                    <button type="submit" class="btn btn--primary" id="save-pc-button">
                        Save configuration
                    </button>
                </div>

            </form>

        </div>
    </div>

@endsection

@section('page_scripts')
    <script type="module">
        import { fetchHardwareCatalog } from '/js/hardware-catalog.js';

        document.addEventListener('DOMContentLoaded', () => {
            'use strict';

            // ==========================================
            // CONFIGURATION
            // ==========================================

            const API = {
                cpus: '/api/hardware/cpus',
                gpus: '/api/hardware/gpus',
            };

            const STORAGE_KEY = 'rigmatch_my_pc_v1';

            const elements = {
                modal: document.getElementById('edit-pc-modal'),
                form: document.getElementById('edit-pc-form'),

                cpuSearch: document.getElementById('edit-cpu-search'),
                cpu: document.getElementById('edit-cpu'),
                cpuStatus: document.getElementById('cpu-search-status'),

                gpuSearch: document.getElementById('edit-gpu-search'),
                gpuCategory: document.getElementById('edit-gpu-category'),
                gpu: document.getElementById('edit-gpu'),
                gpuStatus: document.getElementById('gpu-search-status'),

                ram: document.getElementById('edit-ram'),
                storage: document.getElementById('edit-storage'),
                os: document.getElementById('edit-os'),

                saveButton: document.getElementById('save-pc-button'),

                summaryName: document.querySelector('[data-summary-name]'),
                summaryTag: document.querySelector('[data-summary-tag]'),
                completionBar: document.querySelector('[data-completion-bar]'),
                completionValue: document.querySelector('[data-completion-value]'),

                summaryCpu: document.querySelector('[data-my-pc-cpu]'),
                summaryGpu: document.querySelector('[data-my-pc-gpu]'),
                summaryRam: document.querySelector('[data-my-pc-ram]'),
                summaryStorage: document.querySelector('[data-my-pc-storage]'),
                summaryOs: document.querySelector('[data-my-pc-os]'),
            };

            let cpuTimer = null;
            let gpuTimer = null;

            let currentCpuResults = [];
            let currentGpuResults = [];

            // ==========================================
            // STORAGE
            // ==========================================

            function getConfiguration() {
                try {
                    const saved = localStorage.getItem(STORAGE_KEY);
                    return saved ? JSON.parse(saved) : null;
                } catch (error) {
                    console.error('Unable to read PC configuration:', error);
                    return null;
                }
            }

            function saveConfiguration(configuration) {
                try {
                    localStorage.setItem(
                        STORAGE_KEY,
                        JSON.stringify(configuration)
                    );

                    return true;
                } catch (error) {
                    console.error('Unable to save PC configuration:', error);
                    return false;
                }
            }

            // ==========================================
            // API
            // ==========================================

            async function fetchHardware(type, params = {}) {
                return fetchHardwareCatalog(API[type], params);
            }

            // ==========================================
            // SELECT HELPERS
            // ==========================================

            function setLoading(select, message) {
                select.replaceChildren(
                    new Option(message, '')
                );

                select.disabled = true;
            }

            function setOptions(select, items, selectedValue = '') {
                select.replaceChildren(
                    new Option('Select hardware', '')
                );

                items.forEach(item => {
                    const option = new Option(item.name, item.slug);

                    option.selected = item.slug === selectedValue;

                    select.add(option);
                });

                select.disabled = false;

                if (selectedValue) {
                    const exists = items.some(
                        item => item.slug === selectedValue
                    );

                    if (!exists) {
                        select.add(
                            new Option('Previously selected hardware', selectedValue)
                        );

                        select.value = selectedValue;
                    }
                }
            }

            function getCpuLabel(cpu) {
                const details = [];

                if (cpu.cores) {
                    details.push(`${cpu.cores} Cores`);
                }

                if (cpu.threads) {
                    details.push(`${cpu.threads} Threads`);
                }

                return details.length ?
                    `${cpu.name} (${details.join(' / ')})` :
                    cpu.name;
            }

            function getGpuLabel(gpu) {
                const details = [];

                if (gpu.category) {
                    details.push(
                        gpu.category.charAt(0).toUpperCase() +
                        gpu.category.slice(1)
                    );
                }

                if (gpu.vram_gb) {
                    details.push(`${gpu.vram_gb} GB`);
                }

                return details.length ?
                    `${gpu.name} (${details.join(' / ')})` :
                    gpu.name;
            }

            function populateCpuOptions(items, selectedValue = '') {
                currentCpuResults = items;

                setOptions(
                    elements.cpu,
                    items.map(cpu => ({
                        name: getCpuLabel(cpu),
                        slug: cpu.slug,
                    })),
                    selectedValue
                );

                elements.cpuStatus.textContent =
                    `${items.length} processors found.`;
            }

            function populateGpuOptions(items, selectedValue = '') {
                currentGpuResults = items;

                setOptions(
                    elements.gpu,
                    items.map(gpu => ({
                        name: getGpuLabel(gpu),
                        slug: gpu.slug,
                    })),
                    selectedValue
                );

                elements.gpuStatus.textContent =
                    `${items.length} graphics cards found.`;
            }

            // ==========================================
            // LOAD CPU
            // ==========================================

            async function loadCpus(keyword = '', selectedValue = '') {
                setLoading(elements.cpu, 'Loading processors...');
                elements.cpuStatus.textContent = 'Searching hardware database...';

                try {
                    const data = await fetchHardware('cpus', {
                        q: keyword,
                        per_page: 100,
                    });

                    populateCpuOptions(data, selectedValue);

                } catch (error) {
                    console.error(error);

                    setLoading(elements.cpu, 'Unable to load processors');

                    elements.cpuStatus.textContent =
                        'Failed to load CPU database. Check your API connection.';
                }
            }

            // ==========================================
            // LOAD GPU
            // ==========================================

            async function loadGpus(keyword = '', selectedValue = '') {
                setLoading(elements.gpu, 'Loading graphics cards...');
                elements.gpuStatus.textContent = 'Searching hardware database...';

                try {
                    const data = await fetchHardware('gpus', {
                        q: keyword,
                        category: elements.gpuCategory.value,
                        per_page: 100,
                    });

                    populateGpuOptions(data, selectedValue);

                } catch (error) {
                    console.error(error);

                    setLoading(elements.gpu, 'Unable to load graphics cards');

                    elements.gpuStatus.textContent =
                        'Failed to load GPU database. Check your API connection.';
                }
            }

            // ==========================================
            // DEBOUNCED SEARCH
            // ==========================================

            elements.cpuSearch.addEventListener('input', () => {
                clearTimeout(cpuTimer);

                cpuTimer = setTimeout(() => {
                    loadCpus(elements.cpuSearch.value.trim());
                }, 350);
            });

            elements.gpuSearch.addEventListener('input', () => {
                clearTimeout(gpuTimer);

                gpuTimer = setTimeout(() => {
                    loadGpus(elements.gpuSearch.value.trim());
                }, 350);
            });

            elements.gpuCategory.addEventListener('change', () => {
                loadGpus(elements.gpuSearch.value.trim());
            });

            // ==========================================
            // MODAL
            // ==========================================

            function openModal() {
                elements.modal.classList.add('is-open');
                elements.modal.setAttribute('aria-hidden', 'false');

                document.body.style.overflow = 'hidden';

                const configuration = getConfiguration();

                loadCpus(
                    '',
                    configuration?.cpu?.slug || ''
                );

                loadGpus(
                    '',
                    configuration?.gpu?.slug || ''
                );
            }

            function closeModal() {
                elements.modal.classList.remove('is-open');
                elements.modal.setAttribute('aria-hidden', 'true');

                document.body.style.overflow = '';
            }

            document.querySelectorAll('[data-open-edit-pc]').forEach(button => {
                button.addEventListener('click', openModal);
            });

            elements.modal.querySelectorAll('[data-modal-close]').forEach(button => {
                button.addEventListener('click', closeModal);
            });

            document.addEventListener('keydown', event => {
                if (
                    event.key === 'Escape' &&
                    elements.modal.getAttribute('aria-hidden') === 'false'
                ) {
                    closeModal();
                }
            });

            // ==========================================
            // GET SELECTED HARDWARE
            // ==========================================

            function getSelectedCpu() {
                const slug = elements.cpu.value;

                return currentCpuResults.find(cpu => cpu.slug === slug) || {
                    slug,
                    name: elements.cpu.selectedOptions[0]?.textContent || '',
                };
            }

            function getSelectedGpu() {
                const slug = elements.gpu.value;

                return currentGpuResults.find(gpu => gpu.slug === slug) || {
                    slug,
                    name: elements.gpu.selectedOptions[0]?.textContent || '',
                };
            }

            // ==========================================
            // UPDATE DASHBOARD
            // ==========================================

            function updateDashboard(configuration) {
                if (!configuration) {
                    elements.summaryName.textContent = 'Not yet configured';
                    elements.summaryTag.textContent = 'No configuration';

                    elements.summaryCpu.textContent = '-';
                    elements.summaryGpu.textContent = '-';
                    elements.summaryRam.textContent = '-';
                    elements.summaryStorage.textContent = '-';
                    elements.summaryOs.textContent = '-';

                    elements.completionBar.style.width = '0%';
                    elements.completionValue.textContent = '0%';

                    return;
                }

                const fields = [
                    configuration.cpu?.slug,
                    configuration.gpu?.slug,
                    configuration.ram,
                    configuration.storage,
                    configuration.os,
                ];

                const completed = fields.filter(Boolean).length;
                const percentage = Math.round((completed / fields.length) * 100);

                elements.summaryName.textContent = 'My PC Configuration';

                elements.summaryTag.textContent =
                    percentage === 100 ? 'Fully configured' : 'Partially configured';

                elements.summaryCpu.textContent =
                    configuration.cpu?.name || '-';

                elements.summaryGpu.textContent =
                    configuration.gpu?.name || '-';

                elements.summaryRam.textContent =
                    configuration.ram ? `${configuration.ram} GB` : '-';

                elements.summaryStorage.textContent =
                    configuration.storage ?
                    formatStorage(configuration.storage) :
                    '-';

                elements.summaryOs.textContent =
                    configuration.os || '-';

                elements.completionBar.style.width = `${percentage}%`;
                elements.completionValue.textContent = `${percentage}%`;
            }

            function formatStorage(value) {
                const gb = Number(value);

                if (gb >= 1024 && gb % 1024 === 0) {
                    return `${gb / 1024} TB`;
                }

                return `${gb} GB`;
            }

            // ==========================================
            // LOAD SAVED CONFIGURATION INTO FORM
            // ==========================================

            function loadFormConfiguration() {
                const configuration = getConfiguration();

                if (!configuration) {
                    elements.form.reset();
                    return;
                }

                elements.cpuSearch.value = '';
                elements.gpuSearch.value = '';

                elements.gpuCategory.value =
                    configuration.gpu?.category || '';

                elements.ram.value = configuration.ram || '';
                elements.storage.value = configuration.storage || '';
                elements.os.value = configuration.os || '';
            }

            // ==========================================
            // SAVE CONFIGURATION
            // ==========================================

            elements.form.addEventListener('submit', event => {
                event.preventDefault();

                const cpuSlug = elements.cpu.value;
                const gpuSlug = elements.gpu.value;

                if (!cpuSlug || !gpuSlug) {
                    alert('Please select both a CPU and a GPU.');
                    return;
                }

                if (
                    !elements.ram.value ||
                    !elements.storage.value ||
                    !elements.os.value
                ) {
                    alert('Please complete all hardware configuration fields.');
                    return;
                }

                const cpu = getSelectedCpu();
                const gpu = getSelectedGpu();

                const configuration = {
                    cpu: {
                        slug: cpu.slug,
                        name: cpu.name,
                    },

                    gpu: {
                        slug: gpu.slug,
                        name: gpu.name,
                        category: gpu.category || elements.gpuCategory.value,
                    },

                    ram: elements.ram.value,
                    storage: elements.storage.value,
                    os: elements.os.value,

                    updated_at: new Date().toISOString(),
                };

                elements.saveButton.disabled = true;
                elements.saveButton.textContent = 'Saving...';

                const saved = saveConfiguration(configuration);

                if (!saved) {
                    alert('Unable to save configuration in this browser.');
                    elements.saveButton.disabled = false;
                    elements.saveButton.textContent = 'Save configuration';
                    return;
                }

                updateDashboard(configuration);

                elements.saveButton.disabled = false;
                elements.saveButton.textContent = 'Save configuration';

                closeModal();
            });

            // ==========================================
            // INITIALIZATION
            // ==========================================

            loadFormConfiguration();
            updateDashboard(getConfiguration());

        });
    </script>
@endsection