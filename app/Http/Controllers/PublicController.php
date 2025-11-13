<?php

namespace App\Http\Controllers;

use App\Mail\CareerRequestMail;
use App\Models\Category;
use App\Models\Post;
use App\Models\WorkRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only(['careersSubmit']);
    }

    /**
     * Homepage: ultimi articoli approvati e categorie in evidenza.
     */
    public function home()
    {
        $latestArticles = Post::published()
            ->with(['category', 'user', 'tags'])
            ->latest()
            ->take(6)
            ->get();

        $featuredCategories = Category::withCount(['posts' => function ($query) {
                $query->published();
            }])
            ->orderByDesc('posts_count')
            ->take(6)
            ->get();

        return view('home', compact('latestArticles', 'featuredCategories'));
    }

    /**
     * Pagina "Lavora con noi".
     */
    public function careers()
    {
        $roles = ['Writer', 'Revisor'];
        $pendingRequest = auth()->check()
            ? WorkRequest::where('user_id', auth()->id())
                ->where('status', WorkRequest::STATUS_PENDING)
                ->latest()
                ->first()
            : null;

        return view('careers', compact('roles', 'pendingRequest'));
    }

    /**
     * Invio candidatura.
     */
    public function careersSubmit(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email'],
            'role'    => ['required', 'in:Writer,Revisor'],
            'message' => ['required', 'string', 'min:10'],
            'cv'      => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
        ]);

        $alreadyPending = WorkRequest::where('user_id', $request->user()->id)
            ->where('role', $data['role'])
            ->where('status', WorkRequest::STATUS_PENDING)
            ->exists();

        if ($alreadyPending) {
            return back()
                ->withErrors(['role' => 'Hai già una richiesta in revisione per questo ruolo.'])
                ->withInput();
        }

        $cvPath = $request->file('cv')?->store('careers', 'public');

        $workRequest = WorkRequest::create([
            'name'        => $data['name'],
            'email'       => $data['email'],
            'role'        => $data['role'],
            'message'     => $data['message'],
            'cv_path'     => $cvPath,
            'status'      => WorkRequest::STATUS_PENDING,
            'user_id'     => $request->user()->id,
        ]);

        Mail::to(config('mail.from.address'))
            ->send(new CareerRequestMail($workRequest));

        return back()->with('success', 'Grazie! La tua candidatura è stata inviata e sarà revisionata al più presto.');
    }
}
