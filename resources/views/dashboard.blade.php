@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h1 class="h4 mb-3">La tua Dashboard</h1>

  @if ($myPosts->isEmpty())
    <div class="alert alert-warning">Non hai ancora pubblicato articoli.</div>
    @if(auth()->user()->is_writer) <a href="{{ route('articles.create') }}" class="btn btn-primary">+ Scrivi un post</a> @endif
  @else
    <div class="row">
      @foreach ($myPosts as $post)
        <div class="col-md-6 col-lg-4">
          @include('components.post-card',['post'=>$post])
          <div class="d-flex gap-2 mb-4">
            <a href="{{ route('articles.edit',$post) }}" class="btn btn-sm btn-outline-primary">Modifica</a>
            <form action="{{ route('articles.destroy',$post) }}" method="POST" onsubmit="return confirm('Eliminare questo post?');">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger">Elimina</button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
