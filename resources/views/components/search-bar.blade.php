{{-- Resources/views/components/search-bar.blade.php
     Props: $placeholder (string), $id (string, optional)
     Use: <x-search-bar placeholder="Search games…" /> --}}

<div class="search-bar">
  <div class="search-bar__input-wrap">
    <svg class="search-bar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
      <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
    </svg>
    <input type="search"
           class="search-bar__input"
           placeholder="{{ $placeholder ?? 'Search games…' }}"
           aria-label="Search games"
           autocomplete="off" />
    <span class="search-bar__shortcut" aria-hidden="true">/</span>
  </div>
  <div class="search-bar__results" role="listbox" aria-label="Search results"></div>
</div>