<x-layout>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 mb-1">Tag</h1>
      <p class="text-muted mb-0">Organizza i tag disponibili per gli articoli.</p>
    </div>
    <a href="{{ route('admin.tags.create') }}" class="btn btn-dark">+ Nuovo tag</a>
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
            <th>Articoli collegati</th>
            <th class="text-end">Azioni</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tags as $tag)
            <tr>
              <td>{{ $tag->name }}</td>
              <td class="text-muted">{{ $tag->slug }}</td>
              <td>{{ $tag->posts_count }}</td>
              <td class="text-end">
                <a href="{{ route('admin.tags.edit', $tag) }}" class="btn btn-sm btn-outline-primary">Modifica</a>
                <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Eliminare questo tag?');">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Elimina</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-muted">Nessun tag definito.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      {{ $tags->links() }}
    </div>
  </div>
</x-layout>
