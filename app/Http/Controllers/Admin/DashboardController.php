<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use App\Models\ArticleView;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function index()
    {
        // Get statistics
        $stats = [
            'total_articles' => Article::count(),
            'published_articles' => Article::published()->count(),
            'draft_articles' => Article::where('status', 'draft')->count(),
            'total_views_today' => ArticleView::today()->count(),
            'pending_comments' => Comment::pending()->count(),
            'total_categories' => Category::active()->count(),
        ];

        // Get trending articles this week
        $trendingArticles = Article::published()
            ->trending(7)
            ->with(['category', 'user'])
            ->take(5)
            ->get();

        // Get recent articles
        $recentArticles = Article::with(['category', 'user'])
            ->latest()
            ->take(10)
            ->get();

        // Get pending comments
        $pendingComments = Comment::pending()
            ->with(['article', 'user'])
            ->latest()
            ->take(5)
            ->get();

        // Get daily views for the last 7 days
        $dailyViews = ArticleView::select(
                DB::raw('DATE(viewed_at) as date'),
                DB::raw('COUNT(*) as views')
            )
            ->where('viewed_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard.index', compact(
            'stats',
            'trendingArticles',
            'recentArticles',
            'pendingComments',
            'dailyViews'
        ));
    }
}
