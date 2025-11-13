<x-layout>
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <nav class="small mb-3">
    <a href="{{ route('articles.index') }}" class="text-decoration-none">&larr; Tutti gli articoli</a>
  </nav>

  <article class="article-detail">
    <header class="mb-4">
      <h1 class="h2 mb-2">{{ $article->title }}</h1>
      @if($article->subtitle)
        <p class="lead text-muted">{{ $article->subtitle }}</p>
      @endif

      <div class="d-flex flex-wrap align-items-center gap-2 text-muted small">
        @if($article->category)
          <a class="badge text-bg-light text-decoration-none" href="{{ route('categories.show', $article->category) }}">
            {{ $article->category->name }}
          </a>
        @endif
        <span>{{ $article->created_at?->format('d/m/Y') }}</span>
        <span>· {{ $article->reading_time }}</span>
        @if($article->user)
          <span>· di <a class="text-decoration-none" href="{{ route('articles.by-author', $article->user) }}">{{ $article->user->name }}</a></span>
        @endif
      </div>
    </header>

    <div class="mb-4">
      @if($article->image)
        <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}" class="img-fluid rounded-3 w-100">
      @else
        <div class="ratio ratio-16x9 bg-light rounded-3 d-flex align-items-center justify-content-center text-muted">
          Nessuna immagine disponibile
        </div>
      @endif
    </div>

    <div class="article-body mb-4">
      {!! nl2br(e($article->body)) !!}
    </div>

    @if($article->tags?->count())
      <div class="mb-4">
        @foreach($article->tags as $tag)
          <span class="badge rounded-pill text-bg-secondary">{{ $tag->name }}</span>
        @endforeach
      </div>
    @endif

    @if($article->rejection_reason && $article->is_accepted === false)
      <div class="alert alert-warning">
        <strong>Nota del revisore:</strong> {{ $article->rejection_reason }}
      </div>
    @endif

    @can('update', $article)
      <div class="d-flex gap-2 mt-4">
        <a href="{{ route('articles.edit', $article) }}" class="btn btn-outline-primary">Modifica</a>
        <form method="POST" action="{{ route('articles.destroy', $article) }}"
              onsubmit="return confirm('Sei sicuro di eliminare questo articolo?')">
          @csrf
          @method('DELETE')
          <button class="btn btn-outline-danger">Elimina</button>
        </form>
      </div>
    @endcan
  </article>
</x-layout>
