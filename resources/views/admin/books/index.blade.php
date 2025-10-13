@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-800">Manajemen Buku</h1>
            <a href="{{ route('admin.books.create') }}"
                class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                Tambah Buku
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            @if($books->isEmpty())
                <div class="p-8 text-center text-gray-500 italic">
                    Belum ada buku tersedia.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penulis</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tersedia</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($books as $book)
                                <tr class="hover:bg-gray-50">
                                    {{-- Judul - truncate dengan max-w-xs --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 max-w-xs truncate" title="{{ $book->title }}">
                                            {{ $book->title }}
                                        </div>
                                    </td>

                                    {{-- Penulis - truncate dengan max-w-xs --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-700 max-w-xs truncate" title="{{ $book->author }}">
                                            {{ $book->author }}
                                        </div>
                                    </td>

                                    {{-- Kategori - biasanya pendek, tapi bisa juga di-truncate jika perlu --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $book->category }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        <span class="font-medium">{{ $book->available_copies }}</span> / {{ $book->total_copies }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap space-x-2">
                                        <a href="{{ route('admin.books.edit', $book) }}"
                                            class="px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg shadow-sm transition duration-150 ease-in-out"
                                                onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection