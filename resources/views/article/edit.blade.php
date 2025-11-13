<x-layout>
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <h1 class="h3 mb-4">Modifica articolo</h1>

      <form method="POST" action="{{ route('articles.update', $article) }}" enctype="multipart/form-data" class="bg-white p-4 rounded-3 shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">Titolo</label>
          <input name="title" type="text" class="form-control" value="{{ old('title', $article->title) }}" required>
          @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Sottotitolo</label>
          <input name="subtitle" type="text" class="form-control" value="{{ old('subtitle', $article->subtitle) }}">
          @error('subtitle') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Categoria</label>
          <select name="category_id" class="form-select" required>
            <option value="">Seleziona una categoria</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" @selected(old('category_id', $article->category_id) == $category->id)>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
          @error('category_id') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Tag</label>
          <select name="tags[]" class="form-select" multiple>
            @foreach($tags as $tag)
              <option value="{{ $tag->id }}" @selected(collect(old('tags', $article->tags->pluck('id')))->contains($tag->id))>
                {{ $tag->name }}
              </option>
            @endforeach
          </select>
          @error('tags') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Immagine di copertina</label>
          <input type="file" name="image" class="form-control" accept="image/*">
          <small class="text-muted">Carica una nuova immagine per sostituire quella attuale.</small>
          @error('image') <div class="text-danger small">{{ $message }}</div> @enderror

          @if($article->image)
            <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}" class="img-fluid rounded-3 mt-2">
          @endif
        </div>

        <div class="mb-3">
          <label class="form-label">Contenuto</label>
          <textarea name="body" rows="8" class="form-control" required>{{ old('body', $article->body) }}</textarea>
          @error('body') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="alert alert-info">
          Al salvataggio l'articolo tornerà in revisione per essere approvato di nuovo.
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-dark">Salva modifiche</button>
          <a href="{{ route('articles.show', $article) }}" class="btn btn-outline-secondary">Annulla</a>
        </div>
      </form>
    </div>
  </div>
</x-layout>
