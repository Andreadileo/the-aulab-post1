<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class RevisorController extends Controller
{
    public function dashboard()
    {
        $pendingArticles = Post::whereNull('is_accepted')
            ->with(['user', 'category'])
            ->latest()
            ->paginate(10);

        $recentlyReviewed = Post::whereNotNull('is_accepted')
            ->with(['user'])
            ->latest('reviewed_at')
            ->take(5)
            ->get();

        return view('revisor.dashboard', compact('pendingArticles', 'recentlyReviewed'));
    }

    public function accept(Post $post)
    {
        $post->update([
            'is_accepted'       => true,
            'rejection_reason'  => null,
            'reviewed_by'       => auth()->id(),
            'reviewed_at'       => now(),
        ]);

        return back()->with('success', 'Articolo accettato con successo.');
    }

    public function reject(Request $request, Post $post)
    {
        $data = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $post->update([
            'is_accepted'      => false,
            'rejection_reason' => $data['rejection_reason'] ?? null,
            'reviewed_by'      => auth()->id(),
            'reviewed_at'      => now(),
        ]);

        return back()->with('success', 'Articolo rifiutato.');
    }
}
