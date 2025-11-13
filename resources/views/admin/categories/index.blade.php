<x-layout>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 mb-1">Categorie</h1>
      <p class="text-muted mb-0">Gestisci le categorie associate agli articoli.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-dark">+ Nuova categoria</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Nome</th>
            <th>Slug</th>
            <th>Articoli pubblicati</th>
            <th class="text-end">Azioni</th>
          </tr>
        </thead>
        <tbody>
          @forelse($categories as $category)
            <tr>
              <td>{{ $category->name }}</td>
              <td class="text-muted">{{ $category->slug }}</td>
              <td>{{ $category->posts_count }}</td>
              <td class="text-end">
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">Modifica</a>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Eliminare questa categoria? Gli articoli collegati passeranno a Nessuna categoria.');">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Elimina</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-muted">Nessuna categoria presente.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      {{ $categories->links() }}
    </div>
  </div>
</x-layout>
