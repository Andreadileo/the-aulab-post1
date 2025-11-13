<x-layout>
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div>
      <h1 class="h3 mb-1">Tutti gli articoli</h1>
      <p class="text-muted mb-0">Filtra per categoria o autore per trovare ciò che ti interessa.</p>
    </div>

    @auth
      @if(auth()->user()->is_writer)
        <a href="{{ route('articles.create') }}" class="btn btn-dark mt-3 mt-md-0">+ Nuovo articolo</a>
      @endif
    @endauth
  </div>

  <form method="GET" action="{{ route('articles.index') }}" class="row g-3 align-items-end mb-4">
    <div class="col-md-4">
      <label class="form-label">Categoria</label>
      <select class="form-select" name="category">
        <option value="">Tutte</option>
        @foreach($categories as $category)
          <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
            {{ $category->name }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Autore</label>
      <select class="form-select" name="author">
        <option value="">Tutti</option>
        @foreach($authors as $author)
          <option value="{{ $author->id }}" @selected((string)request('author') === (string)$author->id)>
            {{ $author->name }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-4">
      <button class="btn btn-outline-dark w-100">Filtra</button>
    </div>
  </form>

  @if($articles->count())
    <div class="row g-4">
      @foreach($articles as $article)
        <div class="col-md-6 col-lg-4">
          <x-article-card :article="$article" />
        </div>
      @endforeach
    </div>

    <div class="mt-4">
      {{ $articles->withQueryString()->links() }}
    </div>
  @else
    <p class="text-muted">Nessun articolo corrisponde ai filtri selezionati.</p>
  @endif
</x-layout>
