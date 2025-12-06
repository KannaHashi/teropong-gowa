# Livewire Implementation Guide - Teropong Gowa

Panduan lengkap implementasi Livewire 3 untuk website Teropong Gowa.

## 1. Setup Livewire

### Install Livewire
```bash
composer require livewire/livewire
```

### Publish Livewire Config (Optional)
```bash
php artisan livewire:publish --config
```

### Include Livewire Assets
Di layout utama (`resources/views/layouts/app.blade.php`):

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Teropong Gowa')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    @yield('content')
    
    @livewireScripts
</body>
</html>
```

## 2. Livewire Components Structure

### Public Components (Frontend)
```
app/Livewire/
├── ArticleList.php          # Homepage article listing
├── ArticleSearch.php        # Search functionality
├── CommentSection.php       # Article comments
├── TrendingSidebar.php      # Trending articles sidebar
└── CategoryFilter.php       # Category filtering
```

### Admin Components (Backend)
```
app/Livewire/Admin/
├── Dashboard.php            # Admin dashboard stats
├── ArticleTable.php         # Article management table
├── ArticleForm.php          # Create/Edit article form
├── CategoryManager.php      # Category CRUD
├── CommentModeration.php    # Comment approval
└── TagManager.php           # Tag management
```

## 3. Public Frontend Components

### 3.1 ArticleList Component

**Create Component:**
```bash
php artisan make:livewire ArticleList
```

**app/Livewire/ArticleList.php:**
```php
<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Article;
use App\Models\Category;

class ArticleList extends Component
{
    use WithPagination;
    
    public $categoryId = null;
    public $sortBy = 'latest'; // latest, trending, featured
    
    public function mount($categoryId = null)
    {
        $this->categoryId = $categoryId;
    }
    
    public function updatedCategoryId()
    {
        $this->resetPage();
    }
    
    public function updatedSortBy()
    {
        $this->resetPage();
    }
    
    public function render()
    {
        $query = Article::published()->with(['category', 'user']);
        
        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }
        
        switch ($this->sortBy) {
            case 'trending':
                $query->trending()->orderBy('views_count', 'desc');
                break;
            case 'featured':
                $query->featured()->latest();
                break;
            default:
                $query->latest();
        }
        
        return view('livewire.article-list', [
            'articles' => $query->paginate(12),
            'categories' => Category::active()->get(),
        ]);
    }
}
```

**resources/views/livewire/article-list.blade.php:**
```blade
<div>
    <!-- Filter Section -->
    <div class="mb-6 flex flex-wrap gap-4">
        <select wire:model.live="categoryId" class="rounded-lg border-gray-300">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        
        <select wire:model.live="sortBy" class="rounded-lg border-gray-300">
            <option value="latest">Terbaru</option>
            <option value="trending">Trending</option>
            <option value="featured">Featured</option>
        </select>
    </div>
    
    <!-- Articles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($articles as $article)
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <a href="{{ route('articles.show', $article->slug) }}">
                    <img src="{{ asset('storage/' . $article->featured_image) }}" 
                         alt="{{ $article->title }}"
                         class="w-full h-48 object-cover">
                </a>
                
                <div class="p-4">
                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded"
                          style="background-color: {{ $article->category->color }}20; color: {{ $article->category->color }}">
                        {{ $article->category->name }}
                    </span>
                    
                    <h3 class="mt-2 text-lg font-bold">
                        <a href="{{ route('articles.show', $article->slug) }}" 
                           class="hover:text-primary-600">
                            {{ $article->title }}
                        </a>
                    </h3>
                    
                    <p class="mt-2 text-sm text-gray-600">
                        {{ Str::limit($article->excerpt, 100) }}
                    </p>
                    
                    <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                        <span>{{ $article->published_at->diffForHumans() }}</span>
                        <span>{{ $article->views_count }} views</span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="mt-8">
        {{ $articles->links() }}
    </div>
</div>
```

### 3.2 ArticleSearch Component

**Create Component:**
```bash
php artisan make:livewire ArticleSearch
```

**app/Livewire/ArticleSearch.php:**
```php
<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Article;

class ArticleSearch extends Component
{
    use WithPagination;
    
    public $search = '';
    public $categoryId = null;
    
    public function updatedSearch()
    {
        $this->resetPage();
    }
    
    public function updatedCategoryId()
    {
        $this->resetPage();
    }
    
    public function render()
    {
        $articles = Article::published()
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('title', 'like', "%{$this->search}%")
                      ->orWhere('content', 'like', "%{$this->search}%")
                      ->orWhere('excerpt', 'like', "%{$this->search}%");
                });
            })
            ->when($this->categoryId, function($query) {
                $query->where('category_id', $this->categoryId);
            })
            ->latest()
            ->paginate(12);
        
        return view('livewire.article-search', [
            'articles' => $articles,
        ]);
    }
}
```

**resources/views/livewire/article-search.blade.php:**
```blade
<div>
    <div class="mb-6">
        <input type="text" 
               wire:model.live.debounce.300ms="search"
               placeholder="Cari artikel..."
               class="w-full px-4 py-2 rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
        
        @if($search)
            <p class="mt-2 text-sm text-gray-600">
                Hasil pencarian untuk: <strong>{{ $search }}</strong>
            </p>
        @endif
    </div>
    
    <div class="space-y-4">
        @forelse($articles as $article)
            <article class="bg-white rounded-lg shadow p-4">
                <h3 class="text-lg font-bold">
                    <a href="{{ route('articles.show', $article->slug) }}" 
                       class="hover:text-primary-600">
                        {{ $article->title }}
                    </a>
                </h3>
                <p class="mt-2 text-sm text-gray-600">
                    {{ Str::limit($article->excerpt, 150) }}
                </p>
            </article>
        @empty
            <p class="text-center text-gray-500 py-8">
                Tidak ada artikel yang ditemukan.
            </p>
        @endforelse
    </div>
    
    <div class="mt-6">
        {{ $articles->links() }}
    </div>
</div>
```

### 3.3 CommentSection Component

**Create Component:**
```bash
php artisan make:livewire CommentSection
```

**app/Livewire/CommentSection.php:**
```php
<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;
use App\Models\Comment;

class CommentSection extends Component
{
    public Article $article;
    public $name = '';
    public $email = '';
    public $content = '';
    public $parentId = null;
    
    protected $rules = [
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:100',
        'content' => 'required|string|max:1000',
    ];
    
    public function mount(Article $article)
    {
        $this->article = $article;
        
        if (auth()->check()) {
            $this->name = auth()->user()->name;
            $this->email = auth()->user()->email;
        }
    }
    
    public function submitComment()
    {
        $this->validate();
        
        Comment::create([
            'article_id' => $this->article->id,
            'user_id' => auth()->id(),
            'name' => $this->name,
            'email' => $this->email,
            'content' => $this->content,
            'parent_id' => $this->parentId,
            'is_approved' => false,
        ]);
        
        $this->reset(['content', 'parentId']);
        
        session()->flash('message', 'Komentar Anda telah dikirim dan menunggu persetujuan.');
    }
    
    public function reply($commentId)
    {
        $this->parentId = $commentId;
    }
    
    public function cancelReply()
    {
        $this->parentId = null;
    }
    
    public function render()
    {
        return view('livewire.comment-section', [
            'comments' => $this->article->comments()
                ->whereNull('parent_id')
                ->where('is_approved', true)
                ->with('replies')
                ->latest()
                ->get(),
        ]);
    }
}
```

## 4. Admin Components

### 4.1 Dashboard Component

**Create Component:**
```bash
php artisan make:livewire Admin/Dashboard
```

**app/Livewire/Admin/Dashboard.php:**
```php
<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Article;
use App\Models\Comment;
use App\Models\ArticleView;

class Dashboard extends Component
{
    public $stats = [];
    
    public function mount()
    {
        $this->loadStats();
    }
    
    public function loadStats()
    {
        $this->stats = [
            'total_articles' => Article::count(),
            'published_articles' => Article::where('status', 'published')->count(),
            'draft_articles' => Article::where('status', 'draft')->count(),
            'pending_comments' => Comment::where('is_approved', false)->count(),
            'views_today' => ArticleView::whereDate('viewed_at', today())->count(),
            'views_week' => ArticleView::whereBetween('viewed_at', [now()->subWeek(), now()])->count(),
        ];
    }
    
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'trending' => Article::published()->trending()->take(5)->get(),
            'recent_articles' => Article::latest()->take(5)->get(),
            'pending_comments' => Comment::where('is_approved', false)
                ->with('article')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
```

### 4.2 ArticleTable Component

**Create Component:**
```bash
php artisan make:livewire Admin/ArticleTable
```

**app/Livewire/Admin/ArticleTable.php:**
```php
<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Article;

class ArticleTable extends Component
{
    use WithPagination;
    
    public $search = '';
    public $status = '';
    public $categoryId = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    
    public function updatedSearch()
    {
        $this->resetPage();
    }
    
    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
    
    public function deleteArticle($id)
    {
        Article::findOrFail($id)->delete();
        
        session()->flash('message', 'Artikel berhasil dihapus.');
    }
    
    public function render()
    {
        $articles = Article::with(['user', 'category'])
            ->when($this->search, function($query) {
                $query->where('title', 'like', "%{$this->search}%");
            })
            ->when($this->status, function($query) {
                $query->where('status', $this->status);
            })
            ->when($this->categoryId, function($query) {
                $query->where('category_id', $this->categoryId);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(20);
        
        return view('livewire.admin.article-table', [
            'articles' => $articles,
        ]);
    }
}
```

## 5. Livewire Best Practices

### 5.1 Performance Optimization

**Lazy Loading:**
```php
public function loadArticles()
{
    $this->articles = Article::published()->get();
}
```

**Defer Loading:**
```blade
<div wire:init="loadArticles">
    @if($articles)
        <!-- Display articles -->
    @else
        <p>Loading...</p>
    @endif
</div>
```

### 5.2 Real-time Validation

```php
public function updated($propertyName)
{
    $this->validateOnly($propertyName);
}
```

### 5.3 Loading States

```blade
<button wire:click="save" wire:loading.attr="disabled">
    <span wire:loading.remove>Save</span>
    <span wire:loading>Saving...</span>
</button>
```

### 5.4 Polling for Real-time Updates

```blade
<div wire:poll.5s>
    <!-- Content updates every 5 seconds -->
</div>
```

## 6. Integration with Blade

### Using Livewire in Blade Templates

**Homepage (resources/views/home.blade.php):**
```blade
@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Hero Section -->
        <section class="mb-8">
            @if($featured)
                <!-- Featured article -->
            @endif
        </section>
        
        <!-- Article List with Livewire -->
        <section>
            @livewire('article-list')
        </section>
        
        <!-- Sidebar -->
        <aside>
            @livewire('trending-sidebar')
        </aside>
    </div>
@endsection
```

## 7. Testing Livewire Components

```php
<?php

namespace Tests\Feature\Livewire;

use Tests\TestCase;
use Livewire\Livewire;
use App\Livewire\ArticleSearch;
use App\Models\Article;

class ArticleSearchTest extends TestCase
{
    public function test_can_search_articles()
    {
        $article = Article::factory()->create(['title' => 'Laravel Testing']);
        
        Livewire::test(ArticleSearch::class)
            ->set('search', 'Laravel')
            ->assertSee('Laravel Testing');
    }
    
    public function test_search_updates_results()
    {
        Livewire::test(ArticleSearch::class)
            ->set('search', 'test')
            ->assertSet('search', 'test');
    }
}
```

## 8. Deployment Considerations

### Production Optimization

```bash
# Publish Livewire assets
php artisan livewire:publish --assets

# Clear Livewire cache
php artisan livewire:clear
```

### CDN Configuration (Optional)

```php
// config/livewire.php
'asset_url' => env('LIVEWIRE_ASSET_URL', null),
```

## 9. Common Patterns

### Modal Pattern
```php
public $showModal = false;

public function openModal()
{
    $this->showModal = true;
}

public function closeModal()
{
    $this->showModal = false;
    $this->reset();
}
```

### Confirmation Pattern
```blade
<button wire:click="delete" 
        wire:confirm="Are you sure you want to delete this?">
    Delete
</button>
```

### File Upload Pattern
```php
use Livewire\WithFileUploads;

class ArticleForm extends Component
{
    use WithFileUploads;
    
    public $photo;
    
    public function save()
    {
        $this->validate([
            'photo' => 'image|max:2048',
        ]);
        
        $path = $this->photo->store('articles', 'public');
    }
}
```

## 10. Troubleshooting

### Common Issues

1. **Component not updating:**
   - Check wire:model bindings
   - Verify property is public
   - Clear Livewire cache

2. **Performance issues:**
   - Use lazy loading
   - Implement pagination
   - Optimize database queries

3. **JavaScript conflicts:**
   - Ensure Alpine.js is loaded
   - Check for jQuery conflicts
   - Use wire:ignore for third-party libraries

## Resources

- Livewire Documentation: https://livewire.laravel.com/docs
- Livewire Screencasts: https://laracasts.com/series/livewire
- Community Examples: https://github.com/livewire/livewire
