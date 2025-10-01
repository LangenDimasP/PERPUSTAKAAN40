@extends('layouts.app')

@section('content')
<div class="min-h-screen py-8">
    <div class="container mx-auto px-4">
        <!-- Header Section -->
        <div class="mb-8">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('user.dashboard') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white text-orange-600 font-medium rounded-full shadow-md hover:shadow-lg hover:bg-orange-50 transition-all duration-300 transform hover:scale-105 group border border-orange-200">
                    <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>

            <!-- Page Header -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border border-orange-100">
                <div class="flex items-center mb-4">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-orange-500 to-orange-600 rounded-full mr-4 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">Seluruh Riwayat Peminjaman</h1>
                        <p class="text-gray-600">Lihat semua aktivitas peminjaman buku Anda</p>
                    </div>
                </div>
                
                @if(!$allHistory->isEmpty())
                    <div class="flex items-center text-sm text-gray-500">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Total {{ $allHistory->count() }} riwayat peminjaman
                    </div>
                @endif
            </div>
        </div>

        <!-- History Content -->
        @if($allHistory->isEmpty())
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center border border-orange-100">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-semibold text-gray-600 mb-3">Belum Ada Riwayat</h3>
                <p class="text-gray-500 mb-6">Anda belum memiliki riwayat peminjaman buku.</p>
                <a href="{{ route('user.dashboard') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-full hover:from-orange-600 hover:to-orange-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    Mulai Pinjam Buku
                </a>
            </div>
        @else
            <!-- History Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($allHistory as $borrow)
                    <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-orange-100 overflow-hidden">
                        <!-- Header with Status Badge -->
                        <div class="relative p-6 pb-4">
                            <div class="absolute top-4 right-4">
                                @php
                                    $statusColors = [
                                        'borrowed' => 'bg-blue-100 text-blue-800',
                                        'returned' => 'bg-green-100 text-green-800', 
                                        'overdue' => 'bg-red-100 text-red-800',
                                        'pending' => 'bg-yellow-100 text-yellow-800'
                                    ];
                                    $statusIcons = [
                                        'borrowed' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                                        'returned' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>',
                                        'overdue' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                                        'pending' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
                                    ];
                                    $statusColor = $statusColors[$borrow->status] ?? 'bg-gray-100 text-gray-800';
                                    $statusIcon = $statusIcons[$borrow->status] ?? $statusIcons['pending'];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $statusColor }} shadow-sm">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        {!! $statusIcon !!}
                                    </svg>
                                    {{ ucfirst($borrow->status) }}
                                </span>
                            </div>

                            <!-- Book Info -->
                            <div class="flex items-start space-x-4 mt-6">
                                <div class="flex-shrink-0 w-16 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg overflow-hidden shadow-md group-hover:shadow-lg transition-shadow duration-300">
                                    @if($borrow->book && $borrow->book->cover_image)
                                        <img src="{{ asset('storage/' . $borrow->book->cover_image) }}" 
                                             alt="{{ $borrow->book->title }}" 
                                             class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="flex items-center justify-center h-full">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-gray-800 text-sm mb-1 group-hover:text-orange-600 transition-colors duration-300 truncate w-[170px]">
                                        {{ $borrow->book->title ?? 'Judul tidak tersedia' }}
                                    </h3>
                                    <p class="text-xs text-gray-500 mb-3 truncate w-[150px]">
                                        <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        {{ $borrow->book->author ?? 'Penulis tidak tersedia' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Date Information -->
                        <div class="px-6 pb-6">
                            <div class="w-full h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent mb-4"></div>
                            
                            <div class="space-y-3">
                                <!-- Borrow Date -->
                                <div class="flex items-center text-sm">
                                    <div class="flex items-center text-gray-500 w-24">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        Pinjam:
                                    </div>
                                    <span class="font-medium text-gray-800">
                                        {{ $borrow->borrowed_at ? \Carbon\Carbon::parse($borrow->borrowed_at)->format('d M Y') : '-' }}
                                    </span>
                                </div>
                                
                                <!-- Return Date -->
                                <div class="flex items-center text-sm">
                                    <div class="flex items-center text-gray-500 w-24">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                        </svg>
                                        Kembali:
                                    </div>
                                    <span class="font-medium {{ $borrow->returned_at ? 'text-green-600' : 'text-gray-400' }}">
                                        {{ $borrow->returned_at ? \Carbon\Carbon::parse($borrow->returned_at)->format('d M Y') : 'Belum dikembalikan' }}
                                    </span>
                                </div>
                                
                                <!-- Duration Badge -->
                                @if($borrow->borrowed_at)
                                    @php
                                        $borrowDate = \Carbon\Carbon::parse($borrow->borrowed_at);
                                        $returnDate = $borrow->returned_at ? \Carbon\Carbon::parse($borrow->returned_at) : now();
                                        $duration = $borrowDate->diffInDays($returnDate);
                                    @endphp
                                    <div class="mt-3 pt-3 border-t border-gray-100">
                                        <span class="inline-flex items-center px-3 py-1 bg-orange-100 text-orange-600 text-xs font-medium rounded-full">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $duration }} hari
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Hover Effect Border -->
                        <div class="absolute inset-0 border-2 border-orange-500 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</div>

<style>
/* Line clamp utility */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Smooth animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fadeInUp {
    animation: fadeInUp 0.6s ease-out;
}

/* Staggered animation for grid items */
.grid > div:nth-child(1) { animation-delay: 0.1s; }
.grid > div:nth-child(2) { animation-delay: 0.2s; }
.grid > div:nth-child(3) { animation-delay: 0.3s; }
.grid > div:nth-child(4) { animation-delay: 0.4s; }
.grid > div:nth-child(5) { animation-delay: 0.5s; }
.grid > div:nth-child(6) { animation-delay: 0.6s; }

/* Status indicators with smooth transitions */
.status-badge {
    position: relative;
    overflow: hidden;
}

.status-badge::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.5s;
}

.group:hover .status-badge::before {
    left: 100%;
}
</style>
@endsection