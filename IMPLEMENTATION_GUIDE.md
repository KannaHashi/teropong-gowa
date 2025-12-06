# Implementation Guide - Teropong Gowa

Panduan implementasi step-by-step untuk membangun website berita Teropong Gowa.

## Phase 1: Setup & Foundation (Hari 1-2)

### Step 1: Install Dependencies
```bash
# Install Livewire
composer require livewire/livewire

# Install package tambahan
composer require intervention/image
composer require spatie/laravel-sluggable

# Install frontend dependencies
npm install
npm install @tailwindcss/typography @tailwindcss/forms
```

### Step 2: Configure Environment
```bash
# Copy .env.example ke .env
cp .env.example .env

# Generate application key
php artisan key:generate

# Create MySQL database
mysql -u root -p -e "CREATE DATABASE teropong_gowa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Update .env
APP_NAME="Teropong Gowa"
APP_TIMEZONE=Asia/Makassar
APP_LOCALE=id
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=teropong_gowa
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 3: Create Database Migrations
```bash
# Create migrations
php artisan make:migration create_categories_table
php artisan make:migration create_articles_table
php artisan make:migration create_tags_table
php artisan make:migration create_article_tag_table
php artisan make:migration create_comments_table
php artisan make:migration create_article_views_table
php artisan make:migration add_role_to_users_table
```

**Migration Files Content:**

**create_categories_table.php:**
```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->string('color', 7)->nullable();
    $table->string('icon', 50)->nullable();
    $table->integer('order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    
    $table->index('slug');
    $table->index('is_active');
});
```

**create_articles_table.php:**
```php
Schema::create('articles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('category_id')->constrained()->onDelete('cascade');
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('excerpt');
    $table->longText('content');
    $table->string('featured_image')->nullable();
    $table->string('image_caption')->nullable();
    $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
    $table->boolean('is_featured')->default(false);
    $table->boolean('is_breaking')->default(false);
    $table->integer('views_count')->default(0);
    $table->timestamp('published_at')->nullable();
    $table->timestamps();
    $table->softDeletes();
    
    $table->index('slug');
    $table->index('status');
    $table->index('published_at');
    $table->index('views_count');
    $table->index(['is_featured', 'published_at']);
});
```

**create_tags_table.php:**
```php
Schema::create('tags', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->timestamps();
    
    $table->index('slug');
});
```

**create_article_tag_table.php:**
```php
Schema::create('article_tag', function (Blueprint $table) {
    $table->foreignId('article_id')->constrained()->onDelete('cascade');
    $table->foreignId('tag_id')->constrained()->onDelete('cascade');
    
    $table->primary(['article_id', 'tag_id']);
});
```

**create_comments_table.php:**
```php
Schema::create('comments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('article_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
    $table->string('name')->nullable();
    $table->string('email')->nullable();
    $table->text('content');
    $table->boolean('is_approved')->default(false);
    $table->foreignId('parent_id')->nullable()->constrained('comments')->onDelete('cascade');
    $table->timestamps();
    $table->softDeletes();
    
    $table->index('article_id');
    $table->index('is_approved');
});
```

**create_article_views_table.php:**
```php
Schema::create('article_views', function (Blueprint $table) {
    $table->id();
    $table->foreignId('article_id')->constrained()->onDelete('cascade');
    $table->string('ip_address');
    $table->text('user_agent')->nullable();
    $table->timestamp('viewed_at');
    
    $table->index('article_id');
    $table->index('viewed_at');
});
```

**add_role_to_users_table.php:**
```php
Schema::table('users', function (Blueprint $table) {
    $table->enum('role', ['admin', 'editor', 'author'])->default('author')->after('email');
    $table->string('avatar')->nullable()->after('role');
    $table->text('bio')->nullable()->after('avatar');
});
```

### Step 4: Run Migrations
```bash
php artisan migrate
```

## Phase 2: Models & Relationships (Hari 2-3)

### Step 5: Create Models
```bash
php artisan make:model Category
php artisan make:model Article
php artisan make:model Tag
php artisan make:model Comment
php artisan make:model ArticleView
```

### Step 6: Define Model Relationships
Lihat contoh lengkap di [`TECHNICAL_SPECS.md`](TECHNICAL_SPECS.md:44) untuk implementasi model.

### Step 7: Create Factories & Seeders
```bash
php artisan make:factory CategoryFactory
php artisan make:factory ArticleFactory
php artisan make:factory TagFactory
php artisan make:factory CommentFactory

php artisan make:seeder CategorySeeder
php artisan make:seeder ArticleSeeder
php artisan make:seeder TagSeeder
php artisan make:seeder UserSeeder
```

**CategorySeeder.php:**
```php
public function run() {
    $categories = [
        ['name' => 'Politik', 'slug' => 'politik', 'color' => '#DC2626', 'icon' => 'politics'],
        ['name' => 'Ekonomi', 'slug' => 'ekonomi', 'color' => '#059669', 'icon' => 'economy'],
        ['name' => 'Budaya', 'slug' => 'budaya', 'color' => '#7C3AED', 'icon' => 'culture'],
        ['name' => 'Olahraga', 'slug' => 'olahraga', 'color' => '#2563EB', 'icon' => 'sports'],
        ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'color' => '#EA580C', 'icon' => 'education'],
        ['name' => 'Kesehatan', 'slug' => 'kesehatan', 'color' => '#0891B2', 'icon' => 'health'],
    ];

    foreach ($categories as $index => $category) {
        Category::create(array_merge($category, ['order' => $index + 1]));
    }
}
```

## Phase 3: Admin Panel (Hari 3-5)

### Step 8: Create Admin Middleware
```bash
php artisan make:middleware AdminMiddleware
```

**AdminMiddleware.php:**
```php
public function handle(Request $request, Closure $next) {
    if (!auth()->check() || auth()->user()->role !== 'admin') {
        abort(403, 'Unauthorized action.');
    }
    return $next($request);
}
```

Register di `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```

### Step 9: Create Admin Controllers
```bash
php artisan make:controller Admin/DashboardController
php artisan make:controller Admin/ArticleController --resource
php artisan make:controller Admin/CategoryController --resource
php artisan make:controller Admin/TagController --resource
php artisan make:controller Admin/CommentController
```

### Step 10: Define Admin Routes
**routes/web.php:**
```php
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\CommentController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('articles', AdminArticleController::class);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('tags', TagController::class)->except(['show', 'create', 'edit']);
    
    Route::get('comments', [CommentController::class, 'index'])->name('comments.index');
    Route::put('comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});
```

### Step 11: Create Admin Views
```bash
# Create admin layout
mkdir -p resources/views/admin/layouts
touch resources/views/admin/layouts/app.blade.php
touch resources/views/admin/layouts/sidebar.blade.php

# Create admin pages
mkdir -p resources/views/admin/{dashboard,articles,categories,tags,comments}
touch resources/views/admin/dashboard/index.blade.php
touch resources/views/admin/articles/{index,create,edit}.blade.php
touch resources/views/admin/categories/{index,create,edit}.blade.php
touch resources/views/admin/comments/index.blade.php
```

## Phase 4: Public Frontend (Hari 5-8)

### Step 12: Create Public Controllers
```bash
php artisan make:controller ArticleController
php artisan make:controller CategoryController
php artisan make:controller CommentController
php artisan make:controller PageController
```

### Step 13: Define Public Routes
**routes/web.php:**
```php
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PageController;

Route::get('/', [ArticleController::class, 'index'])->name('home');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/kategori/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/tag/{slug}', [ArticleController::class, 'tag'])->name('articles.tag');
Route::get('/cari', [ArticleController::class, 'search'])->name('articles.search');

Route::post('/artikel/{article}/komentar', [CommentController::class, 'store'])
    ->name('comments.store')
    ->middleware('throttle:comments');

Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [PageController::class, 'sendContact'])->name('contact.send');
```

### Step 14: Create Public Views
```bash
# Create layouts
mkdir -p resources/views/layouts
touch resources/views/layouts/app.blade.php
touch resources/views/layouts/header.blade.php
touch resources/views/layouts/footer.blade.php

# Create components
mkdir -p resources/views/components
touch resources/views/components/article-card.blade.php
touch resources/views/components/category-badge.blade.php
touch resources/views/components/trending-sidebar.blade.php

# Create pages
mkdir -p resources/views/{articles,categories,pages}
touch resources/views/articles/{index,show}.blade.php
touch resources/views/categories/show.blade.php
touch resources/views/pages/{about,contact}.blade.php
```

## Phase 5: Styling & Design (Hari 8-10)

### Step 15: Configure Tailwind CSS
**tailwind.config.js:**
```javascript
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#FEF2F2',
          100: '#FEE2E2',
          200: '#FECACA',
          300: '#FCA5A5',
          400: '#F87171',
          500: '#EF4444',
          600: '#DC2626',
          700: '#B91C1C',
          800: '#991B1B',
          900: '#7F1D1D',
        },
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
    require('@tailwindcss/forms'),
  ],
}
```

### Step 16: Create Design System Components
Implementasi komponen UI dengan Tailwind CSS sesuai tema merah-putih Gowa.

## Phase 6: Features Implementation (Hari 10-12)

### Step 17: Implement Image Upload
```php
// In ArticleController
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

private function handleImageUpload($file) {
    $filename = time() . '_' . Str::random(10) . '.jpg';
    
    // Create different sizes
    $sizes = [
        'large' => [1200, 675],
        'medium' => [800, 450],
        'thumbnail' => [400, 225],
    ];
    
    foreach ($sizes as $size => $dimensions) {
        $image = Image::make($file)
            ->fit($dimensions[0], $dimensions[1])
            ->encode('jpg', 80);
        
        Storage::disk('public')->put(
            "articles/{$size}/{$filename}",
            $image
        );
    }
    
    return "articles/large/{$filename}";
}
```

### Step 18: Implement Search Functionality
```php
public function search(Request $request) {
    $query = $request->input('q');
    $categoryId = $request->input('category');
    
    $articles = Article::published()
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
        ->latest()
        ->paginate(12);
    
    return view('articles.search', compact('articles', 'query'));
}
```

### Step 19: Implement Comment System
```php
public function store(Request $request, Article $article) {
    $validated = $request->validate([
        'name' => 'required_without:user_id|string|max:100',
        'email' => 'required_without:user_id|email|max:100',
        'content' => 'required|string|max:1000',
        'parent_id' => 'nullable|exists:comments,id',
    ]);
    
    $comment = $article->comments()->create([
        'user_id' => auth()->id(),
        'name' => $validated['name'] ?? auth()->user()->name,
        'email' => $validated['email'] ?? auth()->user()->email,
        'content' => $validated['content'],
        'parent_id' => $validated['parent_id'] ?? null,
        'is_approved' => false,
    ]);
    
    return back()->with('success', 'Komentar Anda telah dikirim dan menunggu persetujuan.');
}
```

### Step 20: Implement View Counter
```php
public function show($slug) {
    $article = Article::published()->where('slug', $slug)->firstOrFail();
    
    // Track view
    $ip = request()->ip();
    $userAgent = request()->userAgent();
    
    ArticleView::create([
        'article_id' => $article->id,
        'ip_address' => $ip,
        'user_agent' => $userAgent,
        'viewed_at' => now(),
    ]);
    
    $article->increment('views_count');
    
    // Rest of the code...
}
```

## Phase 7: Testing & Optimization (Hari 12-14)

### Step 21: Create Tests
```bash
php artisan make:test ArticleTest
php artisan make:test Admin/ArticleControllerTest
```

### Step 22: Optimize Performance
```bash
# Create storage link
php artisan storage:link

# Optimize configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build assets
npm run build
```

### Step 23: Setup Caching
```php
// In ArticleController
public function index() {
    $featured = Cache::remember('homepage.featured', 600, function () {
        return Article::published()->featured()->latest()->first();
    });
    
    $trending = Cache::remember('homepage.trending', 1800, function () {
        return Article::published()->trending()->take(5)->get();
    });
    
    // Rest of the code...
}
```

## Phase 8: Deployment (Hari 14-15)

### Step 24: Prepare for Production
```bash
# Update .env for production
APP_ENV=production
APP_DEBUG=false

# Run migrations
php artisan migrate --force

# Seed initial data
php artisan db:seed

# Optimize
php artisan optimize
```

### Step 25: Deploy to Server
1. Upload files to server
2. Configure web server (Nginx/Apache)
3. Setup SSL certificate
4. Configure domain
5. Setup cron jobs for scheduled tasks
6. Configure queue workers
7. Setup backup strategy

## Checklist Completion

- [ ] Database schema created
- [ ] Models and relationships defined
- [ ] Authentication system setup
- [ ] Admin panel implemented
- [ ] Public frontend created
- [ ] Image upload working
- [ ] Search functionality implemented
- [ ] Comment system working
- [ ] View counter tracking
- [ ] Responsive design completed
- [ ] SEO optimization done
- [ ] Performance optimized
- [ ] Tests written and passing
- [ ] Documentation complete
- [ ] Ready for deployment

## Maintenance Tasks

### Daily
- Monitor error logs
- Check comment moderation queue
- Review analytics

### Weekly
- Database backup
- Update trending articles cache
- Review and approve pending comments

### Monthly
- Update dependencies
- Security audit
- Performance review
- Content audit

## Support & Resources

- Laravel Documentation: https://laravel.com/docs
- Tailwind CSS: https://tailwindcss.com/docs
- Intervention Image: http://image.intervention.io/
- Laravel Breeze: https://laravel.com/docs/starter-kits
