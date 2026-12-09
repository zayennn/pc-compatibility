@php
    $items = [
        ['route' => 'dashboard.index', 'label' => 'Overview', 'match' => 'dashboard.index', 'icon' => 'grid'],
        ['route' => 'dashboard.my-pc', 'label' => 'My PC', 'match' => 'dashboard.my-pc', 'icon' => 'cpu'],
        [
            'route' => 'dashboard.saved-games',
            'label' => 'Saved games',
            'match' => 'dashboard.saved-games',
            'icon' => 'bookmark',
        ],
        ['route' => 'dashboard.history', 'label' => 'Check history', 'match' => 'dashboard.history', 'icon' => 'clock'],
        ['route' => 'dashboard.profile', 'label' => 'Profile', 'match' => 'dashboard.profile', 'icon' => 'user'],
        ['route' => 'dashboard.settings', 'label' => 'Settings', 'match' => 'dashboard.settings', 'icon' => 'settings'],
    ];
@endphp

<nav class="dash-nav" aria-label="Dashboard">
    <span class="dash-nav__section">Account</span>
    @foreach ($items as $item)
        @php $active = request()->routeIs($item['match']); @endphp
        <a href="{{ route($item['route']) }}" class="dash-nav__link {{ $active ? 'is-active' : '' }}"
            @if ($active) aria-current="page" @endif>
            <span class="dash-nav__icon" aria-hidden="true">
                @switch($item['icon'])
                    @case('grid')
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="3" y="3" width="7" height="7" />
                            <rect x="14" y="3" width="7" height="7" />
                            <rect x="3" y="14" width="7" height="7" />
                            <rect x="14" y="14" width="7" height="7" />
                        </svg>
                    @break

                    @case('cpu')
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="4" y="4" width="16" height="16" rx="2" />
                            <rect x="9" y="9" width="6" height="6" />
                            <path d="M9 2v2M15 2v2M9 20v2M15 20v2M2 9h2M2 15h2M20 9h2M20 15h2" />
                        </svg>
                    @break

                    @case('bookmark')
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
                        </svg>
                    @break

                    @case('clock')
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                    @break

                    @case('user')
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8" />
                        </svg>
                    @break

                    @case('settings')
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="12" cy="12" r="3" />
                            <path
                                d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
                        </svg>
                    @break
                @endswitch
            </span>
            <span class="dash-nav__label">{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>