<x-layout>
  <h1 class="h3 mb-3">Categoria: {{ $category->name }}</h1>

  @if($articles->count())
    <div class="row g-4">
      @foreach($articles as $article)
        <div class="col-md-6 col-lg-4">
          <x-article-card :article="$article" />
        </div>
      @endforeach
    </div>

    <div class="mt-4">{{ $articles->links() }}</div>
  @else
    <p class="text-muted">Nessun articolo in questa categoria.</p>
  @endif
</x-layout>
