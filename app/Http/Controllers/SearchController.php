<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class SearchController extends Controller
{
    /**
     * Ricerca semplice su titolo e body.
     * Se usi Scout/TNTSearch, puoi sostituire con Post::search($q)->paginate(12)
     */
    public function search(Request $request)
    {
        $q = trim($request->input('q', ''));

        if ($q === '') {
            $articles = collect();
            return view('search', compact('articles', 'q'));
        }

        try {
            $articles = Post::search($q)
                ->query(fn ($builder) => $builder->where('is_accepted', true))
                ->orderBy('id', 'desc')
                ->paginate(12)
                ->withQueryString();
        } catch (\Throwable $e) {
            $articles = Post::published()
                ->where(function ($builder) use ($q) {
                    $builder->where('title', 'like', "%{$q}%")
                        ->orWhere('subtitle', 'like', "%{$q}%")
                        ->orWhere('body', 'like', "%{$q}%");
                })
                ->with(['category', 'user', 'tags'])
                ->latest()
                ->paginate(12)
                ->withQueryString();
        }

        return view('search', compact('articles', 'q'));
    }
}
