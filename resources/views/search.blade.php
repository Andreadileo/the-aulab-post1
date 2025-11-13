<x-layout>
    <h1 class="h4 mb-3">Risultati per: <em>{{ $q }}</em></h1>

    <form method="GET" action="{{ route('search') }}" class="mb-4">
        <div class="input-group">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cerca articoli…">
            <button class="btn btn-outline-secondary">Cerca</button>
        </div>
    </form>

    @if($q === '')
        <p class="text-muted">Inserisci un termine di ricerca.</p>
    @elseif($articles instanceof \Illuminate\Support\Collection)
        <p class="text-muted">Nessun risultato (indice vuoto?).</p>
    @elseif($articles->count())
        <div class="row g-4">
            @foreach($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <x-article-card :article="$article" />
                </div>
            @endforeach
        </div>

        <div class="mt-4">{{ $articles->withQueryString()->links() }}</div>
    @else
        <p class="text-muted">Nessun risultato.</p>
    @endif
</x-layout>
