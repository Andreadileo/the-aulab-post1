<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkRequest;
use Illuminate\Http\Request;

class WorkRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', WorkRequest::STATUS_PENDING);

        $workRequests = WorkRequest::query()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.work-requests.index', compact('workRequests', 'status'));
    }

    public function approve(WorkRequest $workRequest)
    {
        if ($workRequest->status !== WorkRequest::STATUS_PENDING) {
            return back()->with('error', 'Questa richiesta è già stata processata.');
        }

        $workRequest->status = WorkRequest::STATUS_ACCEPTED;
        $workRequest->processed_by = auth()->id();
        $workRequest->processed_at = now();
        $workRequest->save();

        if ($workRequest->user) {
            $this->assignRole($workRequest->user, $workRequest->role);
        }

        return back()->with('success', 'Richiesta approvata e ruolo assegnato.');
    }

    public function reject(WorkRequest $workRequest)
    {
        if ($workRequest->status !== WorkRequest::STATUS_PENDING) {
            return back()->with('error', 'Questa richiesta è già stata processata.');
        }

        $workRequest->status = WorkRequest::STATUS_REJECTED;
        $workRequest->processed_by = auth()->id();
        $workRequest->processed_at = now();
        $workRequest->save();

        return back()->with('success', 'Richiesta rifiutata.');
    }

    protected function assignRole(User $user, string $role): void
    {
        if ($role === 'Writer') {
            $user->is_writer = true;
        }

        if ($role === 'Revisor') {
            $user->is_revisor = true;
        }

        $user->save();
    }
}
