@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Manajemen Buku</h1>
    <a href="{{ route('admin.books.create') }}" class="bg-blue-600 text-white p-2 rounded mb-4 inline-block">Tambah Buku</a>
    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2">Judul</th>
                <th class="p-2">Penulis</th>
                <th class="p-2">Kategori</th>
                <th class="p-2">Tersedia</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <td class="p-2">{{ $book->title }}</td>
                    <td class="p-2">{{ $book->author }}</td>
                    <td class="p-2">{{ $book->category }}</td>
                    <td class="p-2">{{ $book->available_copies }} / {{ $book->total_copies }}</td>
                    <td class="p-2">
                        <a href="{{ route('admin.books.edit', $book) }}" class="bg-yellow-600 text-white p-1 rounded">Edit</a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white p-1 rounded" onclick="return confirm('Yakin hapus buku ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection