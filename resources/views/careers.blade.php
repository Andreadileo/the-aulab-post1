<x-layout>
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <h1 class="h3 mb-3">Lavora con noi</h1>
      <p class="text-muted">Inviaci la tua candidatura per diventare writer o revisore della redazione.</p>

      @guest
        <div class="alert alert-warning">
          Effettua il <a href="{{ route('login') }}">login</a> o <a href="{{ route('register') }}">registrati</a> per inviare una candidatura.
        </div>
      @else
        @if($pendingRequest)
          <div class="alert alert-info">
            Hai già una richiesta <strong>in revisione</strong> per il ruolo di {{ $pendingRequest->role }}.
          </div>
        @endif
      @endguest

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <form method="POST" action="{{ route('careers.submit') }}" enctype="multipart/form-data" class="bg-white p-4 rounded-3 shadow-sm">
        @csrf

        <div class="mb-3">
          <label class="form-label">Nome completo</label>
          <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()?->name) }}" required @guest disabled @endguest>
          @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()?->email) }}" required @guest disabled @endguest>
          @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Ruolo desiderato</label>
          <select name="role" class="form-select" required @guest disabled @endguest>
            <option value="">-- Seleziona --</option>
            @foreach($roles as $role)
              <option value="{{ $role }}" @selected(old('role') === $role)>{{ $role }}</option>
            @endforeach
          </select>
          @error('role') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Messaggio / Presentazione</label>
          <textarea name="message" rows="6" class="form-control" required @guest disabled @endguest>{{ old('message') }}</textarea>
          @error('message') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Curriculum (PDF, max 2MB)</label>
          <input type="file" name="cv" class="form-control" accept="application/pdf" @guest disabled @endguest>
          @error('cv') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary" @guest disabled @endguest>Invia candidatura</button>
      </form>
    </div>
  </div>
</x-layout>
