<x-app-layout>
    <x-slot name="title">Dashboard Admin - Teropong Gowa</x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold mb-2">Dashboard Admin</h1>
                            <p class="text-gray-600">Selamat datang, {{ auth()->user()->name }}!</p>
                        </div>
                        <div class="flex space-x-4">
                            <a href="{{ route('admin.articles.index') }}"
                               class="bg-tosca-600 text-white px-4 py-2 rounded-md hover:bg-tosca-700">
                                Kelola Artikel
                            </a>
                            <a href="{{ route('admin.articles.create') }}"
                               class="bg-tosca-500 text-white px-4 py-2 rounded-md hover:bg-tosca-600">
                                Buat Artikel
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Articles -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-tosca-500 rounded-md flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Total Artikel</div>
                                <div class="text-2xl font-bold text-gray-900">{{ $stats['total_articles'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Published Articles -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-tosca-400 rounded-md flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Artikel Published</div>
                                <div class="text-2xl font-bold text-gray-900">{{ $stats['published_articles'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Views Today -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-tosca-300 rounded-md flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Views Hari Ini</div>
                                <div class="text-2xl font-bold text-gray-900">{{ $stats['total_views_today'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Comments -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-tosca-700 rounded-md flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Komentar Pending</div>
                                <div class="text-2xl font-bold text-gray-900">{{ $stats['pending_comments'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Articles -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-semibold text-gray-900">Artikel Terbaru</h2>
                            <a href="{{ route('admin.articles.index') }}" class="text-tosca-600 hover:text-tosca-800 text-sm">
                                Lihat Semua
                            </a>
                        </div>
                        <div class="space-y-3">
                            @forelse($recentArticles as $article)
                            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                <div class="flex-1">
                                    <h3 class="text-sm font-medium text-gray-900">
                                        {{ Str::limit($article->title, 50) }}
                                    </h3>
                                    <div class="flex items-center mt-1 text-xs text-gray-500">
                                        <span class="bg-{{ $article->status === 'published' ? 'green' : 'yellow' }}-100 text-{{ $article->status === 'published' ? 'green' : 'yellow' }}-800 px-2 py-1 rounded">
                                            {{ ucfirst($article->status) }}
                                        </span>
                                        <span class="ml-2">{{ $article->category->name }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('admin.articles.edit', $article) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm">
                                    Edit
                                </a>
                            </div>
                            @empty
                            <p class="text-gray-500 text-center py-4">Belum ada artikel.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Trending Articles -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Artikel Trending Minggu Ini</h2>
                        <div class="space-y-3">
                            @forelse($trendingArticles as $index => $article)
                            <div class="flex items-center p-3 border border-gray-200 rounded-lg">
                                <div class="flex-shrink-0 w-8 h-8 bg-tosca-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-3">
                                    {{ $index + 1 }}
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-sm font-medium text-gray-900">
                                        {{ Str::limit($article->title, 40) }}
                                    </h3>
                                    <div class="flex items-center mt-1 text-xs text-gray-500">
                                        <span>{{ $article->views_count }} views</span>
                                        <span class="mx-1">•</span>
                                        <span>{{ $article->category->name }}</span>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <p class="text-gray-500 text-center py-4">Belum ada artikel trending.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Comments -->
            @if($pendingComments->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-900">Komentar Menunggu Persetujuan</h2>
                        <a href="{{ route('admin.comments.index') }}" class="text-tosca-600 hover:text-tosca-800 text-sm">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="space-y-3">
                        @foreach($pendingComments as $comment)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center mb-2">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $comment->author_name }}</h4>
                                        <span class="text-xs text-gray-500 ml-2">
                                            pada <a href="{{ route('articles.show', $comment->article->slug) }}" class="text-blue-600 hover:underline">
                                                {{ Str::limit($comment->article->title, 30) }}
                                            </a>
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-700">{{ Str::limit($comment->content, 100) }}</p>
                                </div>
                                <div class="flex space-x-2 ml-4">
                                    <form action="{{ route('admin.comments.approve', $comment) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-800 text-xs">
                                            Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
