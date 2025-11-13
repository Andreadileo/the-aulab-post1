<x-layout>
  <h1 class="h3 mb-4">Nuovo tag</h1>

  <form action="{{ route('admin.tags.store') }}" method="POST" class="card shadow-sm p-4">
    @php($tag = new \App\Models\Tag())
    @php($submitLabel = 'Crea tag')
    @include('admin.tags.partials.form', compact('tag', 'submitLabel'))
  </form>
</x-layout>
