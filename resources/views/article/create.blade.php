<x-layout>
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <h1 class="h3 mb-4">Nuovo articolo</h1>

      <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data" class="bg-white p-4 rounded-3 shadow-sm">
        @csrf

        <div class="mb-3">
          <label class="form-label">Titolo</label>
          <input name="title" type="text" class="form-control" value="{{ old('title') }}" required>
          @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Sottotitolo</label>
          <input name="subtitle" type="text" class="form-control" value="{{ old('subtitle') }}">
          @error('subtitle') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Categoria</label>
          <select name="category_id" class="form-select" required>
            <option value="">Seleziona una categoria</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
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
              <option value="{{ $tag->id }}" @selected(collect(old('tags'))->contains($tag->id))>
                {{ $tag->name }}
              </option>
            @endforeach
          </select>
          <small class="text-muted">Tieni premuto CTRL (o CMD) per selezionare più tag.</small>
          @error('tags') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Immagine di copertina</label>
          <input type="file" name="image" class="form-control" accept="image/*" required>
          @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Contenuto</label>
          <textarea name="body" rows="8" class="form-control" required>{{ old('body') }}</textarea>
          @error('body') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-dark">Invia in revisione</button>
          <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Annulla</a>
        </div>
      </form>
    </div>
  </div>
</x-layout>
