<?php

namespace App\Http\Controllers;

use App\Models\Post;

class WriterController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $pendingArticles = $user->posts()
            ->whereNull('is_accepted')
            ->with(['category', 'tags'])
            ->latest()
            ->get();

        $acceptedArticles = $user->posts()
            ->where('is_accepted', true)
            ->with(['category', 'tags'])
            ->latest('reviewed_at')
            ->get();

        $rejectedArticles = $user->posts()
            ->where('is_accepted', false)
            ->with(['category', 'tags'])
            ->latest('reviewed_at')
            ->get();

        return view('writer.dashboard', compact('pendingArticles', 'acceptedArticles', 'rejectedArticles'));
    }
}
