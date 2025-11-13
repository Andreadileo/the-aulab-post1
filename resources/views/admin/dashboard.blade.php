<x-layout>
  <h1 class="h3 mb-4">Dashboard Admin</h1>

  <div class="row g-3">
    @foreach($systemStats as $label => $value)
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="small text-muted text-uppercase">{{ $label }}</div>
            <div class="display-6">{{ $value }}</div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="row g-3 mt-1">
    @foreach($articleStats as $label => $value)
      <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-light">
          <div class="card-body">
            <div class="small text-muted">{{ ucfirst($label) }} articoli</div>
            <div class="h4 mb-0">{{ $value }}</div>
          </div>
        </div>
      </div>
    @endforeach

    @foreach($workRequestStats as $label => $value)
      <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-light">
          <div class="card-body">
            <div class="small text-muted">Richieste {{ $label }}</div>
            <div class="h4 mb-0">{{ $value }}</div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="row g-4 mt-3">
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h2 class="h6 mb-0">Articoli in revisione</h2>
          @if(auth()->user()->is_revisor)
            <a href="{{ route('revisor.dashboard') }}" class="btn btn-sm btn-outline-secondary">Vai alla revisione</a>
          @endif
        </div>
        <div class="card-body">
          @if($latestPendingArticles->isEmpty())
            <p class="text-muted mb-0">Nessun articolo in coda.</p>
          @else
            <ul class="list-group list-group-flush">
              @foreach($latestPendingArticles as $post)
                <li class="list-group-item d-flex justify-content-between align-items-start">
                  <div>
                    <strong>{{ $post->title }}</strong>
                    <p class="small text-muted mb-0">di {{ $post->user?->name ?? '—' }}</p>
                  </div>
                  <a href="{{ route('articles.show', $post) }}" class="btn btn-sm btn-outline-primary">Apri</a>
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h2 class="h6 mb-0">Richieste "Lavora con noi"</h2>
          <a href="{{ route('admin.work-requests.index') }}" class="btn btn-sm btn-outline-secondary">Gestisci</a>
        </div>
        <div class="card-body">
          @if($latestWorkRequests->isEmpty())
            <p class="text-muted mb-0">Non ci sono richieste in attesa.</p>
          @else
            <ul class="list-group list-group-flush">
              @foreach($latestWorkRequests as $request)
                <li class="list-group-item d-flex justify-content-between align-items-start">
                  <div>
                    <strong>{{ $request->name }}</strong>
                    <p class="small text-muted mb-0">{{ $request->role }} · {{ $request->email }}</p>
                  </div>
                  <span class="badge text-bg-warning">In attesa</span>
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>
  </div>
</x-layout>
