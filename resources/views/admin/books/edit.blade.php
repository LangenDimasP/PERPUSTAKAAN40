@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold mb-4">Edit Buku</h1>
    <div class="bg-white p-6 rounded shadow">
        <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700">Judul</label>
                <input type="text" name="title" id="title" class="mt-1 p-2 border rounded w-full" 
                    value="{{ old('title', $book->title) }}" required>
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="author" class="block text-sm font-medium text-gray-700">Penulis</label>
                <input type="text" name="author" id="author" class="mt-1 p-2 border rounded w-full" 
                    value="{{ old('author', $book->author) }}" required>
                @error('author')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="publisher" class="block text-sm font-medium text-gray-700">Penerbit</label>
                <input type="text" name="publisher" id="publisher" class="mt-1 p-2 border rounded w-full" 
                    value="{{ old('publisher', $book->publisher) }}" required>
                @error('publisher')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="isbn" class="block text-sm font-medium text-gray-700">ISBN</label>
                <input type="text" name="isbn" id="isbn" class="mt-1 p-2 border rounded w-full" 
                    value="{{ old('isbn', $book->isbn) }}" required>
                @error('isbn')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="publication_year" class="block text-sm font-medium text-gray-700">Tahun Terbit</label>
                <input type="number" name="publication_year" id="publication_year" 
                    class="mt-1 p-2 border rounded w-full" 
                    value="{{ old('publication_year', $book->publication_year) }}" required>
                @error('publication_year')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="synopsis" class="block text-sm font-medium text-gray-700">Sinopsis</label>
                <textarea name="synopsis" id="synopsis" rows="4" 
                    class="mt-1 p-2 border rounded w-full">{{ old('synopsis', $book->synopsis) }}</textarea>
                @error('synopsis')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="cover_image" class="block text-sm font-medium text-gray-700">Cover Buku</label>
                @if ($book->cover_image)
                    <div class="mt-2 mb-2">
                        <img src="{{ asset('storage/' . $book->cover_image) }}" 
                            alt="Cover Buku" class="h-40 object-cover rounded">
                    </div>
                @endif
                <input type="file" name="cover_image" id="cover_image" 
                    class="mt-1 p-2 border rounded w-full" accept="image/*">
                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah cover</p>
                @error('cover_image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="total_copies" class="block text-sm font-medium text-gray-700">Total Buku</label>
                <input type="number" name="total_copies" id="total_copies" 
                    class="mt-1 p-2 border rounded w-full" min="1" 
                    value="{{ old('total_copies', $book->total_copies) }}" required>
                @error('total_copies')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="available_copies" class="block text-sm font-medium text-gray-700">Stok Tersedia</label>
                <input type="number" name="available_copies" id="available_copies" 
                    class="mt-1 p-2 border rounded w-full" min="0" 
                    value="{{ old('available_copies', $book->available_copies) }}" required>
                @error('available_copies')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="category" class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="category" id="category" class="mt-1 p-2 border rounded w-full" required>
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

            <div class="flex justify-between">
                <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.books.index') }}" 
                    class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection