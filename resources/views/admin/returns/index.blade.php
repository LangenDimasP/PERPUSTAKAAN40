@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h1 class="text-2xl font-bold mb-6">Pengembalian Buku</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Judul Buku
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Peminjam
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tanggal Pinjam
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Batas Waktu
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($borrowings as $borrowing)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $borrowing->book->title }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $borrowing->user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $borrowing->borrowed_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $borrowing->due_date->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
        {{ $borrowing->is_overdue ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
        @if($borrowing->status === 'queued')
            Dalam Antrean
        @elseif($borrowing->status === 'borrowed')
            {{ $borrowing->is_overdue ? 'Terlambat' : 'Dipinjam' }}
        @else
            {{ $borrowing->status }}
        @endif
    </span>
</td>
<td class="px-6 py-4 whitespace-nowrap">
    <form action="{{ route('admin.returns.approve', $borrowing) }}" method="POST" class="inline">
        @csrf
        @method('PATCH')
        @if($borrowing->status === 'queued')
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Setujui Peminjaman
            </button>
        @elseif($borrowing->status === 'borrowed')
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                Setujui Pengembalian
            </button>
        @endif
    </form>
</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection