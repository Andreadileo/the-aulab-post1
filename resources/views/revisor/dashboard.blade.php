<x-layout>
  <h1 class="h3 mb-4">Dashboard Revisore</h1>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h5 mb-3">Articoli in attesa</h2>

          @if($pendingArticles->isEmpty())
            <p class="text-muted mb-0">Non ci sono articoli da revisionare.</p>
          @else
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th>Titolo</th>
                    <th>Autore</th>
                    <th>Data</th>
                    <th class="text-end">Azioni</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($pendingArticles as $post)
                    <tr>
                      <td>
                        <a href="{{ route('articles.show', $post) }}" class="text-decoration-none">
                          {{ $post->title }}
                        </a>
                      </td>
                      <td>{{ $post->user?->name ?? '—' }}</td>
                      <td>{{ $post->created_at?->format('d/m/Y') }}</td>
                      <td class="text-end">
                        <form action="{{ route('revisor.articles.accept', $post) }}" method="POST" class="d-inline">
                          @csrf
                          @method('PATCH')
                          <button class="btn btn-sm btn-success">Accetta</button>
                        </form>

                        <form action="{{ route('revisor.articles.reject', $post) }}" method="POST" class="d-inline ms-1">
                          @csrf
                          @method('PATCH')
                          <div class="input-group input-group-sm mb-2">
                            <input type="text" name="rejection_reason" class="form-control" placeholder="Motivo (facoltativo)">
                          </div>
                          <button class="btn btn-sm btn-danger">Rifiuta</button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            {{ $pendingArticles->links() }}
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h5 mb-3">Ultime revisioni</h2>

          @if($recentlyReviewed->isEmpty())
            <p class="text-muted mb-0">Ancora nessuna revisione.</p>
          @else
            <ul class="list-group list-group-flush">
              @foreach($recentlyReviewed as $article)
                <li class="list-group-item">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <strong>{{ $article->title }}</strong>
                      <p class="small text-muted mb-0">di {{ $article->user?->name ?? '—' }}</p>
                    </div>
                    <span class="badge text-bg-{{ $article->status_badge_class }}">
                      {{ $article->status_label }}
                    </span>
                  </div>
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>
  </div>
</x-layout>
