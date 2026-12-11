@php
    $groups = [
        'Overview' => [['route' => 'admin.index', 'label' => 'Dashboard', 'match' => 'admin.index', 'icon' => 'grid']],
        'Content' => [
            ['route' => 'admin.games', 'label' => 'Games', 'match' => 'admin.games', 'icon' => 'gamepad'],
            ['route' => 'admin.hardware', 'label' => 'Hardware', 'match' => 'admin.hardware', 'icon' => 'cpu'],
        ],
        'Community' => [
            ['route' => 'admin.users', 'label' => 'Users', 'match' => 'admin.users', 'icon' => 'users'],
            ['route' => 'admin.reports', 'label' => 'Reports', 'match' => 'admin.reports', 'icon' => 'flag'],
        ],
        'System' => [
            ['route' => 'admin.system', 'label' => 'Configuration', 'match' => 'admin.system', 'icon' => 'settings'],
        ],
    ];
@endphp

<nav class="admin-nav" aria-label="Admin">
    @foreach ($groups as $groupLabel => $items)
        <span class="admin-nav__section">{{ $groupLabel }}</span>
        @foreach ($items as $item)
            @php $active = request()->routeIs($item['match']); @endphp
            <a href="{{ route($item['route']) }}" class="admin-nav__link {{ $active ? 'is-active' : '' }}"
                @if ($active) aria-current="page" @endif>
                <span class="admin-nav__icon" aria-hidden="true">
                    @switch($item['icon'])
                        @case('grid')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="3" y="3" width="7" height="7" />
                                <rect x="14" y="3" width="7" height="7" />
                                <rect x="3" y="14" width="7" height="7" />
                                <rect x="14" y="14" width="7" height="7" />
                            </svg>
                        @break

                        @case('gamepad')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="2" y="6" width="20" height="12" rx="4" />
                                <path d="M8 12h2M9 11v2M15 11h.01M18 12h.01M18 15h.01" />
                            </svg>
                        @break

                        @case('cpu')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="4" y="4" width="16" height="16" rx="2" />
                                <rect x="9" y="9" width="6" height="6" />
                            </svg>
                        @break

                        @case('users')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="9" cy="8" r="3" />
                                <path d="M2 21c0-3.9 3.1-7 7-7s7 3.1 7 7" />
                                <circle cx="17" cy="8" r="2.5" />
                                <path d="M22 21c0-2.8-2-5.2-5-6" />
                            </svg>
                        @break

                        @case('flag')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M4 22V4M4 4h11l-1.5 4L15 12H4" />
                            </svg>
                        @break

                        @case('settings')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="3" />
                                <path
                                    d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
                            </svg>
                        @break
                    @endswitch
                </span>
                <span class="admin-nav__label">{{ $item['label'] }}</span>
            </a>
        @endforeach
    @endforeach
</nav>