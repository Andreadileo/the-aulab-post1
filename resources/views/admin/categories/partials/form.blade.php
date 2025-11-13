@csrf

<div class="mb-3">
  <label class="form-label">Nome categoria</label>
  <input type="text" name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required>
  @error('name')<span class="text-danger small">{{ $message }}</span>@enderror
</div>

<button type="submit" class="btn btn-dark">{{ $submitLabel }}</button>
<a href="{{ route('admin.categories.index') }}" class="btn btn-link">Annulla</a>
