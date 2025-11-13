<x-layout>
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <p class="text-muted mb-1">Bentornato, {{ auth()->user()->name }}</p>
      <h1 class="h3 mb-0">Dashboard Writer</h1>
    </div>
    <a href="{{ route('articles.create') }}" class="btn btn-dark">+ Nuovo articolo</a>
  </div>

  <div class="row g-4">
    <div class="col-12 col-lg-4">
      <x-writer-articles-panel title="In revisione" :articles="$pendingArticles" />
    </div>
    <div class="col-12 col-lg-4">
      <x-writer-articles-panel title="Accettati" state="success" :articles="$acceptedArticles" />
    </div>
    <div class="col-12 col-lg-4">
      <x-writer-articles-panel title="Rifiutati" state="danger" :articles="$rejectedArticles" show-reason="true" />
    </div>
  </div>
</x-layout>
