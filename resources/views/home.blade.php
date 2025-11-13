<x-layout>
  <section class="py-5 text-center bg-white rounded-4 shadow-sm mb-5">
    <h1 class="display-5 fw-bold">The Aulab Post</h1>
    <p class="lead text-muted">Notizie, approfondimenti e storie selezionate dai nostri writer.</p>
    <div class="d-flex justify-content-center gap-3">
      <a href="{{ route('articles.index') }}" class="btn btn-dark btn-lg">Leggi gli articoli</a>
      <a href="{{ route('careers.index') }}" class="btn btn-outline-dark btn-lg">Lavora con noi</a>
    </div>
  </section>

  <section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h4 mb-0">Ultimi articoli</h2>
      <a href="{{ route('articles.index') }}" class="text-decoration-none">Vedi tutti &rarr;</a>
    </div>

    @if($latestArticles->isNotEmpty())
      <div class="row g-4">
        @foreach($latestArticles as $article)
          <div class="col-md-6 col-lg-4">
            <x-article-card :article="$article" />
          </div>
        @endforeach
      </div>
    @else
      <p class="text-muted">Ancora nessun articolo pubblicato.</p>
    @endif
  </section>

  <section>
    <h2 class="h4 mb-3">Categorie popolari</h2>
    <div class="row g-3">
      @forelse($featuredCategories as $category)
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('categories.show', $category) }}" class="card shadow-sm text-decoration-none h-100">
            <div class="card-body text-center">
              <div class="fw-semibold">{{ $category->name }}</div>
              <div class="text-muted small">{{ $category->posts_count }} articoli</div>
            </div>
          </a>
        </div>
      @empty
        <p class="text-muted">Aggiungi una categoria per iniziare a pubblicare.</p>
      @endforelse
    </div>
  </section>
</x-layout>
