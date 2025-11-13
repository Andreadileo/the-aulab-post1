<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $articles = Post::published()
            ->where('category_id', $category->id)
            ->with(['category', 'user', 'tags'])
            ->latest()
            ->paginate(9);

        return view('article.by-category', compact('category', 'articles'));
    }
}
