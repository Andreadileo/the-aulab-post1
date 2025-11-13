<x-layout>
  <h1 class="h3 mb-4">Modifica tag</h1>

  <form action="{{ route('admin.tags.update', $tag) }}" method="POST" class="card shadow-sm p-4">
    @method('PUT')
    @php($submitLabel = 'Salva modifiche')
    @include('admin.tags.partials.form', compact('tag', 'submitLabel'))
  </form>
</x-layout>
