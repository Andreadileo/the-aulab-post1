<x-layout>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h3 class="mb-4 text-center fw-bold">Accedi</h3>

            {{-- Messaggi di errore --}}
            @if ($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
              @csrf

              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required autofocus>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="remember" id="remember">
                  <label class="form-check-label" for="remember">Ricordami</label>
                </div>
                @if (Route::has('password.request'))
                  <a href="{{ route('password.request') }}" class="small text-muted">Password dimenticata?</a>
                @endif
              </div>

              <button type="submit" class="btn btn-dark w-100">Accedi</button>
            </form>

            <div class="text-center mt-3">
              <p class="mb-0 small">Non hai un account?
                <a href="{{ route('register') }}" class="fw-semibold">Registrati</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-layout>
