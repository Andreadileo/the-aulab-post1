@props(['article'])

<div class="card h-100 shadow-sm">
  @if($article->image)
    <img src="{{ Storage::url($article->image) }}" class="card-img-top" alt="{{ $article->title }}">
  @else
    <div class="ratio ratio-16x9 bg-light d-flex align-items-center justify-content-center text-muted">
      Nessuna immagine
    </div>
  @endif

  <div class="card-body d-flex flex-column">
    <div class="d-flex justify-content-between align-items-start mb-2">
      @if($article->category)
        <a href="{{ route('categories.show', $article->category) }}" class="badge text-bg-light text-decoration-none">
          {{ $article->category->name }}
        </a>
      @endif

      <span class="small text-muted">{{ $article->created_at?->format('d/m/Y') }}</span>
    </div>

    <h5 class="card-title">{{ $article->title }}</h5>

    @if($article->subtitle)
      <p class="text-muted small mb-2">{{ $article->subtitle }}</p>
    @endif

    <p class="text-muted small mb-3">
      {{ $article->reading_time }}
      @if($article->user)
        · <a href="{{ route('articles.by-author', $article->user) }}" class="text-decoration-none">{{ $article->user->name }}</a>
      @endif
    </p>

    @if($article->tags?->count())
      <div class="mb-3">
        @foreach($article->tags as $tag)
          <span class="badge rounded-pill text-bg-secondary">{{ $tag->name }}</span>
        @endforeach
      </div>
    @endif

    <a href="{{ route('articles.show', $article) }}" class="btn btn-outline-dark mt-auto">Leggi</a>
  </div>
</div>
