<h2>Nuova candidatura ricevuta</h2>

<p><strong>Nome:</strong> {{ $workRequest->name }}</p>
<p><strong>Email:</strong> {{ $workRequest->email }}</p>
<p><strong>Ruolo richiesto:</strong> {{ $workRequest->role }}</p>

@if($workRequest->message)
  <p><strong>Messaggio:</strong></p>
  <p>{{ $workRequest->message }}</p>
@endif

@if($workRequest->cv_path)
  <p>CV caricato: {{ $workRequest->cv_path }}</p>
@endif

<p class="mt-4">Inviato da The Aulab Post</p>
