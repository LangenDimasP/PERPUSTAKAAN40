@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-orange-500 p-6">
            <h1 class="text-2xl font-bold text-white flex items-center">
                <i class="fas fa-user-friends mr-3"></i>
                Riwayat Peminjaman Tamu
            </h1>
            <p class="text-orange-100 mt-2">Daftar semua peminjaman buku untuk tamu</p>
        </div>

        <div class="p-6">
            <!-- Search Form -->
            <form method="GET" action="{{ route('librarian.guest-borrowings.index') }}" class="mb-6 flex items-center space-x-4">
                <div class="flex-1">
                    <input type="text" name="search" placeholder="Cari berdasarkan nomor telepon (barcode)" 
                           value="{{ request('search') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <button type="submit" class="px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('librarian.guest-borrowings.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                        Reset
                    </a>
                @endif
            </form>

            @if($guestBorrowings->isEmpty())
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-friends text-orange-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Peminjaman Tamu</h3>
                    <p class="text-gray-500">Peminjaman tamu akan muncul di sini</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tamu</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buku</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jatuh Tempo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($guestBorrowings as $borrowing)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $borrowing->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $borrowing->phone }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                        @foreach($borrowing->books as $book)
                                            <div class="mb-1">{{ $book->title }}</div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $borrowing->borrowed_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $borrowing->due_date->format('d/m/Y') }}
                                    @if($borrowing->status === 'borrowed')
                                        <br>
                                        <span class="text-xs {{ $borrowing->remaining_days < 0 ? 'text-red-500' : 'text-green-500' }}">
                                            {{ $borrowing->remaining_days < 0 
                                                ? 'Terlambat ' . abs(floor($borrowing->remaining_days)) . ' hari' 
                                                : 'Sisa ' . floor($borrowing->remaining_days) . ' hari' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $borrowing->status === 'borrowed' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $borrowing->status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if($borrowing->status === 'borrowed')
                                        <form method="POST" action="{{ route('librarian.guest-borrowings.return', $borrowing->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-900">Kembalikan</button>
                                        </form>
                                    @else
                                        <span class="text-gray-500">Dikembalikan {{ $borrowing->returned_at->format('d/m/Y') }}</span>
                                    @endif
                                    <a href="{{ route('librarian.guest-borrowings.print', $borrowing->id) }}" target="_blank"
                                       class="ml-2 text-blue-600 hover:text-blue-900">Cetak Bukti</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $guestBorrowings->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection