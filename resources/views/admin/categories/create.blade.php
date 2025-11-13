<x-layout>
  <h1 class="h3 mb-4">Nuova categoria</h1>

  <form action="{{ route('admin.categories.store') }}" method="POST" class="card shadow-sm p-4">
    @php($category = new \App\Models\Category())
    @php($submitLabel = 'Crea categoria')
    @include('admin.categories.partials.form', compact('category', 'submitLabel'))
  </form>
</x-layout>
