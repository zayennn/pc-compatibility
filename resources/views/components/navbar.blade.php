@php
  $user = Auth::user();
  $userName = $user?->name ?? $user?->username ?? 'Player One';
  $userEmail = $user?->email ?? 'player@example.com';
  $initials = collect(explode(' ', $userName))
    ->map(fn($w) => mb_substr($w, 0, 1))
    ->take(2)
    ->join('');
  $initials = $initials ?: 'PW';
@endphp

<header class="site-header">
  <div class="container">
    <div class="site-header__inner">
      <a href="/" class="site-brand">
        <span class="site-brand__mark" aria-hidden="true">PC</span>
        <span class="site-brand__name">RigMatch<em>.gg</em></span>
      </a>

      <nav class="site-nav" aria-label="Primary">
        <a href="{{ url('/') }}"
           class="site-nav__link"
           @if(request()->is('/')) aria-current="page" @endif>Home</a>
        <a href="{{ url('/games') }}"
           class="site-nav__link"
           @if(request()->is('games', 'games/*')) aria-current="page" @endif>Games</a>
        <a href="{{ route('checker.index') }}"
           class="site-nav__link"
           @if(request()->is('can-i-run-it', 'checker')) aria-current="page" @endif>Compatibility Checker</a>
        <a href="{{ url('/compare') }}"
           class="site-nav__link"
           @if(request()->is('compare')) aria-current="page" @endif>Compare</a>
        <a href="{{ url('/about') }}"
           class="site-nav__link"
           @if(request()->is('about')) aria-current="page" @endif>About</a>
      </nav>

      <div class="site-header__actions">
        {{-- Search — visible to both guest and auth --}}
        <div class="site-header__search">
          <div class="search-bar">
            <div class="search-bar__input-wrap">
              <svg class="search-bar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
              </svg>
              <input type="search" class="search-bar__input" placeholder="Search games…" aria-label="Search games" autocomplete="off" />
              <span class="search-bar__shortcut" aria-hidden="true">/</span>
            </div>
            <div class="search-bar__results" role="listbox" aria-label="Search results"></div>
          </div>
        </div>

        @auth
          {{-- ============ AUTHENTICATED ============ --}}
          <div class="dropdown site-header__account">
            <button type="button"
                    class="dropdown__trigger dash-account-trigger"
                    aria-haspopup="menu"
                    aria-expanded="false"
                    aria-label="Account menu for {{ $userName }}">
              <span class="dash-avatar dash-avatar--sm" aria-hidden="true">{{ $initials }}</span>
              <span class="dash-account-trigger__name">{{ $userName }}</span>
              <svg class="dropdown__chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="m6 9 6 6 6-6"/>
              </svg>
            </button>

            <div class="dropdown__menu" role="menu">
              <div class="dropdown__user">
                <div class="dropdown__user-name">{{ $userName }}</div>
                <div class="dropdown__user-email">{{ $userEmail }}</div>
              </div>
              <div class="dropdown__divider"></div>

              <a href="{{ route('dashboard.index') }}" class="dropdown__item" role="menuitem">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>
                </svg>
                Dashboard
              </a>
              <a href="{{ route('dashboard.my-pc') }}" class="dropdown__item" role="menuitem">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/>
                </svg>
                My PC
              </a>
              <a href="{{ route('dashboard.saved-games') }}" class="dropdown__item" role="menuitem">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
                </svg>
                Saved games
              </a>
              <a href="{{ route('dashboard.history') }}" class="dropdown__item" role="menuitem">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                </svg>
                Check history
              </a>

              <div class="dropdown__divider"></div>

              <a href="{{ route('dashboard.profile') }}" class="dropdown__item" role="menuitem">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/>
                </svg>
                Profile
              </a>
              <a href="{{ route('dashboard.settings') }}" class="dropdown__item" role="menuitem">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <circle cx="12" cy="12" r="3"/>
                  <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>
                </svg>
                Settings
              </a>

              <div class="dropdown__divider"></div>

              <form method="POST" action="{{ url('/logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="dropdown__item dropdown__item--danger" role="menuitem">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="m16 17 5-5-5-5M21 12H9"/>
                  </svg>
                  Sign out
                </button>
              </form>
            </div>
          </div>
        @else
          {{-- ============ GUEST ============ --}}
          <a href="{{ route('login') }}" class="btn btn--ghost btn--sm">Sign in</a>
          <a href="{{ route('register') }}" class="btn btn--primary btn--sm">Create account</a>
        @endauth

        <button class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="primary-nav">
          <span class="nav-toggle__bar" aria-hidden="true"></span>
        </button>
      </div>
    </div>
  </div>
</header>