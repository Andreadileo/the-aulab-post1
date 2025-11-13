<x-layout>
  <h1 class="h3 mb-4">Modifica categoria</h1>

  <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="card shadow-sm p-4">
    @method('PUT')
    @php($submitLabel = 'Salva modifiche')
    @include('admin.categories.partials.form', compact('category', 'submitLabel'))
  </form>
</x-layout>
