@props([
  'title',
  'articles',
  'state' => 'warning',
  'showReason' => false,
])

<div class="card h-100 shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h5 mb-0">{{ $title }}</h2>
      <span class="badge text-bg-{{ $state }}">{{ $articles->count() }}</span>
    </div>

    @if($articles->isEmpty())
      <p class="text-muted small mb-0">Nessun articolo in questa sezione.</p>
    @else
      <ul class="list-group list-group-flush">
        @foreach($articles as $article)
          <li class="list-group-item">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <strong>{{ $article->title }}</strong>
                <p class="small text-muted mb-1">
                  {{ $article->category?->name ?? 'Senza categoria' }}
                  · {{ $article->updated_at?->format('d/m/Y H:i') }}
                </p>
                @if($showReason && $article->rejection_reason)
                  <p class="text-danger small mb-1">Motivo: {{ $article->rejection_reason }}</p>
                @endif
              </div>
              <span class="badge text-bg-{{ $article->status_badge_class }}">
                {{ $article->status_label }}
              </span>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-3">
              <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-secondary">
                Anteprima
              </a>
              <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-outline-primary">
                Modifica
              </a>
              <form action="{{ route('articles.destroy', $article) }}" method="POST"
                    onsubmit="return confirm('Eliminare definitivamente questo articolo?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">
                  Elimina
                </button>
              </form>
            </div>
          </li>
        @endforeach
      </ul>
    @endif
  </div>
</div>
