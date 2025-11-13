<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::published()->with(['category', 'user', 'tags'])->latest();

        if ($categorySlug = $request->get('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($authorId = $request->get('author')) {
            $query->where('user_id', $authorId);
        }

        $articles   = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $authors    = User::whereHas('posts', fn ($q) => $q->published())
            ->orderBy('name')
            ->get();

        return view('article.index', compact('articles', 'categories', 'authors'));
    }

    public function show(Post $post)
    {
        $this->authorize('view', $post);

        $post->loadMissing(['category', 'user', 'tags']);

        return view('article.show', ['article' => $post]);
    }

    public function create()
    {
        $this->authorize('create', Post::class);

        $categories = Category::orderBy('name')->get();
        $tags       = Tag::orderBy('name')->get();

        return view('article.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Post::class);

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'subtitle'    => ['nullable', 'string', 'max:255'],
            'body'        => ['required', 'string'],
            'image'       => ['required', 'image', 'max:4096'],
            'category_id' => ['required', 'exists:categories,id'],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['integer', 'exists:tags,id'],
        ]);

        $imagePath = $request->file('image')->store('articles', 'public');

        $post = Post::create([
            'title'       => $data['title'],
            'subtitle'    => $data['subtitle'] ?? null,
            'body'        => $data['body'],
            'image'       => $imagePath,
            'user_id'     => $request->user()->id,
            'category_id' => $data['category_id'],
            'is_accepted' => null,
        ]);

        $post->tags()->sync($data['tags'] ?? []);

        return redirect()->route($this->redirectRouteAfterWrite())->with('success', 'Articolo inviato in revisione.');
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);

        $categories = Category::orderBy('name')->get();
        $tags       = Tag::orderBy('name')->get();

        $post->load('tags');

        return view('article.edit', [
            'article'    => $post,
            'categories' => $categories,
            'tags'       => $tags,
        ]);
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'subtitle'    => ['nullable', 'string', 'max:255'],
            'body'        => ['required', 'string'],
            'image'       => ['nullable', 'image', 'max:4096'],
            'category_id' => ['required', 'exists:categories,id'],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['integer', 'exists:tags,id'],
        ]);

        $payload = [
            'title'          => $data['title'],
            'subtitle'       => $data['subtitle'] ?? null,
            'body'           => $data['body'],
            'category_id'    => $data['category_id'],
            'is_accepted'    => null,
            'rejection_reason' => null,
            'reviewed_by'    => null,
            'reviewed_at'    => null,
        ];

        if (!empty($data['image'])) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $payload['image'] = $request->file('image')->store('articles', 'public');
        }

        $post->update($payload);
        $post->tags()->sync($data['tags'] ?? []);

        return redirect()->route($this->redirectRouteAfterWrite())->with('success', 'Articolo aggiornato e inviato nuovamente in revisione.');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->tags()->detach();
        $post->delete();

        return redirect()->route($this->redirectRouteAfterWrite())->with('success', 'Articolo eliminato.');
    }

    public function byUser(User $user)
    {
        $articles = Post::published()
            ->where('user_id', $user->id)
            ->with(['category', 'user', 'tags'])
            ->latest()
            ->paginate(9);

        return view('article.by-user', compact('user', 'articles'));
    }

    private function redirectRouteAfterWrite(): string
    {
        return auth()->user()?->is_writer ? 'writer.dashboard' : 'articles.index';
    }
}
