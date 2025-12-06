# Technical Specifications - Teropong Gowa

## 1. Package Dependencies

### Backend (Composer)
```json
{
  "require": {
    "php": "^8.2",
    "laravel/framework": "^12.0",
    "laravel/tinker": "^2.10.1",
    "livewire/livewire": "^3.0",
    "intervention/image": "^3.0",
    "spatie/laravel-sluggable": "^3.6"
  },
  "require-dev": {
    "fakerphp/faker": "^1.23",
    "laravel/pail": "^1.2.2",
    "laravel/pint": "^1.24",
    "laravel/sail": "^1.41",
    "mockery/mockery": "^1.6",
    "nunomaduro/collision": "^8.6",
    "phpunit/phpunit": "^11.5.3"
  }
}
```

### Frontend (NPM)
```json
{
  "devDependencies": {
    "@tailwindcss/vite": "^4.0.0",
    "axios": "^1.11.0",
    "concurrently": "^9.0.1",
    "laravel-vite-plugin": "^2.0.0",
    "tailwindcss": "^4.0.0",
    "vite": "^7.0.7",
    "@tailwindcss/typography": "^0.5.10",
    "@tailwindcss/forms": "^0.5.7",
    "alpinejs": "^3.13.0"
  }
}
```

## 2. Environment Configuration

### Development (.env)
```env
APP_NAME="Teropong Gowa"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Makassar
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=teropong_gowa
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@teropong-gowa.com"
MAIL_FROM_NAME="${APP_NAME}"

# Image Upload Settings
MAX_IMAGE_SIZE=2048
ALLOWED_IMAGE_TYPES=jpg,jpeg,png,gif,webp

# Pagination
ARTICLES_PER_PAGE=12
COMMENTS_PER_PAGE=10
ADMIN_ARTICLES_PER_PAGE=20

# Cache Settings
CACHE_HOMEPAGE_MINUTES=10
CACHE_ARTICLE_MINUTES=60
CACHE_TRENDING_MINUTES=30
```

### Production (.env.production)
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://teropong-gowa.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=teropong_gowa
DB_USERNAME=production_user
DB_PASSWORD=secure_password

FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your_key
AWS_SECRET_ACCESS_KEY=your_secret
AWS_DEFAULT_REGION=ap-southeast-1
AWS_BUCKET=teropong-gowa-media

CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

## 3. Model Specifications

### Article Model
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Article extends Model
{
    use HasFactory, SoftDeletes, HasSlug;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'image_caption',
        'status',
        'is_featured',
        'is_breaking',
        'views_count',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_breaking' => 'boolean',
        'published_at' => 'datetime',
    ];

    // Relationships
    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function tags() { return $this->belongsToMany(Tag::class); }
    public function comments() { return $this->hasMany(Comment::class); }
    public function views() { return $this->hasMany(ArticleView::class); }

    // Scopes
    public function scopePublished($query) {
        return $query->where('status', 'published')
                    ->where('published_at', '<=', now());
    }

    public function scopeFeatured($query) {
        return $query->where('is_featured', true);
    }

    public function scopeBreaking($query) {
        return $query->where('is_breaking', true);
    }

    public function scopeTrending($query, $days = 7) {
        return $query->where('published_at', '>=', now()->subDays($days))
                    ->orderBy('views_count', 'desc');
    }

    // Accessors
    public function getReadingTimeAttribute() {
        $words = str_word_count(strip_tags($this->content));
        $minutes = ceil($words / 200);
        return $minutes . ' min read';
    }

    // Methods
    public function incrementViews() {
        $this->increment('views_count');
    }

    public function getSlugOptions(): SlugOptions {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }
}
```

## 4. Controller Structure

### ArticleController (Public)
```php
<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index() {
        $featured = Article::published()->featured()->latest()->first();
        $articles = Article::published()->latest()->paginate(12);
        $trending = Article::published()->trending()->take(5)->get();
        $categories = Category::active()->get();
        
        return view('articles.index', compact('featured', 'articles', 'trending', 'categories'));
    }

    public function show($slug) {
        $article = Article::published()->where('slug', $slug)->firstOrFail();
        $article->incrementViews();
        
        $related = Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->take(3)
            ->get();
        
        return view('articles.show', compact('article', 'related'));
    }

    public function category($slug) {
        $category = Category::where('slug', $slug)->firstOrFail();
        $articles = Article::published()
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(12);
        
        return view('articles.category', compact('category', 'articles'));
    }

    public function search(Request $request) {
        $query = $request->input('q');
        $articles = Article::published()
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%");
            })
            ->latest()
            ->paginate(12);
        
        return view('articles.search', compact('articles', 'query'));
    }
}
```

### Admin\ArticleController
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ArticleController extends Controller
{
    public function index() {
        $articles = Article::with(['user', 'category'])
            ->latest()
            ->paginate(20);
        
        return view('admin.articles.index', compact('articles'));
    }

    public function create() {
        $categories = Category::active()->get();
        $tags = Tag::all();
        
        return view('admin.articles.create', compact('categories', 'tags'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'required|max:500',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'featured_image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
            'is_featured' => 'boolean',
            'is_breaking' => 'boolean',
            'published_at' => 'nullable|date',
            'tags' => 'array',
        ]);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $this->uploadImage($request->file('featured_image'));
        }

        $validated['user_id'] = auth()->id();
        
        $article = Article::create($validated);
        
        if ($request->has('tags')) {
            $article->tags()->sync($request->tags);
        }

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dibuat');
    }

    private function uploadImage($file) {
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = 'articles/' . $filename;
        
        // Resize and optimize image
        $image = Image::make($file)
            ->resize(1200, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->encode('jpg', 80);
        
        Storage::disk('public')->put($path, $image);
        
        return $path;
    }
}
```

## 5. Validation Rules

### Article Validation
```php
[
    'title' => 'required|string|max:255',
    'excerpt' => 'required|string|max:500',
    'content' => 'required|string',
    'category_id' => 'required|exists:categories,id',
    'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
    'image_caption' => 'nullable|string|max:255',
    'status' => 'required|in:draft,published,archived',
    'is_featured' => 'boolean',
    'is_breaking' => 'boolean',
    'published_at' => 'nullable|date',
    'tags' => 'array',
    'tags.*' => 'exists:tags,id',
]
```

### Comment Validation
```php
[
    'name' => 'required_without:user_id|string|max:100',
    'email' => 'required_without:user_id|email|max:100',
    'content' => 'required|string|max:1000',
    'article_id' => 'required|exists:articles,id',
    'parent_id' => 'nullable|exists:comments,id',
]
```

### Category Validation
```php
[
    'name' => 'required|string|max:100|unique:categories,name',
    'description' => 'nullable|string|max:500',
    'color' => 'nullable|string|max:7', // hex color
    'icon' => 'nullable|string|max:50',
    'order' => 'integer|min:0',
    'is_active' => 'boolean',
]
```

## 6. Middleware Configuration

### Admin Middleware
```php
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('articles', ArticleController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('tags', TagController::class);
    Route::get('comments', [CommentController::class, 'index'])->name('comments.index');
    Route::put('comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
});
```

### Rate Limiting
```php
// In RouteServiceProvider
RateLimiter::for('comments', function (Request $request) {
    return Limit::perMinute(3)->by($request->ip());
});

// In routes
Route::post('/articles/{article}/comments', [CommentController::class, 'store'])
    ->middleware('throttle:comments');
```

## 7. Cache Strategy

### Homepage Cache
```php
$featured = Cache::remember('homepage.featured', 600, function () {
    return Article::published()->featured()->latest()->first();
});

$trending = Cache::remember('homepage.trending', 1800, function () {
    return Article::published()->trending()->take(5)->get();
});
```

### Article Cache
```php
$article = Cache::remember("article.{$slug}", 3600, function () use ($slug) {
    return Article::published()->where('slug', $slug)->firstOrFail();
});
```

## 8. Image Processing

### Image Sizes
- **Featured Image**: 1200x675px (16:9 ratio)
- **Thumbnail**: 400x225px (16:9 ratio)
- **Small Thumbnail**: 200x113px (16:9 ratio)

### Image Optimization
```php
use Intervention\Image\Facades\Image;

public function processImage($file) {
    $sizes = [
        'large' => [1200, 675],
        'medium' => [800, 450],
        'thumbnail' => [400, 225],
        'small' => [200, 113],
    ];

    $filename = time() . '_' . Str::random(10);
    $paths = [];

    foreach ($sizes as $size => $dimensions) {
        $image = Image::make($file)
            ->fit($dimensions[0], $dimensions[1])
            ->encode('jpg', 80);
        
        $path = "articles/{$size}/{$filename}.jpg";
        Storage::disk('public')->put($path, $image);
        $paths[$size] = $path;
    }

    return $paths;
}
```

## 9. SEO Implementation

### Meta Tags Helper
```php
// In Article Model
public function getMetaTitleAttribute() {
    return $this->title . ' - Teropong Gowa';
}

public function getMetaDescriptionAttribute() {
    return Str::limit(strip_tags($this->excerpt), 160);
}

public function getMetaKeywordsAttribute() {
    return $this->tags->pluck('name')->implode(', ');
}
```

### Blade Template
```blade
@section('meta')
    <meta name="description" content="{{ $article->meta_description }}">
    <meta name="keywords" content="{{ $article->meta_keywords }}">
    
    <!-- Open Graph -->
    <meta property="og:title" content="{{ $article->meta_title }}">
    <meta property="og:description" content="{{ $article->meta_description }}">
    <meta property="og:image" content="{{ asset('storage/' . $article->featured_image) }}">
    <meta property="og:url" content="{{ route('articles.show', $article->slug) }}">
    <meta property="og:type" content="article">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $article->meta_title }}">
    <meta name="twitter:description" content="{{ $article->meta_description }}">
    <meta name="twitter:image" content="{{ asset('storage/' . $article->featured_image) }}">
@endsection
```

## 10. Testing Strategy

### Feature Tests
```php
// tests/Feature/ArticleTest.php
public function test_can_view_published_article() {
    $article = Article::factory()->published()->create();
    
    $response = $this->get(route('articles.show', $article->slug));
    
    $response->assertStatus(200);
    $response->assertSee($article->title);
}

public function test_cannot_view_draft_article() {
    $article = Article::factory()->draft()->create();
    
    $response = $this->get(route('articles.show', $article->slug));
    
    $response->assertStatus(404);
}
```

### Unit Tests
```php
// tests/Unit/ArticleTest.php
public function test_article_has_reading_time() {
    $article = Article::factory()->create([
        'content' => str_repeat('word ', 200)
    ]);
    
    $this->assertEquals('1 min read', $article->reading_time);
}
```

## 11. Performance Benchmarks

### Target Metrics
- **Homepage Load Time**: < 2 seconds
- **Article Page Load Time**: < 1.5 seconds
- **Time to First Byte (TTFB)**: < 500ms
- **Lighthouse Score**: > 90
- **Database Queries per Page**: < 10
- **Image Load Time**: < 1 second

### Optimization Techniques
1. Database indexing on frequently queried columns
2. Eager loading relationships
3. Query result caching
4. Image lazy loading
5. CDN for static assets
6. Gzip compression
7. Browser caching headers
8. Minified CSS/JS
