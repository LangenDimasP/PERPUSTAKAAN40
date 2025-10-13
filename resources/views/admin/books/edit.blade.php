@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-extrabold text-gray-800 mb-8">Edit Buku</h1>

        <div class="bg-white rounded-xl shadow-md p-6">
            <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <!-- Judul -->
                <div class="mb-5">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                    <input type="text" name="title" id="title"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                        value="{{ old('title', $book->title) }}" required>
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Penulis -->
                <div class="mb-5">
                    <label for="author" class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                    <input type="text" name="author" id="author"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                        value="{{ old('author', $book->author) }}" required>
                    @error('author')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Penerbit -->
                <div class="mb-5">
                    <label for="publisher" class="block text-sm font-medium text-gray-700 mb-1">Penerbit</label>
                    <input type="text" name="publisher" id="publisher"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                        value="{{ old('publisher', $book->publisher) }}" required>
                    @error('publisher')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ISBN -->
                <div class="mb-5">
                    <label for="isbn" class="block text-sm font-medium text-gray-700 mb-1">ISBN</label>
                    <input type="text" name="isbn" id="isbn"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                        value="{{ old('isbn', $book->isbn) }}" required>
                    @error('isbn')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tahun Terbit -->
                <div class="mb-5">
                    <label for="publication_year" class="block text-sm font-medium text-gray-700 mb-1">Tahun Terbit</label>
                    <input type="number" name="publication_year" id="publication_year"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                        value="{{ old('publication_year', $book->publication_year) }}" min="1000" max="{{ date('Y') }}" required>
                    @error('publication_year')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sinopsis -->
                <div class="mb-5">
                    <label for="synopsis" class="block text-sm font-medium text-gray-700 mb-1">Sinopsis</label>
                    <textarea name="synopsis" id="synopsis" rows="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">{{ old('synopsis', $book->synopsis) }}</textarea>
                    @error('synopsis')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cover Buku -->
                <div class="mb-5">
                    <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-1">Cover Buku</label>
                    @if ($book->cover_image)
                        <div class="mt-2 mb-3">
                            <img src="{{ asset('storage/' . $book->cover_image) }}"
                                alt="Cover Buku"
                                class="h-40 w-auto object-cover rounded-lg border">
                        </div>
                    @endif
                    <input type="file" name="cover_image" id="cover_image"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                        accept="image/*">
                    <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah cover</p>
                    @error('cover_image')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Total & Tersedia -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label for="total_copies" class="block text-sm font-medium text-gray-700 mb-1">Total Buku</label>
                        <input type="number" name="total_copies" id="total_copies"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                            min="1" value="{{ old('total_copies', $book->total_copies) }}" required>
                        @error('total_copies')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="available_copies" class="block text-sm font-medium text-gray-700 mb-1">Stok Tersedia</label>
                        <input type="number" name="available_copies" id="available_copies"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                            min="0" value="{{ old('available_copies', $book->available_copies) }}" required>
                        @error('available_copies')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Kategori -->
                <div class="mb-6">
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category" id="category"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                        required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->name }}"
                                {{ old('category', $book->category) == $category->name ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Aksi -->
                <div class="flex flex-col sm:flex-row justify-between gap-3">
                    <button type="submit"
                        class="px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-lg shadow-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.books.index') }}"
                        class="px-6 py-2.5 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg shadow-sm transition duration-150 ease-in-out text-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection