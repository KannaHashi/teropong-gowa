<x-app-layout>
    <x-slot name="title">Teropong Gowa - Portal Berita Kabupaten Gowa</x-slot>

    <!-- Breaking News Ticker -->
    @if($breakingNews)
    <div class="bg-tosca-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center py-2">
                <div class="bg-white text-tosca-600 px-3 py-1 rounded text-sm font-bold mr-4">
                    BREAKING NEWS
                </div>
                <div class="flex-1 overflow-hidden">
                    <div class="animate-marquee whitespace-nowrap">
                        <a href="{{ route('articles.show', $breakingNews->slug) }}" class="hover:underline">
                            {{ $breakingNews->title }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Popular Tags -->
    <div class="bg-gray-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center py-3">
                <span class="text-sm font-medium text-gray-600 mr-4">Popular Tags:</span>
                <div class="flex flex-wrap gap-2">
                    @php
                        $popularTags = \App\Models\Tag::take(8)->get();
                    @endphp
                    @foreach($popularTags as $tag)
                    <a href="{{ route('articles.tag', $tag->slug) }}"
                       class="text-xs bg-white text-gray-600 hover:text-tosca-600 px-2 py-1 rounded border hover:border-tosca-300 transition duration-150 ease-in-out">
                        # {{ $tag->name }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Left Sidebar - Editor's Picks -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-tosca-200">
                        <span class="text-tosca-600">—</span> Editor's Picks
                    </h2>
                    <div class="space-y-4">
                        @foreach($articles->take(3) as $article)
                        <article class="group">
                            @if($article->featured_image)
                            <div class="relative mb-3">
                                <img src="{{ asset('storage/' . $article->featured_image) }}"
                                     alt="{{ $article->title }}"
                                     class="w-full h-32 object-cover rounded">
                                <div class="absolute bottom-2 left-2">
                                    <span class="bg-tosca-600 text-white px-2 py-1 rounded text-xs font-medium">
                                        {{ $article->category->name }}
                                    </span>
                                </div>
                            </div>
                            @endif
                            <h3 class="text-sm font-semibold text-gray-900 group-hover:text-tosca-600 mb-2">
                                <a href="{{ route('articles.show', $article->slug) }}">
                                    {{ Str::limit($article->title, 80) }}
                                </a>
                            </h3>
                            <div class="flex items-center text-xs text-gray-500">
                                <span class="text-tosca-600 font-medium">{{ $article->user->name }}</span>
                                <span class="mx-1">•</span>
                                <span>{{ $article->formatted_published_date }}</span>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Main News Section -->
                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-tosca-200">
                        <span class="text-tosca-600">—</span> Main News
                    </h2>

                    @if($featured)
                    <!-- Featured Article -->
                    <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
                        @if($featured->featured_image)
                        <div class="relative">
                            <img src="{{ asset('storage/' . $featured->featured_image) }}"
                                 alt="{{ $featured->title }}"
                                 class="w-full h-64 object-cover">
                            <div class="absolute bottom-4 left-4">
                                <span class="bg-tosca-600 text-white px-3 py-1 rounded text-sm font-medium">
                                    {{ $featured->category->name }}
                                </span>
                                @if($featured->is_breaking)
                                <span class="bg-red-500 text-white px-3 py-1 rounded text-sm font-medium ml-2">
                                    BREAKING
                                </span>
                                @endif
                            </div>
                            <div class="absolute bottom-4 right-4 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">
                                {{ $featured->reading_time }}
                            </div>
                        </div>
                        @endif
                        <div class="p-6">
                            <h1 class="text-2xl font-bold text-gray-900 mb-3 hover:text-tosca-600">
                                <a href="{{ route('articles.show', $featured->slug) }}">
                                    {{ $featured->title }}
                                </a>
                            </h1>
                            <p class="text-gray-600 mb-4">{{ $featured->excerpt }}</p>
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center text-gray-500">
                                    <span class="text-tosca-600 font-medium">{{ $featured->user->name }}</span>
                                    <span class="mx-2">•</span>
                                    <span>{{ $featured->formatted_published_date }}</span>
                                </div>
                                <div class="flex items-center text-gray-500">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    {{ number_format($featured->views_count) }}
                                </div>
                            </div>
                        </div>
                    </article>
                    @endif

                    <!-- Other Main News -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($articles->skip(1)->take(4) as $article)
                        <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden group">
                            @if($article->featured_image)
                            <div class="relative">
                                <img src="{{ asset('storage/' . $article->featured_image) }}"
                                     alt="{{ $article->title }}"
                                     class="w-full h-40 object-cover group-hover:scale-105 transition duration-300">
                                <div class="absolute bottom-2 left-2">
                                    <span class="bg-tosca-600 text-white px-2 py-1 rounded text-xs font-medium">
                                        {{ $article->category->name }}
                                    </span>
                                </div>
                                <div class="absolute bottom-2 right-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">
                                    {{ $article->reading_time }}
                                </div>
                            </div>
                            @endif
                            <div class="p-4">
                                <h3 class="text-sm font-semibold text-gray-900 group-hover:text-tosca-600 mb-2">
                                    <a href="{{ route('articles.show', $article->slug) }}">
                                        {{ Str::limit($article->title, 60) }}
                                    </a>
                                </h3>
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span class="text-tosca-600 font-medium">{{ $article->user->name }}</span>
                                    <span>{{ $article->formatted_published_date }}</span>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Sidebar - Trending Now -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-tosca-200">
                        <span class="text-tosca-600">—</span> Trending Now
                    </h2>
                    <div class="space-y-4">
                        @foreach($trending as $index => $article)
                        <article class="flex items-start group">
                            <div class="flex-shrink-0 w-8 h-8 bg-tosca-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-3">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-1">
                                @if($article->featured_image)
                                <img src="{{ asset('storage/' . $article->featured_image) }}"
                                     alt="{{ $article->title }}"
                                     class="w-full h-20 object-cover rounded mb-2">
                                @endif
                                <h4 class="text-sm font-medium text-gray-900 group-hover:text-tosca-600 mb-1">
                                    <a href="{{ route('articles.show', $article->slug) }}">
                                        {{ Str::limit($article->title, 60) }}
                                    </a>
                                </h4>
                                <div class="flex items-center text-xs text-gray-500">
                                    <span class="bg-tosca-100 text-tosca-800 px-2 py-1 rounded">{{ $article->category->name }}</span>
                                    <span class="mx-2">•</span>
                                    <span>{{ number_format($article->views_count) }} views</span>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Posts Section -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b border-tosca-200">
                <span class="text-tosca-600">—</span> Featured Posts
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($articles->skip(5)->take(4) as $article)
                <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden group">
                    @if($article->featured_image)
                    <div class="relative">
                        <img src="{{ asset('storage/' . $article->featured_image) }}"
                             alt="{{ $article->title }}"
                             class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute bottom-2 left-2">
                            <span class="bg-tosca-600 text-white px-2 py-1 rounded text-xs font-medium">
                                {{ $article->category->name }}
                            </span>
                        </div>
                        <div class="absolute bottom-2 right-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">
                            {{ $article->reading_time }}
                        </div>
                    </div>
                    @endif
                    <div class="p-4">
                        <div class="flex items-center mb-2">
                            <span class="bg-tosca-100 text-tosca-800 px-2 py-1 rounded text-xs font-medium">
                                {{ $article->category->name }}
                            </span>
                            <span class="text-gray-400 text-xs ml-2">{{ $article->formatted_published_date }}</span>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900 group-hover:text-tosca-600 mb-2">
                            <a href="{{ route('articles.show', $article->slug) }}">
                                {{ Str::limit($article->title, 60) }}
                            </a>
                        </h3>
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span class="text-tosca-600 font-medium">{{ $article->user->name }}</span>
                            <div class="flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                {{ number_format($article->views_count) }}
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>

        <!-- Express Posts Sections -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-12">
            <!-- Express Posts 1 -->
            <div>
                <h2 class="text-xl font-bold text-gray-900 mb-6 pb-2 border-b border-tosca-200">
                    <span class="text-tosca-600">—</span> Express Posts 1
                </h2>
                <div class="space-y-6">
                    @foreach($articles->skip(9)->take(3) as $article)
                    <article class="flex items-start bg-white rounded-lg shadow-sm border border-gray-200 p-4 group">
                        @if($article->featured_image)
                        <img src="{{ asset('storage/' . $article->featured_image) }}"
                             alt="{{ $article->title }}"
                             class="w-24 h-16 object-cover rounded mr-4 group-hover:scale-105 transition duration-300">
                        @endif
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <span class="bg-tosca-100 text-tosca-800 px-2 py-1 rounded text-xs font-medium">
                                    {{ $article->category->name }}
                                </span>
                                <span class="text-gray-400 text-xs ml-2">{{ $article->formatted_published_date }}</span>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900 group-hover:text-tosca-600 mb-2">
                                <a href="{{ route('articles.show', $article->slug) }}">
                                    {{ Str::limit($article->title, 80) }}
                                </a>
                            </h3>
                            <div class="flex items-center justify-between text-xs text-gray-500">
                                <span class="text-tosca-600 font-medium">{{ $article->user->name }}</span>
                                <div class="flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    {{ number_format($article->views_count) }}
                                </div>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>

            <!-- Express Posts 2 -->
            <div>
                <h2 class="text-xl font-bold text-gray-900 mb-6 pb-2 border-b border-tosca-200">
                    <span class="text-tosca-600">—</span> Express Posts 2
                </h2>
                <div class="space-y-6">
                    @foreach($articles->skip(12)->take(3) as $article)
                    <article class="flex items-start bg-white rounded-lg shadow-sm border border-gray-200 p-4 group">
                        @if($article->featured_image)
                        <img src="{{ asset('storage/' . $article->featured_image) }}"
                             alt="{{ $article->title }}"
                             class="w-24 h-16 object-cover rounded mr-4 group-hover:scale-105 transition duration-300">
                        @endif
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <span class="bg-tosca-100 text-tosca-800 px-2 py-1 rounded text-xs font-medium">
                                    {{ $article->category->name }}
                                </span>
                                <span class="text-gray-400 text-xs ml-2">{{ $article->formatted_published_date }}</span>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900 group-hover:text-tosca-600 mb-2">
                                <a href="{{ route('articles.show', $article->slug) }}">
                                    {{ Str::limit($article->title, 80) }}
                                </a>
                            </h3>
                            <div class="flex items-center justify-between text-xs text-gray-500">
                                <span class="text-tosca-600 font-medium">{{ $article->user->name }}</span>
                                <div class="flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    {{ number_format($article->views_count) }}
                                </div>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Load More -->
        @if($articles->hasPages())
        <div class="text-center mt-12">
            <a href="{{ $articles->nextPageUrl() }}"
               class="bg-tosca-600 text-white px-8 py-3 rounded-lg hover:bg-tosca-700 transition duration-150 ease-in-out">
                Load More Articles
            </a>
        </div>
        @endif
    </div>

    <!-- Custom CSS for animations -->
    <style>
        @keyframes marquee {
            0% { transform: translate3d(100%, 0, 0); }
            100% { transform: translate3d(-100%, 0, 0); }
        }
        .animate-marquee {
            animation: marquee 30s linear infinite;
        }
    </style>
</x-app-layout>
