{{-- Resources/views/components/spec-card.blade.php
     Props: $label, $value, $status (string: success|warning|danger|neutral), $icon (optional html)
--}}

<div class="spec-card">
  <div class="spec-card__icon" aria-hidden="true">
    {!! $icon ?? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2"/></svg>' !!}
  </div>
  <div class="spec-card__body">
    <p class="spec-card__label">{{ $label }}</p>
    <p class="spec-card__value">{{ $value }}</p>
  </div>
  <div class="spec-card__status">
    @php
      $statusClass = match($status ?? 'neutral') {
        'success' => 'badge--success',
        'warning' => 'badge--warning',
        'danger'  => 'badge--danger',
        default   => 'badge--neutral',
      };
    @endphp
    <span class="badge {{ $statusClass }}">
      <span class="badge__dot" aria-hidden="true"></span>
      {{ $statusLabel ?? ucfirst($status ?? 'Neutral') }}
    </span>
  </div>
</div>