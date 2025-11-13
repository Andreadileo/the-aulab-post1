<x-layout>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 mb-1">Richieste "Lavora con noi"</h1>
      <p class="text-muted mb-0">Approva o rifiuta le richieste per diventare writer o revisor.</p>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  @php
    $statuses = [
      \App\Models\WorkRequest::STATUS_PENDING => 'In attesa',
      \App\Models\WorkRequest::STATUS_ACCEPTED => 'Accettate',
      \App\Models\WorkRequest::STATUS_REJECTED => 'Rifiutate',
    ];
  @endphp

  <ul class="nav nav-pills mb-3">
    @foreach($statuses as $key => $label)
      <li class="nav-item">
        <a class="nav-link {{ $status === $key ? 'active' : '' }}" href="{{ route('admin.work-requests.index', ['status' => $key]) }}">
          {{ $label }}
        </a>
      </li>
    @endforeach
  </ul>

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead class="table-light">
          <tr>
            <th>Nome</th>
            <th>Email</th>
            <th>Ruolo</th>
            <th>CV</th>
            <th>Inviata il</th>
            <th class="text-end">Azioni</th>
          </tr>
        </thead>
        <tbody>
          @forelse($workRequests as $request)
            <tr>
              <td>{{ $request->name }}</td>
              <td>{{ $request->email }}</td>
              <td>{{ $request->role }}</td>
              <td>
                @if($request->cv_path)
                  <a href="{{ Storage::url($request->cv_path) }}" target="_blank">Scarica</a>
                @else
                  —
                @endif
              </td>
              <td>{{ $request->created_at?->format('d/m/Y H:i') }}</td>
              <td class="text-end">
                @if($request->status === \App\Models\WorkRequest::STATUS_PENDING)
                  <form action="{{ route('admin.work-requests.approve', $request) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-sm btn-success">Approva</button>
                  </form>
                  <form action="{{ route('admin.work-requests.reject', $request) }}" method="POST" class="d-inline ms-1">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-sm btn-danger">Rifiuta</button>
                  </form>
                @else
                  <span class="badge text-bg-{{ $request->status === \App\Models\WorkRequest::STATUS_ACCEPTED ? 'success' : 'danger' }}">
                    {{ ucfirst($request->status) }}
                  </span>
                  @if($request->reviewer)
                    <p class="small text-muted mb-0">Gestita da {{ $request->reviewer->name }}</p>
                  @endif
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted">Nessuna richiesta per questo stato.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      {{ $workRequests->links() }}
    </div>
  </div>
</x-layout>
