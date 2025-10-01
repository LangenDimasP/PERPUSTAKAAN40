@extends('layouts.app')

@section('content')
    <div class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">Riwayat Saya</h1>
                <p class="text-gray-600 mt-3">Kelola riwayat peminjaman dan antrean buku Anda</p>
            </div>

            <!-- Tab Navigation -->
            <div class="flex justify-center mb-8">
                <div class="bg-white rounded-xl shadow-lg p-2 inline-flex space-x-2">
                    <a href="{{ route('user.history', ['tab' => 'borrow']) }}"
                        class="px-6 py-3 rounded-lg font-medium transition-all duration-300 {{ $tab === 'borrow' ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-lg transform scale-105' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50' }}">
                        <i class="fas fa-book mr-2"></i>
                        Riwayat Peminjaman
                    </a>
                    <a href="{{ route('user.history', ['tab' => 'queue']) }}"
                        class="px-6 py-3 rounded-lg font-medium transition-all duration-300 {{ $tab === 'queue' ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-lg transform scale-105' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50' }}">
                        <i class="fas fa-clock mr-2"></i>
                        Riwayat Antrean
                    </a>
                </div>
            </div>

            @if($tab === 'borrow')
                <!-- Borrow History Section -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6">
                        <h2 class="text-2xl font-bold text-white flex items-center">
                            <i class="fas fa-history mr-3"></i>
                            Riwayat Peminjaman
                        </h2>
                        <p class="text-orange-100 mt-2">Lihat semua buku yang pernah Anda pinjam</p>
                    </div>

                    <div class="p-6">
                        @if($borrowHistory->isEmpty())
                            <div class="text-center py-12">
                                <div class="w-24 h-24 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-book-open text-orange-400 text-3xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Riwayat Peminjaman</h3>
                                <p class="text-gray-500">Mulai pinjam buku untuk melihat riwayat di sini</p>
                                <a href="{{ route('user.dashboard') }}"
                                    class="inline-block mt-4 px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:from-orange-600 hover:to-orange-700 transition-all duration-300 transform hover:scale-105">
                                    Jelajahi Buku
                                </a>
                            </div>
                        @else
                            <div class="mb-6 flex flex-wrap gap-2 justify-center">
                                @php
                                    $statuses = [
                                        'all' => 'Semua',
                                        'booked' => 'Booked',
                                        'borrowed' => 'Dipinjam',
                                        'returned' => 'Dikembalikan',
                                        'overdue' => 'Terlambat',
                                    ];
                                @endphp
                                @foreach($statuses as $key => $label)
    <button type="button"
        class="filter-btn px-4 py-2 rounded-lg font-medium border transition
        bg-white text-gray-700 border-gray-300 hover:bg-orange-50 {{ ($status ?? 'all') == $key ? 'active' : '' }}"
        data-status="{{ $key }}">
        {{ $label }}
    </button>
@endforeach
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($borrowHistory as $borrow)
                                    <div class="history-card bg-white border border-orange-100 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden group hover:border-orange-200"
                                        data-status="{{ $borrow->status }}">
                                        <div class="p-6">
                                            <div class="flex items-start mb-4">
                                                <div
                                                    class="flex-shrink-0 w-16 h-20 bg-gradient-to-br from-orange-100 to-orange-200 rounded-lg overflow-hidden shadow-md">
                                                    @if($borrow->book && $borrow->book->cover_image)
                                                        <img src="{{ asset('storage/' . $borrow->book->cover_image) }}"
                                                            alt="{{ $borrow->book->title }}"
                                                            class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center">
                                                            <i class="fas fa-book text-orange-400 text-lg"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ml-4 flex-1">
                                                    <h3 class="font-bold text-gray-800 mb-1 truncate w-[200px]">
                                                        {{ $borrow->book->title ?? '-' }}
                                                    </h3>
                                                    <p class="text-sm text-gray-600 truncate w-[180px]">
                                                        {{ $borrow->book->author ?? '-' }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="space-y-3">
                                                <div class="flex items-center text-xs mb-1">
                                                    <i class="fas fa-hashtag text-gray-400 mr-2"></i>
                                                    <span class="text-gray-500">ID Transaksi:</span>
                                                    <span class="ml-auto font-semibold text-gray-700">{{ $borrow->id }}</span>
                                                </div>
                                                <div class="flex items-center text-sm">
                                                    <i class="fas fa-calendar-plus text-orange-500 mr-2"></i>
                                                    <span class="text-gray-600">Tanggal Pinjam:</span>
                                                    <span class="ml-auto font-medium text-gray-800">
                                                        {{ $borrow->borrowed_at ? \Carbon\Carbon::parse($borrow->borrowed_at)->format('d-m-Y') : '-' }}
                                                    </span>
                                                </div>

                                                <div class="flex items-center text-sm">
                                                    <i class="fas fa-calendar-check text-green-500 mr-2"></i>
                                                    <span class="text-gray-600">Tanggal Kembali:</span>
                                                    <span class="ml-auto font-medium text-gray-800">
                                                        {{ $borrow->returned_at ? \Carbon\Carbon::parse($borrow->returned_at)->format('d-m-Y') : '-' }}
                                                    </span>
                                                </div>
                                                @if($borrow->status === 'borrowed' && $borrow->due_date)
                                                    @php
                                                        $daysLeft = floor(\Carbon\Carbon::now()->floatDiffInDays(\Carbon\Carbon::parse($borrow->due_date), false));
                                                    @endphp
                                                    <div class="flex items-center text-xs mt-1 text-orange-600">
                                                        <i class="fas fa-hourglass-half mr-1"></i>
                                                        @if($daysLeft > 0)
                                                            Jatuh tempo dalam {{ $daysLeft }} hari
                                                        @elseif($daysLeft === 0)
                                                            Jatuh tempo hari ini
                                                        @else
                                                            Telat {{ abs($daysLeft) }} hari
                                                        @endif
                                                    </div>
                                                @endif

                                            </div>

                                            <div class="mt-4 pt-4 border-t border-orange-100">
    @php
        $statusColors = [
            'booked' => 'bg-blue-100 text-blue-800 border-blue-200',
            'borrowed' => 'bg-orange-100 text-orange-800 border-orange-200',
            'returned' => 'bg-green-100 text-green-800 border-green-200',
            'overdue' => 'bg-red-100 text-red-800 border-red-200',
        ];
        $statusIcons = [
            'booked' => 'fas fa-bookmark',
            'borrowed' => 'fas fa-book-reader',
            'returned' => 'fas fa-check-circle',
            'overdue' => 'fas fa-exclamation-triangle',
        ];
    @endphp
    <div class="flex justify-between items-center">
        <span
            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border {{ $statusColors[$borrow->status] ?? 'bg-gray-100 text-gray-800 border-gray-200' }}">
            <i class="{{ $statusIcons[$borrow->status] ?? 'fas fa-info-circle' }} mr-1.5"></i>
            {{ ucfirst($borrow->status) }}
        </span>
        
        {{-- Tombol Perpanjang --}}
        @if($borrow->status === 'borrowed')
            @if($borrow->canExtend() && !$borrow->hasExtensionRequest())
                <button type="button" 
                        onclick="openExtensionModal({{ $borrow->id }}, '{{ $borrow->book->title }}')"
                        class="inline-flex items-center px-3 py-1 text-xs font-medium text-orange-700 bg-orange-100 border border-orange-300 rounded-lg hover:bg-orange-200 hover:border-orange-400 transition-all duration-200">
                    <i class="fas fa-clock mr-1"></i>
                    Perpanjang
                </button>
            @elseif($borrow->hasExtensionRequest())
                <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-yellow-700 bg-yellow-100 border border-yellow-300 rounded-lg">
                    <i class="fas fa-hourglass-half mr-1"></i>
                    Menunggu Persetujuan
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-gray-500 bg-gray-100 border border-gray-300 rounded-lg">
                    <i class="fas fa-times mr-1"></i>
                    Sudah Diperpanjang
                </span>
            @endif
        @endif
    </div>
</div>
                                </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="mt-8 flex justify-center">
                                {{ $borrowHistory->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @if($tab === 'queue')
                <!-- Queue History Section -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6">
                        <h2 class="text-2xl font-bold text-white flex items-center">
                            <i class="fas fa-list-ol mr-3"></i>
                            Riwayat Antrean
                        </h2>
                        <p class="text-orange-100 mt-2">Lihat semua antrean buku yang pernah Anda daftar</p>
                    </div>

                    <div class="p-6">
                        @if($queueHistory->isEmpty())
                            <div class="text-center py-12">
                                <div class="w-24 h-24 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-clock text-orange-400 text-3xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Riwayat Antrean</h3>
                                <p class="text-gray-500">Daftar antrean buku untuk melihat riwayat di sini</p>
                                <a href="{{ route('user.dashboard') }}"
                                    class="inline-block mt-4 px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:from-orange-600 hover:to-orange-700 transition-all duration-300 transform hover:scale-105">
                                    Jelajahi Buku
                                </a>
                            </div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($queueHistory as $queue)
                                    <div
                                        class="bg-white border border-orange-100 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden group hover:border-orange-200">
                                        <div class="p-6">
                                            <div class="flex items-start mb-4">
                                                <div
                                                    class="flex-shrink-0 w-16 h-20 bg-gradient-to-br from-orange-100 to-orange-200 rounded-lg overflow-hidden shadow-md">
                                                    @if($queue->book && $queue->book->cover_image)
                                                        <img src="{{ asset('storage/' . $queue->book->cover_image) }}"
                                                            alt="{{ $queue->book->title }}"
                                                            class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center">
                                                            <i class="fas fa-book text-orange-400 text-lg"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ml-4 flex-1">
                                                    <h3 class="font-bold text-gray-800 mb-1 truncate w-[200px]">
                                                        {{ $queue->book->title ?? '-' }}
                                                    </h3>
                                                    <p class="text-sm text-gray-600 truncate w-[180px]">
                                                        {{ $queue->book->author ?? '-' }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="space-y-3">
                                                <div class="flex items-center text-sm">
                                                    <i class="fas fa-calendar-plus text-orange-500 mr-2"></i>
                                                    <span class="text-gray-600">Masuk Antrean:</span>
                                                    <span class="ml-auto font-medium text-gray-800">
                                                        {{ $queue->created_at ? \Carbon\Carbon::parse($queue->created_at)->format('d-m-Y H:i') : '-' }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="mt-4 pt-4 border-t border-orange-100">
                                                @php
                                                    $queueStatusColors = [
                                                        'waiting' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                                        'notified' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                        'processed' => 'bg-green-100 text-green-800 border-green-200',
                                                        'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                                                    ];
                                                    $queueStatusIcons = [
                                                        'waiting' => 'fas fa-hourglass-half',
                                                        'notified' => 'fas fa-bell',
                                                        'processed' => 'fas fa-check-circle',
                                                        'cancelled' => 'fas fa-times-circle',
                                                    ];
                                                @endphp
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border {{ $queueStatusColors[$queue->status] ?? 'bg-gray-100 text-gray-800 border-gray-200' }}">
                                                    <i
                                                        class="{{ $queueStatusIcons[$queue->status] ?? 'fas fa-info-circle' }} mr-1.5"></i>
                                                    {{ ucfirst($queue->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <div id="extensionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Perpanjang Masa Pinjam</h3>
                    <button type="button" onclick="closeExtensionModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <form id="extensionForm" method="POST" action="{{ route('extensions.store') }}">
                    @csrf
                    <input type="hidden" id="borrowing_id" name="borrowing_id">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Judul Buku</label>
                        <p id="bookTitle" class="text-gray-800 font-semibold"></p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Perpanjangan (Opsional)</label>
                        <textarea name="reason" rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                  placeholder="Tuliskan alasan perpanjangan..."></textarea>
                    </div>
                    
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 mb-4">
                        <div class="flex items-center text-sm text-orange-700">
                            <i class="fas fa-info-circle mr-2"></i>
                            <span>Perpanjangan akan menambah 7 hari masa pinjam dan hanya bisa dilakukan sekali.</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeExtensionModal()"
                                class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:from-orange-600 hover:to-orange-700 transition-all duration-200">
                            Ajukan Perpanjangan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Smooth animations */
        * {
            transition: all 0.3s ease;
        }

        /* Hover effects for cards */
        .group:hover {
            transform: translateY(-2px);
        }

        /* Gradient text effect */
        .gradient-text {
            background: linear-gradient(135deg, #F97A00, #e6690d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .filter-btn.active,
        .filter-btn.active:hover,
        .filter-btn.active:focus {
            background-color: #f97316 !important;
            /* bg-orange-500 */
            color: #fff !important;
            border-color: #f97316 !important;
        }
    </style>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.history-card[data-status]');
        let active = '{{ $status ?? 'all' }}';
    
        function filterCards(status) {
            cards.forEach(card => {
                if (status === 'all' || card.getAttribute('data-status') === status) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    
        function togglePagination() {
            const visibleCards = Array.from(cards).filter(card => card.style.display !== 'none');
            const pagination = document.querySelector('.mt-8.flex.justify-center');
            if (pagination) {
                if (active === 'all') {
                    pagination.style.display = '';
                } else {
                    if (visibleCards.length <= 9) {
                        pagination.style.display = 'none';
                    } else {
                        pagination.style.display = '';
                    }
                }
            }
        }
    
        filterButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const status = btn.getAttribute('data-status');
                const url = new URL(window.location.href);
                url.searchParams.set('status', status);
                url.searchParams.set('page', 1);
                window.location.href = url; // reload ke backend
            });
        });
    
        // Panggil saat halaman pertama kali load
        filterCards(active);
        togglePagination();
    });
            function openExtensionModal(borrowingId, bookTitle) {
            document.getElementById('borrowing_id').value = borrowingId;
            document.getElementById('bookTitle').textContent = bookTitle;
            document.getElementById('extensionModal').classList.remove('hidden');
        }
        
        function closeExtensionModal() {
            document.getElementById('extensionModal').classList.add('hidden');
            document.getElementById('extensionForm').reset();
        }
        
        // Close modal on outside click
        document.getElementById('extensionModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeExtensionModal();
            }
        });
    </script>
@endsection