<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('home') }}">The Aulab Post</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-2">

        {{-- HOME --}}
        <li class="nav-item">
          <a class="nav-link" href="{{ route('home') }}">Home</a>
        </li>

        {{-- LAVORA CON NOI --}}
        <li class="nav-item">
          <a class="nav-link" href="{{ route('careers.index') }}">Lavora con noi</a>
        </li>
        
        <form class="d-flex" role="search" method="GET" action="{{ route('search') }}">
          <input class="form-control me-2" type="search" name="q" value="{{ request('q') }}" placeholder="Cerca..." aria-label="Search">
          <button class="btn btn-outline-success" type="submit">Cerca</button>
        </form>



        {{-- ARTICOLI --}}
        <li class="nav-item">
          <a class="nav-link" href="{{ route('articles.index') }}">Articoli</a>
        </li>

        {{-- CATEGORIE --}}
        @if(!empty($allCategories) && $allCategories->count())
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categorie</a>
            <ul class="dropdown-menu dropdown-menu-end">
              @foreach($allCategories as $cat)
                <li>
                  <a class="dropdown-item" href="{{ route('categories.show', $cat) }}">
                    {{ $cat->name }}
                  </a>
                </li>
              @endforeach
            </ul>
          </li>

          @auth
          <li class="nav-item">
            <a class="nav-link" href="{{ route('articles.create') }}">Aggiungi articolo</a>
          </li>
          @endauth

        @endif


        @guest
          @if (Route::has('login'))
            <li class="nav-item">
              <a class="nav-link" href="{{ route('login') }}">Login</a>
            </li>
          @endif
          @if (Route::has('register'))
            <li class="nav-item">
              <a class="btn btn-dark ms-lg-2" href="{{ route('register') }}">Registrati</a>
            </li>
          @endif
        @endguest

        @auth
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="adminMenu" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
                Admin
          </a>

          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminMenu">
              {{-- Admin --}}
              @if(auth()->user()->is_admin === true)
                  <li>
                      <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                          Dashboard Admin
                      </a>
                  </li>
              @endif

              {{-- Revisore --}}
              @if(auth()->user()->is_revisor === true)
                  <li>
                      <a class="dropdown-item" href="{{ route('revisor.dashboard') }}">
                          Dashboard Revisore
                      </a>
                    </li>
              @endif

              {{-- Writer --}}
              @if(auth()->user()->is_writer === true)
                  <li>
                      <a class="dropdown-item" href="{{ route('articles.create') }}">
                          Nuovo Articolo
                      </a>
                  </li>
              @endif

              <hr class="dropdown-divider">

              {{-- Logout --}}
              <li>
                  <a class="dropdown-item" href="#"
                      onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                      Logout
                  </a>
              </li>
              <form id="logout-form" class="d-none" method="POST" action="{{ route('logout') }}">
                  @csrf
              </form>
          </ul>
        </li>
        @endauth

      </ul>
    </div>
  </div>
</nav>
