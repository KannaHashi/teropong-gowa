<x-app-layout>
    <x-slot name="title">Tag: {{ $tag->name }} - Teropong Gowa</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Tag Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Tag: {{ $tag->name }}</h1>
                    <p class="text-gray-600 mt-2">Artikel dengan tag "{{ $tag->name }}"</p>
                </div>
            </div>
            <div class="flex items-center text-sm text-gray-500">
                <span>{{ $articles->total() }} artikel dengan tag ini</span>
            </div>
        </div>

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
                            {{ $article->title }}
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-3">{{ Str::limit($article->excerpt, 120) }}</p>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Artikel</h3>
                <p class="text-gray-500">Belum ada artikel dengan tag "{{ $tag->name }}".</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700">
                    Kembali ke Beranda
                </a>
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
