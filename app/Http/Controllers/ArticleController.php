<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\ArticleView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ArticleController extends Controller
{
    /**
     * Display the homepage with featured and latest articles
     */
    public function index()
    {
        // Get breaking news
        $breakingNews = Cache::remember('breaking_news', 600, function () {
            return Article::published()->breaking()->latest()->first();
        });

        // Get featured article
        $featured = Cache::remember('homepage.featured', 600, function () {
            return Article::published()->featured()->latest()->first();
        });

        // Get latest articles
        $articles = Article::published()
            ->with(['user', 'category'])
            ->latest('published_at')
            ->paginate(config('app.articles_per_page', 12));

        // Get trending articles (sidebar)
        $trending = Cache::remember('homepage.trending', 1800, function () {
            return Article::published()
                ->trending(7)
                ->with(['category'])
                ->take(5)
                ->get();
        });

        // Get active categories
        $categories = Cache::remember('active_categories', 3600, function () {
            return Category::active()->ordered()->get();
        });

        return view('articles.index', compact(
            'breakingNews',
            'featured',
            'articles',
            'trending',
            'categories'
        ));
    }

    /**
     * Display the specified article
     */
    public function show($slug)
    {
        $article = Article::published()
            ->with(['user', 'category', 'tags', 'approvedComments.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Record view
        $this->recordView($article);

        // Get related articles
        $related = Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->with(['category'])
            ->take(3)
            ->get();

        // Get comments with replies
        $comments = $article->approvedComments()
            ->parent()
            ->with(['user', 'approvedReplies.user'])
            ->latest()
            ->paginate(config('app.comments_per_page', 10));

        return view('articles.show', compact('article', 'related', 'comments'));
    }

    /**
     * Display articles by tag
     */
    public function tag($slug)
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();

        $articles = $tag->publishedArticles()
            ->with(['user', 'category'])
            ->latest('published_at')
            ->paginate(12);

        return view('articles.tag', compact('tag', 'articles'));
    }

    /**
     * Search articles
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        $categoryId = $request->input('category');

        $articles = Article::published()
            ->with(['user', 'category'])
            ->when($query, function($q) use ($query) {
                $q->where(function($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('content', 'like', "%{$query}%")
                      ->orWhere('excerpt', 'like', "%{$query}%");
                });
            })
            ->when($categoryId, function($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            })
            ->latest('published_at')
            ->paginate(12);

        $categories = Category::active()->get();

        return view('articles.search', compact('articles', 'query', 'categories', 'categoryId'));
    }

    /**
     * Record article view
     */
    private function recordView(Article $article)
    {
        $ip = request()->ip();
        $userAgent = request()->userAgent();

        // Check if this IP has viewed this article in the last hour
        $recentView = ArticleView::where('article_id', $article->id)
            ->where('ip_address', $ip)
            ->where('viewed_at', '>', now()->subHour())
            ->exists();

        if (!$recentView) {
            ArticleView::create([
                'article_id' => $article->id,
                'ip_address' => $ip,
                'user_agent' => $userAgent,
                'viewed_at' => now(),
            ]);

            $article->increment('views_count');
        }
    }
}
