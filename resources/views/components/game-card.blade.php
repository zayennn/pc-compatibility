{{-- Resources/views/components/game-card.blade.php
     Props: $title, $genre, $year, $score, $cover (url), $href, $tags (array, optional)
--}}

<article class="game-card">
  <a href="{{ $href ?? '#' }}" class="game-card__media" aria-label="{{ $title }}">
    @if (!empty($tags))
      <div class="game-card__tags">
        @foreach ($tags as $tag)
          <span class="badge badge--accent">{{ $tag }}</span>
        @endforeach
      </div>
    @endif
    <span class="game-card__score">{{ $score }}</span>
    <img class="game-card__cover" src="{{ $cover }}" alt="{{ $title }} cover" loading="lazy" />
  </a>

  <div class="game-card__body">
    <h3 class="game-card__title">
      <a href="{{ $href ?? '#' }}">{{ $title }}</a>
    </h3>
    <p class="game-card__meta">
      <span>{{ $genre }}</span>
      <span class="dot" aria-hidden="true"></span>
      <span>{{ $year }}</span>
    </p>
  </div>

  <div class="game-card__footer">
    <span>Requirements available</span>
    <a href="{{ $href ?? '#' }}" class="text-accent" style="font-weight:600;">View →</a>
  </div>
</article>