<x-app-layout>
    <x-slot name="title">Kelola Artikel - Admin Teropong Gowa</x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Kelola Artikel</h1>
                            <p class="text-gray-600 mt-1">Buat, edit, dan kelola artikel berita</p>
                        </div>
                        <a href="{{ route('admin.articles.create') }}"
                           class="bg-tosca-600 text-white px-4 py-2 rounded-md hover:bg-tosca-700 focus:ring-2 focus:ring-tosca-500">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Buat Artikel Baru
                        </a>
                    </div>
                </div>
            </div>

            <!-- Articles Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($articles->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Artikel
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Kategori
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Views
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tanggal
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($articles as $article)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            @if($article->featured_image)
                                            <img src="{{ asset('storage/' . $article->featured_image) }}"
                                                 alt="{{ $article->title }}"
                                                 class="w-12 h-12 object-cover rounded mr-4">
                                            @else
                                            <div class="w-12 h-12 bg-gray-200 rounded mr-4 flex items-center justify-center">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            @endif
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ Str::limit($article->title, 50) }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    Oleh {{ $article->user->name }}
                                                </div>
                                                <div class="flex items-center mt-1">
                                                    @if($article->is_featured)
                                                    <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded mr-1">
                                                        Featured
                                                    </span>
                                                    @endif
                                                    @if($article->is_breaking)
                                                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded">
                                                        Breaking
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                              style="background-color: {{ $article->category->badge_color }}20; color: {{ $article->category->badge_color }};">
                                            {{ $article->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                     @if($article->status === 'published') bg-green-100 text-green-800
                                                     @elseif($article->status === 'draft') bg-yellow-100 text-yellow-800
                                                     @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($article->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($article->views_count) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $article->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end space-x-2">
                                            <a href="{{ route('articles.show', $article->slug) }}"
                                               target="_blank"
                                               class="text-blue-600 hover:text-blue-900">
                                                Lihat
                                            </a>
                                            <a href="{{ route('admin.articles.edit', $article) }}"
                                               class="text-indigo-600 hover:text-indigo-900">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.articles.destroy', $article) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-tosca-600 hover:text-tosca-900">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $articles->links() }}
                    </div>
                    @else
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Artikel</h3>
                        <p class="text-gray-500 mb-4">Mulai dengan membuat artikel pertama Anda.</p>
                        <a href="{{ route('admin.articles.create') }}"
                           class="bg-tosca-600 text-white px-6 py-2 rounded-md hover:bg-tosca-700">
                            Buat Artikel Baru
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
