@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-extrabold text-gray-800 mb-8">Dashboard Admin</h1>

        <!-- Statistik Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <!-- Total Buku -->
            <div class="bg-white rounded-xl shadow-md border-l-4 border-orange-500 p-6 transition-transform hover:scale-[1.02]">
                <h2 class="text-lg font-semibold text-gray-600">Total Buku</h2>
                <p class="text-3xl font-bold text-orange-600 mt-2">{{ $totalBooks }}</p>
            </div>

            <!-- Peminjaman Aktif -->
            <div class="bg-white rounded-xl shadow-md border-l-4 border-orange-500 p-6 transition-transform hover:scale-[1.02]">
                <h2 class="text-lg font-semibold text-gray-600">Peminjaman Aktif</h2>
                <p class="text-3xl font-bold text-orange-600 mt-2">{{ $activeBorrowings }}</p>
            </div>

            <!-- Buku Telat -->
            <div class="bg-white rounded-xl shadow-md border-l-4 border-orange-500 p-6 transition-transform hover:scale-[1.02]">
                <h2 class="text-lg font-semibold text-gray-600">Buku Telat</h2>
                <p class="text-3xl font-bold text-orange-600 mt-2">{{ $overdueBooks->count() }}</p>
            </div>
        </div>

        <!-- Peminjaman Menunggu Persetujuan -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-10">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">Peminjaman Menunggu Persetujuan</h2>
            </div>

            @if ($pendingBorrowings->isEmpty())
                <p class="text-gray-500 italic">Tidak ada peminjaman menunggu persetujuan.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Buku</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Booking</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($pendingBorrowings as $borrowing)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $borrowing->book->title }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                        {{ $borrowing->user->name }} <span class="text-xs text-gray-500">({{ $borrowing->user->role }})</span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $borrowing->booked_at->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <form action="{{ route('admin.confirmBorrowing', $borrowing) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                                                Konfirmasi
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

        <!-- Buku Telat -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-10">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">Buku Telat</h2>
            </div>

            @if ($overdueBooks->isEmpty())
                <p class="text-gray-500 italic">Tidak ada buku telat.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Buku</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jatuh Tempo</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($overdueBooks as $borrowing)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $borrowing->book->title }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                        {{ $borrowing->user->name }} <span class="text-xs text-gray-500">({{ $borrowing->user->role }})</span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-red-600 font-medium">{{ $borrowing->due_date->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap space-x-2">
                                        <form action="{{ route('admin.returnBook', $borrowing) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white text-sm font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                                                Kembalikan
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.liftSanction', $borrowing->user) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                                                Cabut Sanksi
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

                <!-- Permintaan Perpanjangan -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold text-gray-800">Permintaan Perpanjangan</h2>
                    </div>
        
                    @if ($pendingExtensions->isEmpty())
                        <p class="text-gray-500 italic">Tidak ada permintaan perpanjangan.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Buku</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jatuh Tempo Baru</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($pendingExtensions as $extension)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $extension->borrowing->book->title }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $extension->borrowing->user->name }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-orange-600 font-medium">{{ $extension->new_due_date->format('Y-m-d') }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap space-x-2">
                                                <form action="{{ route('admin.approveExtension', $extension) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white text-sm font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                                                        Setujui
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.rejectExtension', $extension) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                                                        Tolak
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
        
                <!-- Daftar User -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold text-gray-800">Daftar User</h2>
                    </div>
        
                    @if ($users->isEmpty())
                        <p class="text-gray-500 italic">Tidak ada user.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($users as $user)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $user->name }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $user->email }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $user->role }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $user->status ?? 'Active' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if($user->role !== 'admin')
                                            <form action="{{ route('admin.users.delete', $user) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-500">Tidak dapat dihapus</span>
                                        @endif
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