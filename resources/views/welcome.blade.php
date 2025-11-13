<x-layout>
    <div class="p-4 bg-white rounded shadow">
        @guest
            <p class="mt-2">Benvenuto! Effettua il login o registrati.</p>
            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
            <a href="{{ route('register') }}" class="btn btn-secondary ml-2">Registrati</a>
        @else
            <p class="mt-4">Ciao <strong>{{ Auth::user()->name }}</strong>, sei loggato!</p>
            <a href="{{ url('/dashboard') }}" class="btn btn-primary mt-3">Vai alla tua Dashboard</a>
        @endguest
    </div>
</x-layout>