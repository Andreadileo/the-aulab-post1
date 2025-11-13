<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Form di creazione articolo (solo utenti loggati, protetto via routes/web.php).
     */
    public function create(): View
    {
        // le categorie sono condivise in AppServiceProvider (allCategories)
        return view('article.create');
    }

    /**
     * Salvataggio articolo.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required','string','min:3','max:150','unique:articles,title'],
            'subtitle'    => ['nullable','string','max:200'],
            'body'        => ['required','string','min:10'],
            'image'       => ['required','image','max:2048'], // 2MB
            'category_id' => ['required','exists:categories,id'],
        ]);

        // Salva immagine nello storage pubblico
        $path = $request->file('image')->store('articles', 'public');

        $article = Article::create([
            'title'       => $data['title'],
            'subtitle'    => $data['subtitle'] ?? null,
            'body'        => $data['body'],
            'image'       => $path,
            'category_id' => $data['category_id'],
            'user_id'     => Auth::id(),
        ]);

        return redirect()->route('home')
            ->with('success', 'Articolo inserito correttamente!');
    }

    /**
     * Lista di tutti gli articoli (index).
     */
    public function index(): View
    {
        $articles = Article::with(['category','user'])
            ->latest('created_at')
            ->paginate(12);

        return view('article.index', compact('articles'));
    }

    /**
     * Pagina di dettaglio (show).
     */
    public function show(Article $article): View
    {
        $article->load(['category','user']);

        // Suggerimenti
        $more = Article::whereKeyNot($article->getKey())
            ->latest('created_at')
            ->take(3)
            ->get();

        return view('article.show', compact('article','more'));
    }

    /**
     * Filtra per categoria.
     */
    public function byCategory(Category $category): View
    {
        $articles = $category->articles()
            ->with(['category','user'])
            ->latest('created_at')
            ->paginate(12);

        return view('article.by-category', compact('category','articles'));
    }

    /**
     * Filtra per autore.
     */
    public function byUser(User $user): View
    {
        $articles = $user->articles()
            ->with(['category','user'])
            ->latest('created_at')
            ->paginate(12);

        return view('article.by-user', compact('user','articles'));
    }
}
