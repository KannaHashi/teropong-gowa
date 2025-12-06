<x-app-layout>
    <x-slot name="title">{{ $article->title }} - Teropong Gowa</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-red-600">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('categories.show', $article->category->slug) }}" class="ml-1 text-gray-700 hover:text-red-600">
                            {{ $article->category->name }}
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-500">{{ Str::limit($article->title, 50) }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Article Content -->
            <div class="lg:col-span-3">
                <article class="bg-white rounded-lg shadow-md overflow-hidden">
                    <!-- Article Header -->
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-center mb-4">
                            <span class="bg-red-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                {{ $article->category->name }}
                            </span>
                            @if($article->is_breaking)
                            <span class="bg-orange-500 text-white px-3 py-1 rounded-full text-sm font-medium ml-2">
                                BREAKING
                            </span>
                            @endif
                        </div>

                        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>

                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <div class="flex items-center">
                                <span>Oleh <strong>{{ $article->user->name }}</strong></span>
                                <span class="mx-2">•</span>
                                <span>{{ $article->formatted_published_date }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $article->reading_time }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                {{ $article->views_count }} views
                            </div>
                        </div>

                        <p class="text-lg text-gray-700 leading-relaxed">{{ $article->excerpt }}</p>
                    </div>

                    <!-- Featured Image -->
                    @if($article->featured_image)
                    <div class="px-6 py-4">
                        <img src="{{ asset('storage/' . $article->featured_image) }}"
                             alt="{{ $article->title }}"
                             class="w-full rounded-lg">
                        @if($article->image_caption)
                        <p class="text-sm text-gray-500 mt-2 italic">{{ $article->image_caption }}</p>
                        @endif
                    </div>
                    @endif

                    <!-- Article Content -->
                    <div class="p-6">
                        <div class="prose prose-lg max-w-none">
                            {!! nl2br(e($article->content)) !!}
                        </div>

                        <!-- Tags -->
                        @if($article->tags->count() > 0)
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">Tags:</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($article->tags as $tag)
                                <a href="{{ route('articles.tag', $tag->slug) }}"
                                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm">
                                    #{{ $tag->name }}
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Share Buttons -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">Bagikan:</h4>
                            <div class="flex space-x-3">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                                   target="_blank"
                                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                    Facebook
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}"
                                   target="_blank"
                                   class="bg-blue-400 text-white px-4 py-2 rounded hover:bg-blue-500">
                                    Twitter
                                </a>
                                <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . request()->url()) }}"
                                   target="_blank"
                                   class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                    WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Comments Section -->
                <div class="bg-white rounded-lg shadow-md mt-8 p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Komentar ({{ $comments->total() }})</h3>

                    <!-- Comment Form -->
                    <form action="{{ route('comments.store', $article) }}" method="POST" class="mb-8">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            @guest
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                                <input type="text" name="name" id="name" required
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-red-500 focus:border-red-500">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="email" id="email" required
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-red-500 focus:border-red-500">
                            </div>
                            @endguest
                        </div>
                        <div class="mb-4">
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Komentar</label>
                            <textarea name="content" id="content" rows="4" required
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-red-500 focus:border-red-500"
                                      placeholder="Tulis komentar Anda..."></textarea>
                        </div>
                        <button type="submit"
                                class="bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700 focus:ring-2 focus:ring-red-500">
                            Kirim Komentar
                        </button>
                    </form>

                    <!-- Comments List -->
                    @forelse($comments as $comment)
                    <div class="border-b border-gray-200 pb-4 mb-4 last:border-b-0">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-medium text-gray-700">
                                        {{ substr($comment->author_name, 0, 1) }}
                                    </span>
                                </div>
                            </div>
                            <div class="ml-3 flex-1">
                                <div class="flex items-center mb-1">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $comment->author_name }}</h4>
                                    <span class="text-xs text-gray-500 ml-2">{{ $comment->formatted_date }}</span>
                                </div>
                                <p class="text-gray-700">{{ $comment->content }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                    @endforelse

                    <!-- Pagination -->
                    @if($comments->hasPages())
                    <div class="mt-6">
                        {{ $comments->links() }}
                    </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Related Articles -->
                @if($related->count() > 0)
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Artikel Terkait</h3>
                    <div class="space-y-4">
                        @foreach($related as $relatedArticle)
                        <div class="border-b border-gray-200 pb-4 last:border-b-0">
                            <h4 class="text-sm font-medium text-gray-900 mb-2">
                                <a href="{{ route('articles.show', $relatedArticle->slug) }}" class="hover:text-red-600">
                                    {{ Str::limit($relatedArticle->title, 80) }}
                                </a>
                            </h4>
                            <div class="flex items-center text-xs text-gray-500">
                                <span>{{ $relatedArticle->category->name }}</span>
                                <span class="mx-1">•</span>
                                <span>{{ $relatedArticle->formatted_published_date }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Share Widget -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Bagikan Artikel</h3>
                    <div class="space-y-3">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                           target="_blank"
                           class="flex items-center w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            <span>Bagikan ke Facebook</span>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}"
                           target="_blank"
                           class="flex items-center w-full bg-blue-400 text-white px-4 py-2 rounded hover:bg-blue-500">
                            <span>Bagikan ke Twitter</span>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . request()->url()) }}"
                           target="_blank"
                           class="flex items-center w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            <span>Bagikan ke WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
