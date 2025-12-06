<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display articles by category
     */
    public function show($slug)
    {
        $category = Category::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $articles = $category->publishedArticles()
            ->with(['user', 'category'])
            ->latest('published_at')
            ->paginate(12);

        return view('categories.show', compact('category', 'articles'));
    }
}
