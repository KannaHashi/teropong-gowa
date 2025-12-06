<x-app-layout>
    <x-slot name="title">
        @if($query)
            Hasil Pencarian: "{{ $query }}" - Teropong Gowa
        @else
            Pencarian Artikel - Teropong Gowa
        @endif
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Search Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-4">Pencarian Artikel</h1>

            <!-- Search Form -->
            <form action="{{ route('articles.search') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label for="q" class="block text-sm font-medium text-gray-700 mb-1">Kata Kunci</label>
                        <input type="text" name="q" id="q"
                               value="{{ $query }}"
                               placeholder="Masukkan kata kunci pencarian..."
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="category" id="category"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-red-500 focus:border-red-500">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                            class="bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700 focus:ring-2 focus:ring-red-500">
                        Cari
                    </button>
                </div>
            </form>
        </div>

        <!-- Search Results -->
        @if($query)
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-900">
                Hasil pencarian untuk: "<span class="text-red-600">{{ $query }}</span>"
            </h2>
            <p class="text-gray-600 mt-1">Ditemukan {{ $articles->total() }} artikel</p>
        </div>
        @endif

        <!-- Articles Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($articles as $article)
            <article class="bg-white rounded-lg shadow-md overflow-hidden">
                @if($article->featured_image)
                <img src="{{ asset('storage/' . $article->featured_image) }}"
                     alt="{{ $article->title }}"
                     class="w-full h-48 object-cover">
                @endif
                <div class="p-4">
                    <div class="flex items-center mb-2">
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-medium">
                            {{ $article->category->name }}
                        </span>
                        <span class="text-gray-500 text-xs ml-2">
                            {{ $article->formatted_published_date }}
                        </span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-red-600">
                            @if($query)
                                {!! str_ireplace($query, '<mark class="bg-yellow-200">' . $query . '</mark>', $article->title) !!}
                            @else
                                {{ $article->title }}
                            @endif
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-3">
                        @if($query)
                            {!! str_ireplace($query, '<mark class="bg-yellow-200">' . $query . '</mark>', Str::limit($article->excerpt, 120)) !!}
                        @else
                            {{ Str::limit($article->excerpt, 120) }}
                        @endif
                    </p>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>{{ $article->user->name }}</span>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            {{ $article->views_count }}
                        </div>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full text-center py-12">
                <div class="text-gray-400 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Hasil</h3>
                @if($query)
                <p class="text-gray-500">Tidak ditemukan artikel yang sesuai dengan pencarian "{{ $query }}".</p>
                @else
                <p class="text-gray-500">Masukkan kata kunci untuk mencari artikel.</p>
                @endif
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($articles->hasPages())
        <div class="mt-8">
            {{ $articles->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
