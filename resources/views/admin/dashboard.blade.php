@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-lg font-bold">Total Buku</h2>
            <p>{{ $totalBooks }}</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-lg font-bold">Peminjaman Aktif</h2>
            <p>{{ $activeBorrowings }}</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-lg font-bold">Buku Telat</h2>
            <p>{{ $overdueBooks->count() }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow mb-6">
        <h2 class="text-lg font-bold mb-2">Peminjaman Menunggu Persetujuan</h2>
        @if ($pendingBorrowings->isEmpty())
            <p>Tidak ada peminjaman menunggu persetujuan.</p>
        @else
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="p-2">Judul Buku</th>
                        <th class="p-2">Peminjam</th>
                        <th class="p-2">Tanggal Booking</th>
                        <th class="p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendingBorrowings as $borrowing)
                        <tr>
                            <td class="p-2">{{ $borrowing->book->title }}</td>
                            <td class="p-2">{{ $borrowing->user->name }} ({{ $borrowing->user->role }})</td>
                            <td class="p-2">{{ $borrowing->booked_at->format('Y-m-d') }}</td>
                            <td class="p-2">
                                <form action="{{ route('admin.confirmBorrowing', $borrowing) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-green-600 text-white p-1 rounded">Konfirmasi</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="bg-white p-6 rounded shadow mb-6">
        <h2 class="text-lg font-bold mb-2">Buku Telat</h2>
        @if ($overdueBooks->isEmpty())
            <p>Tidak ada buku telat.</p>
        @else
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="p-2">Judul Buku</th>
                        <th class="p-2">Peminjam</th>
                        <th class="p-2">Jatuh Tempo</th>
                        <th class="p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($overdueBooks as $borrowing)
                        <tr>
                            <td class="p-2">{{ $borrowing->book->title }}</td>
                            <td class="p-2">{{ $borrowing->user->name }} ({{ $borrowing->user->role }})</td>
                            <td class="p-2">{{ $borrowing->due_date->format('Y-m-d') }}</td>
                            <td class="p-2">
                                <form action="{{ route('admin.returnBook', $borrowing) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-green-600 text-white p-1 rounded">Kembalikan</button>
                                </form>
                                <form action="{{ route('admin.liftSanction', $borrowing->user) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-blue-600 text-white p-1 rounded">Cabut Sanksi</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-bold mb-2">Permintaan Perpanjangan</h2>
        @if ($pendingExtensions->isEmpty())
            <p>Tidak ada permintaan perpanjangan.</p>
        @else
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="p-2">Judul Buku</th>
                        <th class="p-2">Peminjam</th>
                        <th class="p-2">Jatuh Tempo Baru</th>
                        <th class="p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendingExtensions as $extension)
                        <tr>
                            <td class="p-2">{{ $extension->borrowing->book->title }}</td>
                            <td class="p-2">{{ $extension->borrowing->user->name }}</td>
                            <td class="p-2">{{ $extension->new_due_date->format('Y-m-d') }}</td>
                            <td class="p-2">
                                <form action="{{ route('admin.approveExtension', $extension) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-green-600 text-white p-1 rounded">Setujui</button>
                                </form>
                                <form action="{{ route('admin.rejectExtension', $extension) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-red-600 text-white p-1 rounded">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection