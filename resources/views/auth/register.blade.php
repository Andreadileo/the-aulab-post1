<x-layout>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h3 class="mb-4 text-center fw-bold">Registrati</h3>

            {{-- Errori --}}
            @if ($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
              @csrf

              <div class="mb-3">
                <label for="name" class="form-label">Nome</label>
                <input type="text" name="name" id="name" class="form-control" required autofocus>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="password_confirmation" class="form-label">Conferma Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
              </div>

              <button type="submit" class="btn btn-dark w-100">Registrati</button>
            </form>

            <div class="text-center mt-3">
              <p class="mb-0 small">Hai già un account?
                <a href="{{ route('login') }}" class="fw-semibold">Accedi</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-layout>
