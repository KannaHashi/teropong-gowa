<x-app-layout>
    <x-slot name="title">Buat Artikel Baru - Admin Teropong Gowa</x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Buat Artikel Baru</h1>
                            <p class="text-gray-600 mt-1">Tulis dan publikasikan artikel berita</p>
                        </div>
                        <a href="{{ route('admin.articles.index') }}"
                           class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>

            <!-- Article Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                                Judul Artikel <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" id="title" required
                                   value="{{ old('title') }}"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-tosca-500 focus:border-tosca-500"
                                   placeholder="Masukkan judul artikel...">
                            @error('title')
                                <p class="text-tosca-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category and Status -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Kategori <span class="text-red-500">*</span>
                                </label>
                                <select name="category_id" id="category_id" required
                                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-tosca-500 focus:border-tosca-500">
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="text-tosca-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select name="status" id="status" required
                                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-tosca-500 focus:border-tosca-500">
                                    <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                                </select>
                                @error('status')
                                    <p class="text-tosca-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Excerpt -->
                        <div>
                            <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">
                                Ringkasan <span class="text-red-500">*</span>
                            </label>
                            <textarea name="excerpt" id="excerpt" rows="3" required
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-tosca-500 focus:border-tosca-500"
                                      placeholder="Tulis ringkasan artikel...">{{ old('excerpt') }}</textarea>
                            @error('excerpt')
                                <p class="text-tosca-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Featured Image -->
                        <div>
                            <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-1">
                                Gambar Utama
                            </label>
                            <input type="file" name="featured_image" id="featured_image"
                                   accept="image/*"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-tosca-500 focus:border-tosca-500">
                            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF, WebP. Maksimal 2MB.</p>
                            @error('featured_image')
                                <p class="text-tosca-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Image Caption -->
                        <div>
                            <label for="image_caption" class="block text-sm font-medium text-gray-700 mb-1">
                                Caption Gambar
                            </label>
                            <input type="text" name="image_caption" id="image_caption"
                                   value="{{ old('image_caption') }}"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-tosca-500 focus:border-tosca-500"
                                   placeholder="Caption untuk gambar...">
                            @error('image_caption')
                                <p class="text-tosca-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Content -->
                        <div>
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-1">
                                Konten Artikel <span class="text-red-500">*</span>
                            </label>
                            <textarea name="content" id="content" rows="15" required
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-tosca-500 focus:border-tosca-500"
                                      placeholder="Tulis konten artikel...">{{ old('content') }}</textarea>
                            @error('content')
                                <p class="text-tosca-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tags -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tags</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                                @foreach($tags as $tag)
                                <label class="flex items-center">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                           {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-tosca-600 focus:ring-tosca-500">
                                    <span class="ml-2 text-sm text-gray-700">{{ $tag->name }}</span>
                                </label>
                                @endforeach
                            </div>
                            @error('tags')
                                <p class="text-tosca-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Options -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_featured" value="1"
                                           {{ old('is_featured') ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-tosca-600 focus:ring-tosca-500">
                                    <span class="ml-2 text-sm text-gray-700">Artikel Unggulan</span>
                                </label>
                            </div>

                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_breaking" value="1"
                                           {{ old('is_breaking') ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-tosca-600 focus:ring-tosca-500">
                                    <span class="ml-2 text-sm text-gray-700">Breaking News</span>
                                </label>
                            </div>

                            <div>
                                <label for="published_at" class="block text-sm font-medium text-gray-700 mb-1">
                                    Jadwal Publikasi
                                </label>
                                <input type="datetime-local" name="published_at" id="published_at"
                                       value="{{ old('published_at') }}"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-tosca-500 focus:border-tosca-500">
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                            <a href="{{ route('admin.articles.index') }}"
                               class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
                                Batal
                            </a>
                            <button type="submit"
                                    class="bg-tosca-600 text-white px-6 py-2 rounded-md hover:bg-tosca-700 focus:ring-2 focus:ring-tosca-500">
                                Simpan Artikel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
