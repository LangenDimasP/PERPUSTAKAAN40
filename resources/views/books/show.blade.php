@extends('layouts.app')

@section('content')
    <style>
        @keyframes flyAndFade {
            0% {
                transform: translateY(0);
                opacity: 1;
            }

            100% {
                transform: translateY(-50px);
                opacity: 0;
            }
        }

        .flying-heart {
            position: absolute;
            animation: flyAndFade 1s ease-out forwards;
        }
    </style>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-[#F97A00]">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="text-gray-400 mx-2">/</span>
                        <a href="{{ route('books.index') }}" class="text-gray-600 hover:text-[#F97A00]">Koleksi Buku</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="text-gray-400 mx-2">/</span>
                        <span class="text-[#F97A00] font-medium">{{ $book->title }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header Section dengan Cover dan Info Utama -->
            <div class="md:flex">
                <!-- Cover Buku -->
                <div class="md:w-1/3 p-8 bg-gradient-to-br from-gray-50 to-gray-100">
                    <div class="relative">
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                            class="w-full max-w-sm mx-auto rounded-xl shadow-2xl transform hover:scale-105 transition-transform duration-300">

                        <!-- Rating Badge -->
                        <div
                            class="absolute -top-3 -right-3 bg-orange-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg">
                            <div class="text-center">
                                <div class="text-lg font-bold">
                                    {{ number_format($book->reviews->avg('rating'), 1) ?: '0.0' }}
                                </div>
                                <div class="text-xs">★</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Buku -->
                <div class="md:w-2/3 p-8">
                    <!-- Category Tag -->
                    <div class="mb-3">
                        <span class="inline-block bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $book->category }}
                        </span>
                    </div>

                    <h1 class="text-4xl font-bold mb-4 text-gray-900">{{ $book->title }}</h1>




                    <!-- Author -->
                    <div class="flex items-center mb-6 text-gray-600">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-lg">{{ $book->author }}</span>
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        @auth
                            @if(Auth::user()->role === 'student')
                                @php
                                    // Hitung jumlah buku yang sedang dipinjam atau dipesan
                                    $activeBookCount = \App\Models\Borrowing::where('user_id', Auth::id())
                                        ->whereIn('status', ['booked', 'borrowed'])
                                        ->count();

                                    $reachedLimit = $activeBookCount >= 2;
                                @endphp

                                @if($reachedLimit)
                                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-lg mt-3 mb-3">
                                        <div class="flex">
                                            <div class="flex-shrink-0">
                                                <svg class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                </svg>
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm">
                                                    Anda sudah mencapai batas maksimal peminjaman (2 buku). Kembalikan buku yang
                                                    dipinjam sebelum meminjam yang baru.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @endauth
                        @if($book->available_copies > 0)
                            <div class="flex items-center text-green-600">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Tersedia ({{ $book->available_copies }} dari {{ $book->total_copies }}
                                    buku)</span>
                            </div>
                        @else
                            <div class="flex items-center text-red-500">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Sedang Dipinjam Semua</span>
                            </div>
                        @endif
                    </div>

                    <!-- Book Details Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide ">Penerbit</p>
                            <p class="font-semibold text-gray-900 truncate block w[100px]">{{ $book->publisher }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">ISBN</p>
                            <p class="font-semibold text-gray-900">{{ $book->isbn }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Tahun</p>
                            <p class="font-semibold text-gray-900">{{ $book->publication_year ?: 'Tidak tersedia' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Rating</p>
                            <div class="flex items-center">
                                <span
                                    class="font-semibold text-gray-900 mr-1">{{ number_format($book->reviews->avg('rating'), 1) ?: '0.0' }}</span>
                                <div class="flex text-yellow-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= ($book->reviews->avg('rating') ?: 0))
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                                <path
                                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 text-gray-300 fill-current" viewBox="0 0 20 20">
                                                <path
                                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                            </svg>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- Tombol Booking --}}
                    <div class="mb-6">
                        @auth
                                @php
                                    $activeBorrowing = Auth::user()->borrowings()
                                        ->where('book_id', $book->id)
                                        ->whereIn('status', ['booked', 'borrowed'])
                                        ->first();

                                    // Cek profil lengkap untuk siswa
                                    $profilLengkap = true;
                                    if (Auth::user()->role === 'student') {
                                        $profilLengkap = Auth::user()->name && Auth::user()->email && Auth::user()->class && Auth::user()->major && Auth::user()->nisn;
                                    }
                                @endphp

                                <div class="flex items-center gap-4">
                                    <div class="flex-1">
                                        @if(Auth::user()->is_sanctioned)
                                            <button type="button"
                                                class="w-full bg-gray-400 text-white px-6 py-3 rounded-lg cursor-not-allowed opacity-70 font-medium flex items-center justify-center"
                                                id="sanctionedBookingBtn">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3a4 4 0 118 0v4m-4 8h0m0 0h0m-8-4h16a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6a2 2 0 012-2z">
                                                    </path>
                                                </svg>
                                                {{ Auth::user()->role === 'teacher' ? 'Booking Sekarang' : 'Pinjam Buku' }}
                                            </button>
                                            @if($book->available_copies <= 0)
                                                <button type="button"
                                                    class="w-full mt-4 bg-gray-400 text-white px-6 py-3 rounded-lg cursor-not-allowed opacity-70 font-medium flex items-center justify-center"
                                                    id="sanctionedQueueBtn">
                                                    Masuk Antrean
                                                </button>
                                            @endif
                                        @elseif($activeBorrowing)
                                            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg">
                                                @if($activeBorrowing->status === 'booked')
                                                    <p>Anda sudah memesan buku ini dan menunggu konfirmasi.</p>
                                                @else
                                                    <p>Anda sedang meminjam buku ini. Harap kembalikan terlebih dahulu.</p>
                                                @endif
                                            </div>
                                        @elseif(Auth::user()->role === 'student' && !$profilLengkap)
                                            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                                                Silakan lengkapi profil Anda terlebih dahulu sebelum meminjam buku.
                                            </div>
                                            <a href="{{ route('profile.show') }}"
                                                class="inline-flex items-center bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                Lengkapi Profil
                                            </a>
                                        @elseif($book->available_copies > 0)
                                                <div class="bg-gray-50 p-6 rounded-xl border">
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                                        <!-- Form Pinjam/Booking -->
                                                        <form action="{{ route('books.book', $book) }}" method="POST" class="space-y-4">
                                                            @csrf
                                                            <div class="grid grid-cols-1 gap-4">
                                                                @if(Auth::user()->role === 'teacher')
                                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                        <div>
                                                                            <label class="block text-sm font-medium text-gray-700 mb-2">Jam
                                                                                Booking (Hari Ini)</label>
                                                                            <input type="time" name="booking_time"
                                                                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                                                                value="{{ now()->format('H:i') }}" required>
                                                                        </div>
                                                                        <div>
                                                                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah
                                                                                Buku</label>
                                                                            <input type="number" name="quantity" min="1"
                                                                                max="{{ $book->available_copies }}" value="1"
                                                                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                                                                required>
                                                                        </div>
                                                                    </div>
                                                                @endif

                                                                <button type="submit"
                                                                    class="w-full bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 transition-colors font-medium flex items-center justify-center
                                                                {{ Auth::user()->role === 'student' && $reachedLimit ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                                    {{ Auth::user()->role === 'student' && $reachedLimit ? 'disabled' : '' }}>
                                                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                                                                        viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="2"
                                                                            d="M8 7V3a4 4 0 118 0v4m-4 8h0m0 0h0m-8-4h16a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6a2 2 0 012-2z">
                                                                        </path>
                                                                    </svg>
                                                                    {{ Auth::user()->role === 'teacher' ? 'Booking Sekarang' : 'Pinjam Buku' }}
                                                                </button>

                                                                @if(Auth::user()->role === 'student')
                                                                    <p class="text-sm text-gray-500 text-center mt-2">
                                                                        Maksimal 1 buku per peminjaman untuk siswa
                                                                    </p>
                                                                    <input type="hidden" name="quantity" value="1">
                                                                    <input type="hidden" name="booking_time" value="{{ now()->format('H:i') }}">
                                                                @endif
                                                            </div>
                                                        </form>

                                                        <!-- Form Keranjang - Terpisah dari Form Pinjam -->
                                                        @if(!Auth::user()->is_sanctioned && $book->available_copies > 0 && !$activeBorrowing)
                                                                                        <form action="{{ route('cart.add', $book) }}" method="POST" class="mt-4">
                                                                                            @csrf
                                                                                            <button type="submit" class="w-full bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition-colors font-medium flex items-center justify-center
                                                            {{ Auth::user()->role === 'student' && $reachedLimit ? 'opacity-50 cursor-not-allowed' : '' }}" {{ Auth::user()->role === 'student' && $reachedLimit ? 'disabled' : '' }}>
                                                                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                                                                                                    viewBox="0 0 24 24">
                                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                                                                </svg>
                                                                                                Masukkan Keranjang
                                                                                            </button>
                                                                                        </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif($book->available_copies <= 0)
                                        <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-lg">
                                            Semua buku sedang dipinjam. Tidak bisa booking saat ini.
                                        </div>
                                        @auth
                                            @php
                                                $sudahAntre = \App\Models\Queue::where('user_id', Auth::id())
                                                    ->where('book_id', $book->id)
                                                    ->where('status', 'waiting')
                                                    ->exists();
                                            @endphp
                                            <form action="{{ route('books.queue', $book) }}" method="POST" class="mt-4">
                                                @csrf
                                                <button type="submit"
                                                    class="bg-yellow-500 text-white px-6 py-3 rounded-lg font-medium transition-colors {{ $sudahAntre ? 'opacity-60 cursor-not-allowed' : 'hover:bg-yellow-600' }}"
                                                    {{ $sudahAntre ? 'disabled' : '' }}>
                                                    {{ $sudahAntre ? 'Sudah Dalam Antrean' : 'Masuk Antrean' }}
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}"
                                                class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600 transition-colors font-medium inline-block mt-4">
                                                Login untuk Masuk Antrean
                                            </a>
                                        @endauth
                                    @endif
                                </div>

                                <!-- Wishlist Button -->
                                <button
                                    class="wishlist-btn h-[52px] w-[52px] flex items-center justify-center border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                                    data-book-id="{{ $book->id }}"
                                    title="{{ Auth::user()->wishlists()->where('book_id', $book->id)->exists() ? 'Hapus dari Wishlist' : 'Tambah ke Wishlist' }}">
                                    <svg class="w-6 h-6 {{ Auth::user()->wishlists()->where('book_id', $book->id)->exists() ? 'text-red-500' : 'text-gray-400' }}"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        @else
                        <div class="flex items-center gap-4">
                            <a href="{{ route('login') }}"
                                class="flex-1 inline-flex items-center justify-center bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors font-medium">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                Login untuk Meminjam
                            </a>
                        </div>
                    @endauth
                </div>

                <!-- Modal Sanksi -->
                <div id="sanctionModal"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
                    <div class="bg-white rounded-xl shadow-2xl p-8 max-w-sm w-full text-center relative">
                        <button id="closeSanctionModal"
                            class="absolute top-3 right-3 text-gray-400 hover:text-red-500 text-2xl font-bold">&times;</button>
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-red-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke-width="2" stroke="currentColor" fill="#fee2e2" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01" />
                            </svg>
                            <h2 class="text-xl font-bold text-red-600 mb-2">Akun Disanksi</h2>
                            <p class="text-gray-700 mb-4">Akun anda sedang disanksi karena keterlambatan pengembalian
                                buku.<br>Silakan hubungi admin untuk mengaktifkan kembali akun Anda.</p>
                            <button id="closeSanctionModalBtn"
                                class="mt-2 px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition">Tutup</button>
                        </div>
                    </div>
                </div>

                @push('scripts')
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const sanctionBtn = document.getElementById('sanctionedBookingBtn');
                            const sanctionQueueBtn = document.getElementById('sanctionedQueueBtn');
                            const modal = document.getElementById('sanctionModal');
                            const closeModal = document.getElementById('closeSanctionModal');
                            const closeModalBtn = document.getElementById('closeSanctionModalBtn');

                            function showModal() {
                                modal.classList.remove('hidden');
                            }
                            function hideModal() {
                                modal.classList.add('hidden');
                            }

                            if (sanctionBtn) {
                                sanctionBtn.addEventListener('click', showModal);
                            }
                            if (sanctionQueueBtn) {
                                sanctionQueueBtn.addEventListener('click', showModal);
                            }
                            if (closeModal) {
                                closeModal.addEventListener('click', hideModal);
                            }
                            if (closeModalBtn) {
                                closeModalBtn.addEventListener('click', hideModal);
                            }
                            // Optional: close modal on ESC
                            document.addEventListener('keydown', function (e) {
                                if (e.key === "Escape") hideModal();
                            });
                        });
                    </script>
                @endpush
            </div>
        </div>

        <!-- Tabs Section -->
        <div class="border-t border-gray-200">
            <div class="px-8 py-4">
                <div class="flex space-x-8">
                    <button id="detailTab"
                        class="pb-2 border-b-2 border-orange-500 text-orange-600 font-medium tab-button">Detail
                        Buku</button>
                    <button id="reviewTab"
                        class="pb-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium tab-button">Ulasan
                        ({{ $book->reviews->count() }})</button>
                </div>
            </div>
        </div>

        <!-- Tab Content -->
        <div class="px-8 py-6">
            <!-- Detail Buku Tab -->
            <div id="detailContent" class="tab-content">
                <div class="bg-orange-50 rounded-xl p-6">
                    <h3 class="text-xl font-bold mb-4 text-gray-900 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                        Detail Buku
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Judul</span>
                                <span class="font-semibold text-gray-900 w-[70%] text-right">{{ $book->title }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Penulis</span>
                                <span class="font-semibold text-gray-900 w-[70%] text-right">{{ $book->author }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Penerbit</span>
                                <span class="font-semibold text-gray-900 w-[70%] text-right">{{ $book->publisher }}</span>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">ISBN</span>
                                <span class="font-semibold text-gray-900">{{ $book->isbn }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Kategori</span>
                                <span class="font-semibold text-gray-900">{{ $book->category }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Jumlah</span>
                                <span class="font-semibold text-gray-900">{{ $book->total_copies }} buku</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-orange-200">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Tahun Terbit</span>
                            <span
                                class="font-semibold text-gray-900">{{ $book->publication_year ?: 'Tidak tersedia' }}</span>
                        </div>
                        <div class="flex justify-between items-center mt-4">
                            <span class="text-gray-600">Tersedia</span>
                            <span
                                class="font-semibold {{ $book->available_copies > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $book->available_copies > 0 ? $book->available_copies . ' buku' : 'Tidak tersedia' }}
                            </span>
                        </div>
                    </div>

                    @if($book->synopsis)
                        <div class="mt-6 pt-6 border-t border-orange-200">
                            <h4 class="font-semibold text-gray-900 mb-3">Sinopsis</h4>
                            <p class="text-gray-700 leading-relaxed">{{ $book->synopsis }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Review Tab -->
            <div id="reviewContent" class="tab-content hidden">
                <div class="bg-orange-50 rounded-xl p-6">
                    <h3 class="text-xl font-bold mb-6 text-gray-900 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                            </path>
                        </svg>
                        Rating & Ulasan
                        <span class="ml-2 text-lg">{{ number_format($book->reviews->avg('rating'), 1) ?: '0.0' }}</span>
                        <div class="flex ml-2">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= ($book->reviews->avg('rating') ?: 0) ? 'text-yellow-400' : 'text-gray-300' }} fill-current"
                                    viewBox="0 0 20 20">
                                    <path
                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                </svg>
                            @endfor
                        </div>
                        <span class="ml-2 text-sm text-gray-500">({{ $book->reviews->count() }})</span>
                    </h3>

                    <!-- Rating Distribution -->
                    @if($book->reviews->count() > 0)
                        <div class="mb-8">
                            <h4 class="font-semibold text-gray-900 mb-4">Distribusi Rating</h4>
                            @for($i = 5; $i >= 1; $i--)
                                @php
                                    $count = $book->reviews->where('rating', $i)->count();
                                    $percentage = $book->reviews->count() > 0 ? ($count / $book->reviews->count()) * 100 : 0;
                                @endphp
                                <div class="flex items-center mb-2">
                                    <span class="w-12 text-sm text-gray-600">{{ $i }} bintang</span>
                                    <div class="flex-1 mx-4 bg-gray-200 rounded-full h-2">
                                        <div class="bg-orange-500 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="w-16 text-sm text-gray-600">{{ $count }}
                                        ({{ number_format($percentage, 0) }}%)</span>
                                </div>
                            @endfor
                        </div>
                    @endif

                    @auth
                        @if($userCanReview)
                            @if($userReview)
                                <div class="mb-6 p-4 bg-white rounded-lg border border-orange-200">
                                    <p class="mb-2 font-medium text-gray-900">Ulasan Anda:</p>
                                    <div class="flex items-center mb-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $userReview->rating ? 'text-yellow-400' : 'text-gray-300' }} fill-current"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-gray-700 mb-3">{{ $userReview->review }}</p>
                                    <form action="{{ route('reviews.destroy', $userReview) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">Hapus
                                            Ulasan</button>
                                    </form>
                                </div>
                            @else
                                <!-- Form Review -->
                                <div class="mb-8 p-6 bg-white rounded-lg border border-orange-200">
                                    <h4 class="font-semibold text-gray-900 mb-4">Tulis Ulasan Anda</h4>
                                    <form action="{{ route('reviews.store', $book) }}" method="POST" class="space-y-4">
                                        @csrf
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                                            <div class="flex space-x-1 mb-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <button type="button"
                                                        class="rating-star w-8 h-8 text-gray-300 hover:text-yellow-400 focus:outline-none"
                                                        data-rating="{{ $i }}">
                                                        <svg class="w-full h-full fill-current" viewBox="0 0 20 20">
                                                            <path
                                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                                        </svg>
                                                    </button>
                                                @endfor
                                            </div>
                                            <input type="hidden" name="rating" id="selectedRating" required>
                                            <p class="text-xs text-gray-500">Pilih rating</p>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Ulasan Anda</label>
                                            <textarea name="review" rows="4"
                                                class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                                placeholder="Bagikan pendapat Anda tentang buku ini..." required></textarea>
                                            <p class="text-xs text-gray-500 mt-1">Minimum 10 karakter</p>
                                        </div>

                                        <button type="submit"
                                            class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition-colors font-medium flex items-center">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                            </svg>
                                            Kirim Ulasan
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @else
                            <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-lg mb-6">
                                <p>Anda harus meminjam dan mengembalikan buku ini terlebih dahulu untuk memberikan ulasan.</p>
                            </div>
                        @endif
                    @endauth

                    <!-- Reviews List -->
                    <div class="space-y-6">
                        @forelse($book->reviews as $review)
                            <div class="bg-white p-6 rounded-lg border border-gray-200">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center">
                                        @if($review->user->profile_photo)
                                            <img src="{{ asset('storage/' . $review->user->profile_photo) }}"
                                                class="w-10 h-10 rounded-full object-cover mr-3"
                                                alt="Foto {{ $review->user->name }}">
                                        @else
                                            <div
                                                class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-semibold mr-3">
                                                {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="font-semibold text-gray-900">{{ $review->user->name }}</span>
                                                @if($review->user->role === 'student')
                                                    <span class="text-sm text-gray-500">
                                                        {{ $review->user->class }} {{ $review->user->major }}
                                                    </span>
                                                @elseif($review->user->role === 'teacher')
                                                    <span class="text-sm text-gray-500">Guru</span>
                                                @endif
                                            </div>
                                            <div class="flex items-center mt-1">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }} fill-current"
                                                        viewBox="0 0 20 20">
                                                        <path
                                                            d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                                    </svg>
                                                @endfor
                                                <span class="text-xs text-gray-500 ml-2">
                                                    {{ $review->created_at->format('d M Y') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    @if(Auth::id() === $review->user_id)
                                        <div class="flex items-center">
                                            <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors"
                                                    onclick="return confirm('Yakin ingin menghapus ulasan ini?')">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                                <p class="text-gray-700 leading-relaxed">{{ $review->review }}</p>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                    </path>
                                </svg>
                                <p class="text-gray-500 text-lg">Belum ada ulasan untuk buku ini</p>
                                <p class="text-gray-400 text-sm mt-2">Jadilah yang pertama memberikan ulasan!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Tab functionality
            initializeTabs();
            // Rating functionality
            initializeRating();
            // Wishlist button functionality
            initializeWishlist();
        });

        function initializeTabs() {
            const detailTab = document.getElementById('detailTab');
            const reviewTab = document.getElementById('reviewTab');
            const detailContent = document.getElementById('detailContent');
            const reviewContent = document.getElementById('reviewContent');

            if (detailTab && reviewTab) {
                detailTab.addEventListener('click', function () {
                    switchTab('detail', { detailTab, reviewTab, detailContent, reviewContent });
                });

                reviewTab.addEventListener('click', function () {
                    switchTab('review', { detailTab, reviewTab, detailContent, reviewContent });
                });
            }
        }

        function switchTab(tabName, elements) {
            const { detailTab, reviewTab, detailContent, reviewContent } = elements;

            if (tabName === 'detail') {
                detailTab.classList.remove('border-transparent', 'text-gray-500');
                detailTab.classList.add('border-orange-500', 'text-orange-600');
                reviewTab.classList.remove('border-orange-500', 'text-orange-600');
                reviewTab.classList.add('border-transparent', 'text-gray-500');

                detailContent.classList.remove('hidden');
                reviewContent.classList.add('hidden');
            } else {
                reviewTab.classList.remove('border-transparent', 'text-gray-500');
                reviewTab.classList.add('border-orange-500', 'text-orange-600');
                detailTab.classList.remove('border-orange-500', 'text-orange-600');
                detailTab.classList.add('border-transparent', 'text-gray-500');

                reviewContent.classList.remove('hidden');
                detailContent.classList.add('hidden');
            }
        }

        function initializeRating() {
            const ratingStars = document.querySelectorAll('.rating-star');
            const selectedRatingInput = document.getElementById('selectedRating');
            let selectedRating = 0;

            if (ratingStars.length > 0) {
                ratingStars.forEach((star, index) => {
                    star.addEventListener('click', function () {
                        selectedRating = index + 1;
                        selectedRatingInput.value = selectedRating;
                        updateStarDisplay(ratingStars, selectedRating);
                    });

                    star.addEventListener('mouseenter', function () {
                        updateStarDisplay(ratingStars, index + 1);
                    });
                });

                const ratingContainer = document.querySelector('.flex.space-x-1');
                if (ratingContainer) {
                    ratingContainer.addEventListener('mouseleave', function () {
                        updateStarDisplay(ratingStars, selectedRating);
                    });
                }
            }
        }

        function updateStarDisplay(stars, rating) {
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.classList.remove('text-gray-300');
                    star.classList.add('text-yellow-400');
                } else {
                    star.classList.remove('text-yellow-400');
                    star.classList.add('text-gray-300');
                }
            });
        }

        function initializeWishlist() {
            const wishlistButtons = document.querySelectorAll('.wishlist-btn');
            // Track last click time per book ID
            const clickTimestamps = {};
            // Track active spam warning toast
            let activeSpamToast = null;

            wishlistButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const bookId = button.dataset.bookId;
                    const now = Date.now();

                    // Check for spam (click within 2 seconds)
                    if (clickTimestamps[bookId] && now - clickTimestamps[bookId] < 2000) {
                        // Only show spam toast if none is currently active
                        if (!activeSpamToast) {
                            activeSpamToast = showToast('Mohon tunggu sebentar sebelum mencoba lagi', 'error', () => {
                                activeSpamToast = null; // Clear reference when toast is removed
                            });
                        }
                        return;
                    }

                    clickTimestamps[bookId] = now;
                    toggleWishlist(bookId);
                });
            });
        }

        function toggleWishlist(bookId) {
            const btn = document.querySelector(`.wishlist-btn[data-book-id="${bookId}"]`);
            const heartIcon = btn.querySelector('svg');
            const wasAdded = heartIcon.classList.contains('text-red-500');

            // Optimistic update: immediately toggle the icon color
            if (wasAdded) {
                heartIcon.classList.remove('text-red-500');
                heartIcon.classList.add('text-gray-400');
                btn.title = 'Tambah ke Wishlist';
            } else {
                heartIcon.classList.remove('text-gray-400');
                heartIcon.classList.add('text-red-500');
                btn.title = 'Hapus dari Wishlist';
                createFlyingHeart(btn);
                showToast('Buku ditambahkan ke wishlist');
            }

            fetch(`/wishlists/${bookId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'added' && wasAdded) {
                        // Revert if server indicates failure to add
                        heartIcon.classList.remove('text-red-500');
                        heartIcon.classList.add('text-gray-400');
                        btn.title = 'Tambah ke Wishlist';
                        showToast('Gagal menambahkan ke wishlist', 'error');
                    } else if (data.status === 'removed' && !wasAdded) {
                        // Revert if server indicates failure to remove
                        heartIcon.classList.remove('text-gray-400');
                        heartIcon.classList.add('text-red-500');
                        btn.title = 'Hapus dari Wishlist';
                        showToast('Gagal menghapus dari wishlist', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Revert to original state on error
                    if (wasAdded) {
                        heartIcon.classList.remove('text-gray-400');
                        heartIcon.classList.add('text-red-500');
                        btn.title = 'Hapus dari Wishlist';
                    } else {
                        heartIcon.classList.remove('text-red-500');
                        heartIcon.classList.add('text-gray-400');
                        btn.title = 'Tambah ke Wishlist';
                    }
                    showToast('Terjadi kesalahan, silakan coba lagi', 'error');
                });
        }

        function createFlyingHeart(button) {
            const heart = document.createElement('div');
            heart.innerHTML = `
                <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" 
                          d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" 
                          clip-rule="evenodd" />
                </svg>
            `;
            heart.className = 'absolute flying-heart';
            heart.style.left = `${button.offsetLeft + button.offsetWidth / 2 - 12}px`;
            heart.style.top = `${button.offsetTop - 10}px`;
            document.body.appendChild(heart);

            // Remove heart after animation completes
            setTimeout(() => {
                heart.remove();
            }, 1000);
        }

        function showToast(message, type = 'success', onRemove = null) {
            const toast = document.createElement('div');
            toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-y-0 z-50 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'
                } text-white`;
            toast.textContent = message;

            document.body.appendChild(toast);

            // Animate in
            setTimeout(() => {
                toast.classList.add('translate-y-0');
                toast.classList.remove('translate-y-full');
            }, 100);

            // Animate out and remove
            setTimeout(() => {
                toast.classList.add('translate-y-full');
                toast.classList.remove('translate-y-0');
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                    if (onRemove) {
                        onRemove(); // Call callback to clear reference
                    }
                }, 300);
            }, 3000);

            return toast;
        }
    </script>
@endsection