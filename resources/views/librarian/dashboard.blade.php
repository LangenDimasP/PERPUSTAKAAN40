@extends('layouts.app')

@section('content')
<div class="min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">Dashboard Penjaga Perpustakaan</h1>
            <p class="text-gray-600">Kelola konfirmasi peminjaman, pengembalian, perpanjangan, dan sanksi</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-book-open text-3xl text-blue-500"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Menunggu Konfirmasi</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $pendingBorrowings }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-undo text-3xl text-green-500"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Pengembalian</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $pendingReturns }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-clock text-3xl text-orange-500"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Perpanjangan</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $pendingExtensions }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-3xl text-red-500"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Terlambat</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $overdueBooks }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="flex justify-center mb-8">
            <div class="bg-white rounded-xl shadow-lg p-2 inline-flex space-x-2">
                <button onclick="switchTab('borrowings')" id="tab-borrowings" 
                    class="tab-btn px-6 py-3 rounded-lg font-medium transition-all duration-300 bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg">
                    <i class="fas fa-book-open mr-2"></i>
                    Konfirmasi Peminjaman ({{ $pendingBorrowings }})
                </button>
                <button onclick="switchTab('returns')" id="tab-returns"
                    class="tab-btn px-6 py-3 rounded-lg font-medium transition-all duration-300 text-gray-600 hover:text-green-600 hover:bg-green-50">
                    <i class="fas fa-undo mr-2"></i>
                    Pengembalian ({{ $pendingReturns }})
                </button>
                <button onclick="switchTab('extensions')" id="tab-extensions"
                    class="tab-btn px-6 py-3 rounded-lg font-medium transition-all duration-300 text-gray-600 hover:text-orange-600 hover:bg-orange-50">
                    <i class="fas fa-clock mr-2"></i>
                    Perpanjangan ({{ $pendingExtensions }})
                </button>
                <button onclick="switchTab('overdue')" id="tab-overdue"
                    class="tab-btn px-6 py-3 rounded-lg font-medium transition-all duration-300 text-gray-600 hover:text-red-600 hover:bg-red-50">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Terlambat ({{ $overdueBooks }})
                </button>
            </div>
        </div>

        <!-- Content Sections -->
        
        <!-- Konfirmasi Peminjaman -->
        <div id="borrowings-section" class="tab-content bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-book-open mr-3"></i>
                    Konfirmasi Peminjaman
                </h2>
                <p class="text-blue-100 mt-2">Setujui atau tolak permintaan peminjaman buku</p>
            </div>
            <div class="p-6">
                @if($borrowings->isEmpty())
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-book-open text-blue-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak Ada Peminjaman Menunggu</h3>
                        <p class="text-gray-500">Semua permintaan peminjaman sudah diproses</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-4">
                        @foreach($borrowings as $borrowing)
                        <div class="border border-blue-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0 w-16 h-20 bg-gradient-to-br from-blue-100 to-blue-200 rounded-lg overflow-hidden">
                                        @if($borrowing->book && $borrowing->book->cover_image)
                                            <img src="{{ asset('storage/' . $borrowing->book->cover_image) }}" 
                                                alt="{{ $borrowing->book->title }}" class="object-cover w-full h-full">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i class="fas fa-book text-blue-400 text-lg"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 mb-1">{{ $borrowing->book->title ?? '-' }}</h3>
                                        <p class="text-sm text-gray-600">{{ $borrowing->book->author ?? '-' }}</p>
                                        <p class="text-sm text-blue-600 font-medium">{{ $borrowing->user->name ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">{{ $borrowing->created_at->format('d-m-Y H:i') }}</p>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <form method="POST" action="{{ route('librarian.borrowings.confirm', $borrowing->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-200">
                                            <i class="fas fa-check mr-1"></i>
                                            Setujui
                                        </button>
                                    </form>
                                    <button type="button" class="px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:from-red-600 hover:to-red-700 transition-all duration-200">
                                        <i class="fas fa-times mr-1"></i>
                                        Tolak
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Pengembalian -->
        <div id="returns-section" class="tab-content bg-white rounded-2xl shadow-xl overflow-hidden mb-8 hidden">
            <div class="bg-gradient-to-r from-green-500 to-green-600 p-6">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-undo mr-3"></i>
                    Konfirmasi Pengembalian
                </h2>
                <p class="text-green-100 mt-2">Proses pengembalian buku yang dipinjam</p>
            </div>
            <div class="p-6">
                @if($returns->isEmpty())
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-undo text-green-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak Ada Pengembalian</h3>
                        <p class="text-gray-500">Semua buku sudah dikembalikan</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-4">
                        @foreach($returns as $return)
                        <div class="border border-green-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0 w-16 h-20 bg-gradient-to-br from-green-100 to-green-200 rounded-lg overflow-hidden">
                                        @if($return->book && $return->book->cover_image)
                                            <img src="{{ asset('storage/' . $return->book->cover_image) }}" 
                                                alt="{{ $return->book->title }}" class="object-cover w-full h-full">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i class="fas fa-book text-green-400 text-lg"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 mb-1">{{ $return->book->title ?? '-' }}</h3>
                                        <p class="text-sm text-gray-600">{{ $return->book->author ?? '-' }}</p>
                                        <p class="text-sm text-green-600 font-medium">{{ $return->user->name ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">Dipinjam: {{ $return->borrowed_at ? \Carbon\Carbon::parse($return->borrowed_at)->format('d-m-Y') : '-' }}</p>
                                        <p class="text-xs text-gray-500">Jatuh tempo: {{ $return->due_date ? \Carbon\Carbon::parse($return->due_date)->format('d-m-Y') : '-' }}</p>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <form method="POST" action="{{ route('librarian.returns.confirm', $return->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-200">
                                            <i class="fas fa-check mr-1"></i>
                                            Konfirmasi Kembali
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Perpanjangan -->
        <div id="extensions-section" class="tab-content bg-white rounded-2xl shadow-xl overflow-hidden mb-8 hidden">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-clock mr-3"></i>
                    Permintaan Perpanjangan
                </h2>
                <p class="text-orange-100 mt-2">Setujui atau tolak perpanjangan masa pinjam</p>
            </div>
            <div class="p-6">
                @if($extensions->isEmpty())
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-clock text-orange-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak Ada Permintaan Perpanjangan</h3>
                        <p class="text-gray-500">Semua perpanjangan sudah diproses</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-4">
                        @foreach($extensions as $extension)
                        <div class="border border-orange-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0 w-16 h-20 bg-gradient-to-br from-orange-100 to-orange-200 rounded-lg overflow-hidden">
                                        @if($extension->borrowing->book && $extension->borrowing->book->cover_image)
                                            <img src="{{ asset('storage/' . $extension->borrowing->book->cover_image) }}" 
                                                alt="{{ $extension->borrowing->book->title }}" class="object-cover w-full h-full">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i class="fas fa-book text-orange-400 text-lg"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 mb-1">{{ $extension->borrowing->book->title ?? '-' }}</h3>
                                        <p class="text-sm text-gray-600">{{ $extension->borrowing->book->author ?? '-' }}</p>
                                        <p class="text-sm text-orange-600 font-medium">{{ $extension->borrowing->user->name ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">Jatuh tempo saat ini: {{ $extension->borrowing->due_date ? \Carbon\Carbon::parse($extension->borrowing->due_date)->format('d-m-Y') : '-' }}</p>
                                        @if($extension->reason)
                                            <p class="text-xs text-gray-600 mt-1">Alasan: {{ $extension->reason }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <form method="POST" action="{{ route('librarian.extensions.approve', $extension->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-200">
                                            <i class="fas fa-check mr-1"></i>
                                            Setujui
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('librarian.extensions.reject', $extension->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:from-red-600 hover:to-red-700 transition-all duration-200">
                                            <i class="fas fa-times mr-1"></i>
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Keterlambatan & Sanksi -->
        <div id="overdue-section" class="tab-content bg-white rounded-2xl shadow-xl overflow-hidden mb-8 hidden">
            <div class="bg-gradient-to-r from-red-500 to-red-600 p-6">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    Buku Terlambat & Sanksi
                </h2>
                <p class="text-red-100 mt-2">Kelola keterlambatan dan berikan sanksi</p>
            </div>
            <div class="p-6">
                @if($overdueBorrowings->isEmpty())
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-check-circle text-red-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak Ada Keterlambatan</h3>
                        <p class="text-gray-500">Semua buku dikembalikan tepat waktu</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-4">
                        @foreach($overdueBorrowings as $overdue)
                        @php
                            $daysOverdue = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($overdue->due_date));
                        @endphp
                        <div class="border border-red-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0 w-16 h-20 bg-gradient-to-br from-red-100 to-red-200 rounded-lg overflow-hidden">
                                        @if($overdue->book && $overdue->book->cover_image)
                                            <img src="{{ asset('storage/' . $overdue->book->cover_image) }}" 
                                                alt="{{ $overdue->book->title }}" class="object-cover w-full h-full">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i class="fas fa-book text-red-400 text-lg"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 mb-1">{{ $overdue->book->title ?? '-' }}</h3>
                                        <p class="text-sm text-gray-600">{{ $overdue->book->author ?? '-' }}</p>
                                        <p class="text-sm text-red-600 font-medium">{{ $overdue->user->name ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">Jatuh tempo: {{ $overdue->due_date ? \Carbon\Carbon::parse($overdue->due_date)->format('d-m-Y') : '-' }}</p>
                                        <p class="text-xs text-red-600 font-medium">Telat {{ $daysOverdue }} hari</p>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <button type="button" onclick="openSanctionModal({{ $overdue->id }}, '{{ $overdue->user->name }}', {{ $daysOverdue }})"
                                        class="px-4 py-2 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-lg hover:from-yellow-600 hover:to-yellow-700 transition-all duration-200">
                                        <i class="fas fa-gavel mr-1"></i>
                                        Beri Sanksi
                                    </button>
                                    <form method="POST" action="{{ route('librarian.returns.confirm', $overdue->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-200">
                                            <i class="fas fa-check mr-1"></i>
                                            Paksa Kembali
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Sanksi -->
<div id="sanctionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800">Berikan Sanksi</h3>
                <button type="button" onclick="closeSanctionModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="sanctionForm" method="POST" action="{{ route('librarian.sanctions.store') }}">
                @csrf
                <input type="hidden" id="borrowing_id" name="borrowing_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Peminjam</label>
                    <p id="borrowerName" class="text-gray-800 font-semibold"></p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterlambatan</label>
                    <p id="daysOverdue" class="text-red-600 font-semibold"></p>
                </div>
                
                <div class="mb-4">
                    <label for="sanction_type" class="block text-sm font-medium text-gray-700 mb-2">Jenis Sanksi</label>
                    <select name="sanction_type" id="sanction_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="warning">Peringatan</option>
                        <option value="fine">Denda</option>
                        <option value="suspension">Suspensi Peminjaman</option>
                    </select>
                </div>
                
                <div id="fineAmount" class="mb-4 hidden">
                    <label for="fine_amount" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Denda (Rp)</label>
                    <input type="number" name="fine_amount" id="fine_amount" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="0">
                </div>
                
                <div class="mb-4">
                    <label for="sanction_note" class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                    <textarea name="sanction_note" id="sanction_note" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                              placeholder="Tuliskan catatan sanksi..."></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeSanctionModal()"
                            class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:from-red-600 hover:to-red-700 transition-all duration-200">
                        Berikan Sanksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
function switchTab(tabName) {
    // Hide all sections
    const sections = document.querySelectorAll('.tab-content');
    sections.forEach(section => section.classList.add('hidden'));
    
    // Show selected section
    document.getElementById(tabName + '-section').classList.remove('hidden');
    
    // Update tab buttons
    const tabs = document.querySelectorAll('.tab-btn');
    tabs.forEach(tab => {
        tab.className = 'tab-btn px-6 py-3 rounded-lg font-medium transition-all duration-300 text-gray-600 hover:text-gray-800 hover:bg-gray-50';
    });
    
    // Style active tab based on type
    const activeTab = document.getElementById('tab-' + tabName);
    switch(tabName) {
        case 'borrowings':
            activeTab.className = 'tab-btn px-6 py-3 rounded-lg font-medium transition-all duration-300 bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg';
            break;
        case 'returns':
            activeTab.className = 'tab-btn px-6 py-3 rounded-lg font-medium transition-all duration-300 bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg';
            break;
        case 'extensions':
            activeTab.className = 'tab-btn px-6 py-3 rounded-lg font-medium transition-all duration-300 bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-lg';
            break;
        case 'overdue':
            activeTab.className = 'tab-btn px-6 py-3 rounded-lg font-medium transition-all duration-300 bg-gradient-to-r from-red-500 to-red-600 text-white shadow-lg';
            break;
    }
}

function openSanctionModal(borrowingId, borrowerName, daysOverdue) {
    document.getElementById('borrowing_id').value = borrowingId;
    document.getElementById('borrowerName').textContent = borrowerName;
    document.getElementById('daysOverdue').textContent = daysOverdue + ' hari';
    document.getElementById('sanctionModal').classList.remove('hidden');
}

function closeSanctionModal() {
    document.getElementById('sanctionModal').classList.add('hidden');
    document.getElementById('sanctionForm').reset();
    document.getElementById('fineAmount').classList.add('hidden');
}

// Show/hide fine amount field
document.getElementById('sanction_type').addEventListener('change', function() {
    const fineDiv = document.getElementById('fineAmount');
    if (this.value === 'fine') {
        fineDiv.classList.remove('hidden');
    } else {
        fineDiv.classList.add('hidden');
    }
});

// Close modal on outside click
document.getElementById('sanctionModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeSanctionModal();
    }
});
</script>
@endsection