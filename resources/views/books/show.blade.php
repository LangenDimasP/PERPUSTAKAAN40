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

        /* Skeleton Loading Styles */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s ease-in-out infinite;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        .skeleton-text {
            height: 1rem;
            margin-bottom: 0.5rem;
            border-radius: 0.25rem;
        }

        .skeleton-title {
            height: 2.5rem;
            margin-bottom: 1rem;
            border-radius: 0.25rem;
        }

        .skeleton-img {
            border-radius: 0.75rem;
        }

        .skeleton-badge {
            width: 4rem;
            height: 4rem;
            border-radius: 50%;
        }

        .skeleton-btn {
            height: 3rem;
            border-radius: 0.5rem;
        }
    </style>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-6 overflow-x-auto scrollbar-thin scrollbar-thumb-gray-200 scrollbar-track-transparent" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 min-w-0">
                <li class="inline-flex items-center flex-shrink-0">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-[#F97A00] whitespace-nowrap">Beranda</a>
                </li>
                <li class="flex-shrink-0">
                    <div class="flex items-center">
                        <span class="text-gray-400 mx-2">/</span>
                        <a href="{{ route('books.index') }}" class="text-gray-600 hover:text-[#F97A00] whitespace-nowrap">Koleksi Buku</a>
                    </div>
                </li>
                <li class="flex-shrink min-w-0">
                    <div class="flex items-center min-w-0">
                        <span class="text-gray-400 mx-2">/</span>
                        <span class="text-[#F97A00] font-medium truncate block max-w-[120px] sm:max-w-xs" title="{{ $book->title }}">
                            {{ $book->title }}
                        </span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Loading Skeleton -->
        <div id="loadingSkeleton" class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
            <div class="md:flex">
                <!-- Cover Skeleton -->
                <div class="md:w-1/3 p-8 bg-gradient-to-br from-gray-50 to-gray-100">
                    <div class="relative">
                        <div class="skeleton skeleton-img w-full max-w-sm mx-auto" style="height: 400px;"></div>
                        <div class="absolute -top-3 -right-3 skeleton skeleton-badge"></div>
                    </div>
                </div>

                <!-- Detail Skeleton -->
                <div class="md:w-2/3 p-8">
                    <div class="skeleton w-24 h-8 rounded-full mb-3"></div>
                    <div class="skeleton skeleton-title w-3/4"></div>
                    <div class="skeleton skeleton-text w-1/2 mb-6"></div>

                    <div class="skeleton skeleton-text w-full mb-4" style="height: 60px;"></div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                        <div class="skeleton skeleton-text w-full"></div>
                        <div class="skeleton skeleton-text w-full"></div>
                        <div class="skeleton skeleton-text w-full"></div>
                        <div class="skeleton skeleton-text w-full"></div>
                    </div>

                    <div class="skeleton skeleton-btn w-full mb-4"></div>
                </div>
            </div>

            <!-- Tabs Skeleton -->
            <div class="border-t border-gray-200">
                <div class="px-8 py-4">
                    <div class="flex space-x-8">
                        <div class="skeleton w-24 h-8"></div>
                        <div class="skeleton w-24 h-8"></div>
                    </div>
                </div>
            </div>

            <!-- Content Skeleton -->
            <div class="px-8 py-6">
                <div class="bg-orange-50 rounded-xl p-6">
                    <div class="skeleton skeleton-title w-1/3 mb-4"></div>
                    <div class="skeleton skeleton-text w-full"></div>
                    <div class="skeleton skeleton-text w-full"></div>
                    <div class="skeleton skeleton-text w-3/4"></div>
                </div>
            </div>
        </div>

        <!-- Main Content (initially hidden) -->
        <div id="mainContent" style="display: none;" class="bg-white rounded-2xl shadow-xl overflow-hidden">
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
                            <span
                                class="inline-block bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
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
    $activeBookCount = \App\Models\Borrowing::where('user_id', Auth::id())
        ->whereIn('status', ['booked', 'borrowed'])
        ->count();
    $reachedLimit = Auth::user()->role === 'student' && $activeBookCount >= 2;
@endphp

                                @endif
                            @endauth

                            @if($book->available_copies > 0)
                                <div class="flex items-center text-green-600 mb-4">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="font-medium">Tersedia ({{ $book->available_copies }} dari
                                        {{ $book->total_copies }} buku)</span>
                                    @if($book->isbn)
                                        <button type="button" onclick="openBarcodeModal('{{ $book->isbn }}', '{{ $book->title }}')"
                                            class="ml-3 px-3 py-1 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors">
                                            Lihat Barcode
                                        </button>
                                    @endif
                                </div>
                            @else
                                <div class="flex items-center text-red-500 mb-4">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="font-medium">Sedang Dipinjam Semua</span>
                                    @if($book->isbn)
                                        <button type="button" onclick="openBarcodeModal('{{ $book->isbn }}', '{{ $book->title }}')"
                                            class="ml-3 px-3 py-1 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors">
                                            Lihat Barcode
                                        </button>
                                    @endif
                                </div>
                            @endif

                            <!-- Book Details Grid -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                                <div>
                                    <p class="text-sm text-gray-500 uppercase tracking-wide">Penerbit</p>
                                    <p class="font-semibold text-gray-900 truncate">
                                        {{ $book->publisher ?: 'Tidak tersedia' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 uppercase tracking-wide">ISBN</p>
                                    <p class="font-semibold text-gray-900">{{ $book->isbn ?: 'Tidak tersedia' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 uppercase tracking-wide">Tahun</p>
                                    <p class="font-semibold text-gray-900">{{ $book->publication_year ?: 'Tidak tersedia' }}
                                    </p>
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
            // Hitung jumlah buku yang sedang dipinjam atau dipesan
            $activeBookCount = \App\Models\Borrowing::where('user_id', Auth::id())
                ->whereIn('status', ['booked', 'borrowed'])
                ->count();
            $reachedLimit = Auth::user()->role === 'student' && $activeBookCount >= 2;
        @endphp

        @if($reachedLimit)
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-lg mt-3 mb-3">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm">
                            Anda sudah mencapai batas maksimal peminjaman (2 buku). Kembalikan buku yang dipinjam sebelum meminjam yang baru.
                        </p>
                    </div>
                </div>
            </div>
        @else
            @if(Auth::user()->is_sanctioned)
                <button type="button"
                    class="w-full bg-gray-400 text-white px-6 py-3 rounded-lg cursor-not-allowed opacity-70 font-medium flex items-center justify-center"
                    id="sanctionedBookingBtn">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 512 512">
                        <g>
                            <path d="M164.128,155.406c-0.017-11.098-0.017-20.759,1.346-29.9l-7.987,9.166 c-14.001,16.134-49.379,26.563-79.029,23.301c-29.666-3.262-42.346-18.986-28.345-35.128l105.4-110.292 c2.049-2.15,2.626-5.311,1.456-8.054c-1.163-2.727-3.856-4.5-6.825-4.5h-16.978c-4.968,0-9.719,1.982-13.206,5.52 L28.527,98.174c-18.76,19.638-17.89,30.544-17.89,61.089c0,21.812,0,301.06,0,301.06c0,26.196,32.92,47.824,62.578,51.078 c29.65,3.27,70.272-7.168,84.273-23.302l9.317-10.832c-1.673-5.402-2.676-11.04-2.676-16.945V155.406z"></path>
                            <path d="M493.952,0h-18.375c-5.36,0-10.454,2.324-13.984,6.356l-111.84,128.316c-14,16.134-49.379,26.563-79.02,23.301 c-29.667-3.262-42.346-18.986-28.345-35.128l105.4-110.292c2.041-2.15,2.626-5.311,1.456-8.054c-1.172-2.727-3.856-4.5-6.825-4.5 H325.44c-4.968,0-9.727,1.982-13.206,5.52l-91.432,92.654c-18.76,19.638-17.89,30.544-17.89,61.089c0,21.812,0,301.06,0,301.06 c0,26.196,32.92,47.824,62.569,51.078c29.658,3.27,70.272-7.168,84.272-23.302L487.896,327.64 c8.69-10.103,13.474-22.984,13.474-36.315V7.418C501.37,3.328,498.051,0,493.952,0z"></path>
                        </g>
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
            @elseif($activeBorrowing && Auth::user()->role === 'student')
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
                <div class="flex items-center gap-4">
                    <!-- Container untuk tombol Pinjam dan Keranjang -->
                    <div class="flex-1 bg-gray-50 p-6 rounded-xl border">
                        <div class="flex gap-4">
                            <!-- Form Pinjam -->
                            <form action="{{ route('books.book', $book) }}" method="POST" class="flex-1">
                                @csrf
                                @if(Auth::user()->role === 'teacher')
                                    <button type="button" onclick="openQuantityModal()"
                                        class="w-full bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 transition-colors font-medium flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 512 512">
                                            <g>
                                                <path d="M164.128,155.406c-0.017-11.098-0.017-20.759,1.346-29.9l-7.987,9.166 c-14.001,16.134-49.379,26.563-79.029,23.301c-29.666-3.262-42.346-18.986-28.345-35.128l105.4-110.292 c2.049-2.15,2.626-5.311,1.456-8.054c-1.163-2.727-3.856-4.5-6.825-4.5h-16.978c-4.968,0-9.719,1.982-13.206,5.52 L28.527,98.174c-18.76,19.638-17.89,30.544-17.89,61.089c0,21.812,0,301.06,0,301.06c0,26.196,32.92,47.824,62.578,51.078 c29.65,3.27,70.272-7.168,84.273-23.302l9.317-10.832c-1.673-5.402-2.676-11.04-2.676-16.945V155.406z"></path>
                                                <path d="M493.952,0h-18.375c-5.36,0-10.454,2.324-13.984,6.356l-111.84,128.316c-14,16.134-49.379,26.563-79.02,23.301 c-29.667-3.262-42.346-18.986-28.345-35.128l105.4-110.292c2.041-2.15,2.626-5.311,1.456-8.054c-1.172-2.727-3.856-4.5-6.825-4.5 H325.44c-4.968,0-9.727,1.982-13.206,5.52l-91.432,92.654c-18.76,19.638-17.89,30.544-17.89,61.089c0,21.812,0,301.06,0,301.06 c0,26.196,32.92,47.824,62.569,51.078c29.658,3.27,70.272-7.168,84.272-23.302L487.896,327.64 c8.69-10.103,13.474-22.984,13.474-36.315V7.418C501.37,3.328,498.051,0,493.952,0z"></path>
                                            </g>
                                        </svg>
                                        Pinjam Sekarang
                                    </button>
                                @else
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit"
                                        class="w-full bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 transition-colors font-medium flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 512 512">
                                            <g>
                                                <path d="M164.128,155.406c-0.017-11.098-0.017-20.759,1.346-29.9l-7.987,9.166 c-14.001,16.134-49.379,26.563-79.029,23.301c-29.666-3.262-42.346-18.986-28.345-35.128l105.4-110.292 c2.049-2.15,2.626-5.311,1.456-8.054c-1.163-2.727-3.856-4.5-6.825-4.5h-16.978c-4.968,0-9.719,1.982-13.206,5.52 L28.527,98.174c-18.76,19.638-17.89,30.544-17.89,61.089c0,21.812,0,301.06,0,301.06c0,26.196,32.92,47.824,62.578,51.078 c29.65,3.27,70.272-7.168,84.273-23.302l9.317-10.832c-1.673-5.402-2.676-11.04-2.676-16.945V155.406z"></path>
                                                <path d="M493.952,0h-18.375c-5.36,0-10.454,2.324-13.984,6.356l-111.84,128.316c-14,16.134-49.379,26.563-79.02,23.301 c-29.667-3.262-42.346-18.986-28.345-35.128l105.4-110.292c2.041-2.15,2.626-5.311,1.456-8.054c-1.172-2.727-3.856-4.5-6.825-4.5 H325.44c-4.968,0-9.727,1.982-13.206,5.52l-91.432,92.654c-18.76,19.638-17.89,30.544-17.89,61.089c0,21.812,0,301.06,0,301.06 c0,26.196,32.92,47.824,62.569,51.078c29.658,3.27,70.272-7.168,84.272-23.302L487.896,327.64 c8.69-10.103,13.474-22.984,13.474-36.315V7.418C501.37,3.328,498.051,0,493.952,0z"></path>
                                            </g>
                                        </svg>
                                        Pinjam Sekarang
                                    </button>
                                @endif
                            </form>

                            <!-- Tombol Keranjang -->
                            @php
    // Cek apakah buku sudah ada di keranjang user (untuk user login)
    $inCart = false;
    if(Auth::check()) {
        $inCart = \App\Models\Cart::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->exists(); // Hapus where('status', 'pending')
    }
@endphp
                            
                            @if(Auth::user()->role === 'teacher')
                                <button type="button" onclick="openCartQuantityModal()"
                                    class="flex-1 bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition-colors font-medium flex items-center justify-center
                                    {{ $inCart ? 'opacity-60 cursor-not-allowed bg-green-300 hover:bg-green-300' : '' }}"
                                    {{ $inCart ? 'disabled' : '' }}>
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    {{ $inCart ? 'Telah dimasukkan Keranjang' : 'Masukkan Keranjang' }}
                                </button>
                            @else
                                <form action="{{ route('cart.add', $book) }}" method="POST" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit"
                                        class="w-full bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition-colors font-medium flex items-center justify-center
                                        {{ $inCart ? 'opacity-60 cursor-not-allowed bg-green-300 hover:bg-green-300' : '' }}"
                                        {{ $inCart ? 'disabled' : '' }}>
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        {{ $inCart ? 'Telah dimasukkan Keranjang' : 'Masukkan Keranjang' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                        
                        @if(Auth::user()->role === 'student')
                            <p class="text-sm text-gray-500 text-center mt-3">
                                Maksimal 1 buku per peminjaman untuk siswa
                            </p>
                        @endif
                    </div>

                    <!-- Wishlist Button -->
                    <button
                        class="wishlist-btn h-[52px] w-[52px] flex items-center justify-center border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                        data-book-id="{{ $book->id }}"
                        title="{{ Auth::user() && Auth::user()->wishlists()->where('book_id', $book->id)->exists() ? 'Hapus dari Wishlist' : 'Tambah ke Wishlist' }}">
                        <svg class="w-6 h-6 {{ Auth::user() && Auth::user()->wishlists()->where('book_id', $book->id)->exists() ? 'text-red-500' : 'text-gray-400' }}"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            @else
                <div class="flex items-center gap-4">
                    <div class="flex-1">
                        <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-lg">
                            Semua buku sedang dipinjam. Tidak bisa booking saat ini.
                        </div>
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
                    </div>
                    <!-- Wishlist Button -->
                    <button
                        class="wishlist-btn h-[52px] w-[52px] flex items-center justify-center border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                        data-book-id="{{ $book->id }}"
                        title="{{ Auth::user() && Auth::user()->wishlists()->where('book_id', $book->id)->exists() ? 'Hapus dari Wishlist' : 'Tambah ke Wishlist' }}">
                        <svg class="w-6 h-6 {{ Auth::user() && Auth::user()->wishlists()->where('book_id', $book->id)->exists() ? 'text-red-500' : 'text-gray-400' }}"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            @endif
        @endif
    @else
        <div class="flex items-center gap-4">
            <a href="{{ route('login') }}"
                class="flex-1 inline-flex items-center justify-center bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                Login untuk Meminjam
            </a>
            <!-- Wishlist Button untuk Guest -->
            <button
                class="wishlist-btn h-[52px] w-[52px] flex items-center justify-center border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                data-book-id="{{ $book->id }}" title="Login untuk menambah ke Wishlist">
                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                        clip-rule="evenodd" />
                </svg>
            </button>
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
                                    <svg class="w-16 h-16 text-red-400 mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" stroke-width="2" stroke="currentColor"
                                            fill="#fee2e2" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01" />
                                    </svg>
                                    <h2 class="text-xl font-bold text-red-600 mb-2">Akun Disanksi</h2>
                                    <p class="text-gray-700 mb-4">Akun anda sedang disanksi karena keterlambatan
                                        pengembalian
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
                                <svg class="w-6 h-6 mr-2 text-orange-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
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
                                        <span
                                            class="font-semibold text-gray-900 w-[70%] text-right">{{ $book->title }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Penulis</span>
                                        <span
                                            class="font-semibold text-gray-900 w-[70%] text-right">{{ $book->author }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Penerbit</span>
                                        <span
                                            class="font-semibold text-gray-900 w-[70%] text-right">{{ $book->publisher }}</span>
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
                        <div class="bg-orange-50 rounded-xl p-4 sm:p-6">
                            <h3 class="text-lg sm:text-xl font-bold mb-4 sm:mb-6 text-gray-900 flex flex-col sm:flex-row sm:items-center">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 text-orange-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                        </path>
                                    </svg>
                                    Rating & Ulasan
                                    <span class="ml-2 text-base sm:text-lg">{{ number_format($book->reviews->avg('rating'), 1) ?: '0.0' }}</span>
                                    <div class="flex ml-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 sm:w-5 sm:h-5 {{ $i <= ($book->reviews->avg('rating') ?: 0) ? 'text-yellow-400' : 'text-gray-300' }} fill-current"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="ml-2 text-xs sm:text-sm text-gray-500">({{ $book->reviews->count() }})</span>
                                </span>
                            </h3>
                    
                            <!-- Rating Distribution -->
                            @if($book->reviews->count() > 0)
                                <div class="mb-6 sm:mb-8">
                                    <h4 class="font-semibold text-gray-900 mb-2 sm:mb-4 text-sm sm:text-base">Distribusi Rating</h4>
                                    @for($i = 5; $i >= 1; $i--)
                                        @php
                                            $count = $book->reviews->where('rating', $i)->count();
                                            $percentage = $book->reviews->count() > 0 ? ($count / $book->reviews->count()) * 100 : 0;
                                        @endphp
                                        <div class="flex flex-col xs:flex-row sm:flex-row items-center mb-2 gap-1 sm:gap-2 w-full">
                                            <span class="w-20 sm:w-12 text-xs sm:text-sm text-gray-600 flex-shrink-0">{{ $i }} bintang</span>
                                            <div class="flex-1 mx-0 sm:mx-4 bg-gray-200 rounded-full h-2 overflow-hidden">
                                                <div class="bg-orange-500 h-2 rounded-full transition-all duration-500"
                                                    style="width: {{ $percentage }}%"></div>
                                            </div>
                                            <span class="w-20 sm:w-16 text-xs sm:text-sm text-gray-600 text-right flex-shrink-0">
                                                {{ $count }} ({{ number_format($percentage, 0) }}%)
                                            </span>
                                        </div>
                                    @endfor
                                </div>
                            @endif
                    
                            @auth
                                @if($userCanReview)
                                    @if($userReview)
    <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-white rounded-lg border border-orange-200">
        <p class="mb-1 sm:mb-2 font-medium text-gray-900 text-sm sm:text-base">Ulasan Anda:</p>
        <div class="flex items-center mb-1 sm:mb-2">
            @for($i = 1; $i <= 5; $i++)
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 {{ $i <= $userReview->rating ? 'text-yellow-400' : 'text-gray-300' }} fill-current" viewBox="0 0 20 20">
                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                </svg>
            @endfor
        </div>
        <p class="text-gray-700 mb-2 sm:mb-3 text-xs sm:text-sm">{{ $userReview->review }}</p>
        <form action="{{ route('reviews.destroy', $userReview) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-600 hover:text-red-700 text-xs sm:text-sm font-medium flex items-center" onclick="return confirm('Yakin ingin menghapus ulasan ini?')">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Hapus Ulasan
            </button>
        </form>
    </div>
                                    @else
                                        <!-- Form Review -->
                                        <div class="mb-6 sm:mb-8 p-4 sm:p-6 bg-white rounded-lg border border-orange-200">
                                            <h4 class="font-semibold text-gray-900 mb-2 sm:mb-4 text-sm sm:text-base">Tulis Ulasan Anda</h4>
                                            <form action="{{ route('reviews.store', $book) }}" method="POST" class="space-y-3 sm:space-y-4">
                                                @csrf
                                                <div>
                                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">Rating</label>
                                                    <div class="flex space-x-1 mb-1 sm:mb-2">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <button type="button"
                                                                class="rating-star w-7 h-7 sm:w-8 sm:h-8 text-gray-300 hover:text-yellow-400 focus:outline-none"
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
                                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">Ulasan Anda</label>
                                                    <textarea name="review" rows="4"
                                                        class="w-full border border-gray-300 rounded-lg p-2 sm:p-3 text-xs sm:text-sm text-gray-700 focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                                        placeholder="Bagikan pendapat Anda tentang buku ini..." required></textarea>
                                                    <p class="text-xs text-gray-500 mt-1">Minimum 10 karakter</p>
                                                </div>
                    
                                                <button type="submit"
                                                    class="bg-orange-500 text-white px-4 py-2 sm:px-6 sm:py-2 rounded-lg hover:bg-orange-600 transition-colors font-medium flex items-center text-xs sm:text-base">
                                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 transform rotate-135" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                                    </svg>
                                                    Kirim Ulasan
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @else
                                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-3 sm:px-4 py-2 sm:py-3 rounded-lg mb-4 sm:mb-6 text-xs sm:text-sm">
                                        <p>Anda harus meminjam dan mengembalikan buku ini terlebih dahulu untuk memberikan ulasan.
                                        </p>
                                    </div>
                                @endif
                            @endauth
                    
                            <!-- Reviews List -->
                            <div class="space-y-4 sm:space-y-6">
                                @forelse($book->reviews as $review)
                                    <div class="bg-white p-3 sm:p-6 rounded-lg border border-gray-200">
                                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between mb-2 sm:mb-3 gap-2 sm:gap-0">
                                            <div class="flex items-center">
                                                @if($review->user->profile_photo)
                                                    <img src="{{ asset('storage/' . $review->user->profile_photo) }}"
                                                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover mr-2 sm:mr-3"
                                                        alt="Foto {{ $review->user->name }}">
                                                @else
                                                    <div
                                                        class="w-8 h-8 sm:w-10 sm:h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-semibold mr-2 sm:mr-3">
                                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="flex flex-col sm:flex-row sm:items-center gap-0.5 sm:gap-2">
                                                        <span
                                                            class="font-semibold text-gray-900 text-xs sm:text-base">{{ $review->user->name }}</span>
                                                        @if($review->user->role === 'student')
                                                            <span class="text-xs sm:text-sm text-gray-500">
                                                                {{ $review->user->class }} {{ $review->user->major }}
                                                            </span>
                                                        @elseif($review->user->role === 'teacher')
                                                            <span class="text-xs sm:text-sm text-gray-500">Guru</span>
                                                        @endif
                                                    </div>
                                                    <div class="flex items-center mt-0.5 sm:mt-1">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }} fill-current"
                                                                viewBox="0 0 20 20">
                                                                <path
                                                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                                            </svg>
                                                        @endfor
                                                        <span class="text-[10px] sm:text-xs text-gray-500 ml-1 sm:ml-2">
                                                            {{ $review->created_at->format('d M Y') }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            @if(Auth::id() === $review->user_id)
                                                <div class="flex items-center mt-2 sm:mt-0">
                                                    <form action="{{ route('reviews.destroy', $review) }}" method="POST"
                                                        class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-gray-400 hover:text-red-500 transition-colors"
                                                            onclick="return confirm('Yakin ingin menghapus ulasan ini?')">
                                                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                        <p class="text-gray-700 leading-relaxed text-xs sm:text-base break-words">{{ $review->review }}</p>
                                    </div>
                                @empty
                                    <div class="text-center py-6 sm:py-8">
                                        <svg class="w-12 h-12 sm:w-16 sm:h-16 text-gray-300 mx-auto mb-3 sm:mb-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                            </path>
                                        </svg>
                                        <p class="text-gray-500 text-base sm:text-lg">Belum ada ulasan untuk buku ini</p>
                                        <p class="text-gray-400 text-xs sm:text-sm mt-1 sm:mt-2">Jadilah yang pertama memberikan ulasan!</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                        <!-- Modal untuk Teacher - Pilih Quantity -->
                        <div id="quantityModal"
                            class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
                            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
                                <div class="p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <h3 class="text-lg font-bold text-gray-800">Pilih Jumlah Buku</h3>
                                        <button type="button" onclick="closeQuantityModal()" class="text-gray-400 hover:text-gray-600">
                                            <i class="fas fa-times text-xl"></i>
                                        </button>
                                    </div>
                                    <form id="quantityForm" method="POST" action="{{ route('books.book', $book) }}">
                                        @csrf
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Buku</label>
                                            <p class="text-gray-800 font-semibold">{{ $book->title }}</p>
                                            <p class="text-sm text-gray-500">Tersedia: {{ $book->available_copies }} buku</p>
                                        </div>
                                        <div class="mb-4">
                                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                                            <input type="number" name="quantity" id="quantity"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                                                placeholder="1" min="1" max="{{ $book->available_copies }}" value="1" required>
                                        </div>
                                        <div class="flex justify-end space-x-3">
                                            <button type="button" onclick="closeQuantityModal()"
                                                class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                                                Batal
                                            </button>
                                            <button type="submit"
                                                class="px-4 py-2 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:from-orange-600 hover:to-orange-700 transition-all duration-200">
                                                <i class="fas fa-book-reader mr-1"></i>
                                                Pinjam Sekarang
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
            <div id="barcodeModal"
                class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
                <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 sm:mx-6 md:mx-0">
                    <div class="p-4 sm:p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Barcode Buku</h3>
                            <button type="button" onclick="closeBarcodeModal()" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>

                        <div class="text-center">
                            <h4 id="barcodeTitle" class="font-semibold text-gray-700 mb-4 text-base sm:text-lg"></h4>
                            <div class="flex justify-center">
                                <svg id="barcodeSvg" class="max-w-full h-auto border border-gray-300 p-2 sm:p-4 rounded-lg"
                                    style="width:100%;max-width:320px;"></svg>
                            </div>
                            <p id="barcodeIsbn" class="text-xs sm:text-sm text-gray-500 mt-2 break-all"></p>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="button" onclick="closeBarcodeModal()"
                                class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors text-sm sm:text-base">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let activeToast = null;
        document.addEventListener('DOMContentLoaded', function () {
            // Show skeleton initially
            const loadingSkeleton = document.getElementById('loadingSkeleton');
            const mainContent = document.getElementById('mainContent');

            // Simulate loading (adjust timing as needed)
            // In production, remove this and show content when data is loaded
            setTimeout(() => {
                if (loadingSkeleton && mainContent) {
                    loadingSkeleton.style.display = 'none';
                    mainContent.style.display = 'block';
                }
            }, 800); // Adjust delay as needed

            // Tab functionality
            initializeTabs();
            // Rating functionality
            initializeRating();
            // Wishlist button functionality
            initializeWishlist();
        });


                // Untuk guest: update icon love sesuai localStorage saat halaman dimuat
    if (!window.Laravel || !window.Laravel.isLoggedIn) {
        const btn = document.querySelector('.wishlist-btn[data-book-id]');
        if (btn) {
            const bookId = btn.dataset.bookId;
            let guestWishlist = JSON.parse(localStorage.getItem('guest_wishlist') || '[]');
            const heartIcon = btn.querySelector('svg');
            if (guestWishlist.includes(bookId)) {
                heartIcon.classList.remove('text-gray-400');
                heartIcon.classList.add('text-red-500');
                btn.title = 'Hapus dari Wishlist';
            } else {
                heartIcon.classList.remove('text-red-500');
                heartIcon.classList.add('text-gray-400');
                btn.title = 'Tambah ke Wishlist';
            }
        }
    }

        // Update badge count di sidebar
    function updateGuestWishlistCount() {
        const badge = document.getElementById('guest-wishlist-count');
        let guestWishlist = JSON.parse(localStorage.getItem('guest_wishlist') || '[]');
        if (badge) {
            if (guestWishlist.length > 0) {
                badge.textContent = guestWishlist.length;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
    }

    // Tampilkan wishlist count saat sidebar dibuka
    updateGuestWishlistCount();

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
                button.addEventListener('click', function (e) {
                    // Cek apakah user login
                    if (!window.Laravel || !window.Laravel.isLoggedIn) {
                        // Untuk guest, handle dengan localStorage
                        const bookId = button.dataset.bookId;
                        let guestWishlist = JSON.parse(localStorage.getItem('guest_wishlist') || '[]');
                        const idx = guestWishlist.indexOf(bookId);
                        const heartIcon = button.querySelector('svg');
                        if (idx === -1) {
                            guestWishlist.push(bookId);
                            heartIcon.classList.remove('text-gray-400');
                            heartIcon.classList.add('text-red-500');
                            button.title = 'Hapus dari Wishlist';
                            showToast('Buku ditambahkan ke wishlist');
                        } else {
                            guestWishlist.splice(idx, 1);
                            heartIcon.classList.remove('text-red-500');
                            heartIcon.classList.add('text-gray-400');
                            button.title = 'Tambah ke Wishlist';
                            showToast('Buku dihapus dari wishlist', 'error');
                        }
                        localStorage.setItem('guest_wishlist', JSON.stringify(guestWishlist));
                        updateGuestWishlistCount && updateGuestWishlistCount();
                        return;
                    }
        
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
                .then(response => {
    console.log('Response status:', response.status); // Debug: cek status HTTP
    return response.json();
})
.then(data => {
    console.log('Server response data:', data); // Debug: lihat isi respons
    // Jika berhasil tambah ke wishlist (dan sebelumnya belum ada), redirect ke halaman wishlist
    if (data.status === 'added' && !wasAdded) {
        window.location.href = '/wishlists';
    } else if (data.status === 'removed' && wasAdded) {
        showToast('Buku dihapus dari wishlist');
    } else if (data.status === 'added' && wasAdded) {
        // Revert jika gagal menambah (duplikat)
        heartIcon.classList.remove('text-red-500');
        heartIcon.classList.add('text-gray-400');
        btn.title = 'Tambah ke Wishlist';
        showToast('Gagal menambahkan ke wishlist', 'error');
    } else if (data.status === 'removed' && !wasAdded) {
        // Revert jika gagal menghapus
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
            // Hapus toast lama jika masih ada
            if (activeToast && activeToast.parentNode) {
                activeToast.parentNode.removeChild(activeToast);
                activeToast = null;
            }
        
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
                    if (activeToast === toast) {
                        activeToast = null;
                    }
                }, 300);
            }, 3000);
        
            activeToast = toast;
            return toast;
        }
        function openCartQuantityModal() {
    // Update form action untuk cart
    document.getElementById('quantityForm').action = "{{ route('cart.add', $book) }}";
    // Update judul modal
    document.querySelector('#quantityModal h3').textContent = 'Pilih Jumlah Buku untuk Keranjang';
    // Update tombol submit
    const submitBtn = document.querySelector('#quantityModal button[type="submit"]');
    submitBtn.innerHTML = `
        <i class="fas fa-cart-plus mr-1"></i>
        Tambah ke Keranjang
    `;
    submitBtn.className = 'px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-200';
    
    document.getElementById('quantityModal').classList.remove('hidden');
}
        function openQuantityModal() {
    // Update form action untuk booking
    document.getElementById('quantityForm').action = "{{ route('books.book', $book) }}";
    // Update judul modal
    document.querySelector('#quantityModal h3').textContent = 'Pilih Jumlah Buku';
    // Update tombol submit
    const submitBtn = document.querySelector('#quantityModal button[type="submit"]');
    submitBtn.innerHTML = `
        <i class="fas fa-book-reader mr-1"></i>
        Pinjam Sekarang
    `;
    submitBtn.className = 'px-4 py-2 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:from-orange-600 hover:to-orange-700 transition-all duration-200';
    
    document.getElementById('quantityModal').classList.remove('hidden');
}

        function closeQuantityModal() {
            document.getElementById('quantityModal').classList.add('hidden');
            document.getElementById('quantityForm').reset();
        }

        // Close modal on outside click
        document.getElementById('quantityModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeQuantityModal();
            }
        });
        function openBarcodeModal(isbn, title) {
            document.getElementById('barcodeTitle').textContent = title;
            document.getElementById('barcodeIsbn').textContent = 'ISBN: ' + isbn;

            // Generate barcode
            JsBarcode("#barcodeSvg", isbn, {
                format: "CODE128",
                width: 2,
                height: 60,
                displayValue: true,
                fontSize: 14,
                margin: 10
            });

            document.getElementById('barcodeModal').classList.remove('hidden');
        }

        function closeBarcodeModal() {
            document.getElementById('barcodeModal').classList.add('hidden');
        }

        // Close modal on outside click
        document.getElementById('barcodeModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeBarcodeModal();
            }
        });
    </script>
            <script>
    window.Laravel = {
        isLoggedIn: @auth true @else false @endauth,
        user: @auth {!! Auth::user() ? Auth::user()->toJson() : 'null' !!} @else null @endauth
    };
</script>
@endsection