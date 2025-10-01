@extends('layouts.app')

@section('content')
    {{-- Custom CSS untuk styling tambahan --}}
 <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    <style>
        .body{
            overflow:scroll;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(249, 122, 0, 0.3);
        }
        .custom-button {
    background-image: linear-gradient(to right, #f97316, #ea580c); /* Gradient dari orange-500 ke orange-600 */
    color: white;
    padding: 0.5rem 1rem; /* px-4 dan py-2 */
    border-radius: 0.5rem; /* rounded-lg */
    font-weight: 600; /* font-semibold */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* shadow-lg */
    text-decoration: none; /* Menghilangkan underline */
    display: inline-block;
    transition: all 0.3s ease; /* transition-all duration-300 */
  }
  .custom-button2 {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(to right, #f97316, #f97316); /* from-orange-500 to-orange-600 */
    color: white;
    padding: 0.75rem 2rem; /* px-8 py-3 */
    border-radius: 1rem; /* rounded-xl */
    font-weight: 600; /* font-semibold */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* shadow-lg */
    transition: all 0.3s ease; /* transition-all duration-300 */
  }

  .custom-button2:hover {
    background: linear-gradient(to right, #f97316, #e65c00); /* hover:from-orange-600 hover:to-orange-700 */
  }

  .custom-judul {
    width: 0.25rem; /* w-1 */
    height: 2rem; /* h-8 */
    background: linear-gradient(to bottom, #f97316, #ea580c); /* bg-gradient-to-b from-orange-500 to-orange-600 */
    border-radius: 9999px; /* rounded-full */
    margin-right: 1rem; /* mr-4 */
  }
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .pulse-orange {
            animation: pulse-orange 2s infinite;
        }
        @keyframes pulse-orange {
            0%, 100% { box-shadow: 0 0 0 0 rgba(249, 122, 0, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(249, 122, 0, 0); }
        }
        .swiper-button-next, .swiper-button-prev {
            color: #F97A00 !important;
            background: rgba(255, 255, 255, 0.9);
            width: 44px !important;
            height: 44px !important;
            border-radius: 50%;
            box-shadow: 0 4px 15px rgba(249, 122, 0, 0.2);
        }
        .swiper-button-next:after, .swiper-button-prev:after {
            font-size: 18px !important;
        }
        .swiper-pagination-bullet {
            background: #F97A00 !important;
            opacity: 0.3;
        }
        .swiper-pagination-bullet-active {
            opacity: 1 !important;
            transform: scale(1.2);
        }
        .book-card {
            background: linear-gradient(145deg, #ffffff 0%, #fafafa 100%);
            border-left: 4px solid #F97A00;
        }
        .status-badge {
            background: linear-gradient(45deg, #F97A00, #FF8F1A);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>

    {{-- Header Section dengan Gradient Background --}}
    <div class="gradient-bg rounded-2xl p-8 mb-8 relative overflow-hidden">
        {{-- Decorative Elements --}}
        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full -ml-12 -mb-12"></div>
        
        <div class="relative z-10">
            <h1 class="text-4xl font-bold mb-6 text-white">
                Dashboard Perpustakaan
            </h1>

            <div class="glass-effect rounded-xl flex items-center justify-between overflow-hidden">
                {{-- Left side with profile --}}
                <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 relative">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                                 alt="Foto Profil" 
                                 class="w-16 h-16 rounded-full object-cover border-4 border-white shadow-lg pulse-orange">
                        @else
                            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center text-white shadow-lg pulse-orange">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="ml-6">
                        <div class="text-2xl font-bold text-gray-800 mb-1 gap-2 flex">
                            <span class="material-symbols-outlined">waving_hand</span>
                            <h2>Selamat datang, {{ Auth::user()->name }}!</h2>
                        </div>
                        @if(Auth::user()->role === 'student')
                            <div class="text-orange-600 font-semibold flex items-center">
                                {{ Auth::user()->class ?? 'Kelas tidak tersedia' }} - {{ Auth::user()->major ?? 'Jurusan tidak tersedia' }}
                            </div>
                        @elseif(Auth::user()->role === 'teacher')
                            <div class="text-orange-600 font-semibold flex items-center">
                                Guru
                            </div>
                        @endif
                    </div>
                </div>
    </div>

                {{-- Right side with illustration --}}
   <div class="h-full flex items-end pt-4">
                <img src="{{ asset('storage/images/bg.png') }}" 
                     alt="Welcome Illustration" 
                     class="h-48 w-auto object-contain"
                    > <!-- Added negative margin to stick to bottom -->
            </div>
            </div>
        </div>
    </div>

    {{-- SwiperJS CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

    {{-- Popular Books Section --}}
    <div class="mb-12">
        <div class="flex items-center mb-6">
            <div class="custom-judul"></div>
            <span class="material-symbols-outlined text-2xl text-red-500 mr-2">whatshot</span>
            <h2 class="text-2xl font-bold text-gray-800">Buku Terpopuler Minggu Ini</h2>
        </div>
        
        @if ($popularBooks->isEmpty())
            <div class="glass-effect rounded-xl p-12 text-center">
                <div class="text-6xl mb-4">📚</div>
                <p class="text-gray-600 text-lg">Tidak ada buku populer saat ini.</p>
            </div>
        @else
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @foreach ($popularBooks as $book)
                        <div class="swiper-slide">
                            <div class="book-card rounded-xl shadow-lg overflowv h-48 card-hover">
                                <div class="flex h-full">
                                    <div class="w-36 h-full flex-shrink-0 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center relative overflow-hidden rounded-l-xl">
                                        {{-- Cover Image --}}
                                        @if($book->cover_image)
                                            <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                                 alt="{{ $book->title }}" 
                                                 class="object-cover h-full w-full">
                                        @else
                                            <div class="text-center text-gray-400">
                                                <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                                <span class="text-sm">No Cover</span>
                                            </div>
                                        @endif
                                        <div class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full font-bold">
                                            HOT
                                        </div>
                                    </div>
                                    <div class="p-6 flex flex-col justify-between flex-1">
                                        <div>
                                            <h3 class="text-xl font-bold mb-2 text-gray-800 truncate w-[350px]">{{ $book->title }}</h3>
                                            <p class="text-gray-600 mb-1 flex items-center">
    <svg class="w-4 h-4 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
    </svg>
    <span class="truncate w-[200px]">{{ $book->author }}</span>
</p>

                                            <p class="text-gray-600 mb-3 flex items-center">
                                                <svg class="w-4 h-4 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                                </svg>
                                                {{ $book->category }}
                                            </p>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center text-yellow-500 font-semibold">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                                </svg>
                                                {{ $book->borrowings_count }} peminjaman
                                            </div>
                                            <a href="{{ route('books.show', $book) }}" 
                                               class="custom-button">
                                                Detail →
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                {{-- Swiper navigation --}}
                <div class="swiper-container">
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
                </div>
            </div>
        @endif
    </div>

    {{-- Recommended Books Section --}}
    <div class="mb-12">
        <div class="flex items-center mb-6">
            <div class="custom-judul"></div>
            <span class="material-symbols-outlined text-green-500">editor_choice</span>
            <h2 class="ml-2 text-2xl font-bold text-gray-800"> Rekomendasi Buku</h2>
        </div>
        
        @if ($recommendedBooks->isEmpty())
            <div class="glass-effect rounded-xl p-12 text-center">
                <div class="text-6xl mb-4">🎯</div>
                <p class="text-gray-600 text-lg">Tidak ada rekomendasi saat ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($recommendedBooks as $book)
                    <div class="book-card rounded-xl shadow-lg overflow-hidden h-48 card-hover floating-animation">
                        <div class="flex h-full">
                            <div class="w-32 h-full flex-shrink-0 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center relative">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                         alt="{{ $book->title }}" 
                                         class="object-cover h-full w-full">
                                @else
                                    <div class="text-center text-gray-400">
                                        <svg class="w-10 h-10 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <span class="text-xs">No Cover</span>
                                    </div>
                                @endif
                                <div class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full font-bold">
                                    REC
                                </div>
                            </div>
                            <div class="p-4 flex flex-col justify-between flex-1">
                                <div>
                                    <h3 class="text-lg font-bold mb-1 text-gray-800 truncate w-[200px]">{{ $book->title }}</h3>
                                        <p class="text-gray-600 text-sm mb-1 flex items-center">
    <svg class="w-3 h-3 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
    </svg>
    <span class="truncate w-[150px]">{{ $book->author }}</span>
</p>
                                    <p class="text-sm text-gray-600 mb-2 flex items-center">
                                        <svg class="w-3 h-3 mr-1 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                        {{ $book->category }}
                                    </p>
                                </div>
                                <a href="{{ route('books.show', $book) }}" 
                                   class="custom-button text-center">
                                    Lihat Detail →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Borrow History Section --}}
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <div class="custom-judul"></div>
                <span class="material-symbols-outlined mr-2 text-yellow-500">history</span>
                <h2 class="text-2xl font-bold text-gray-800">Riwayat Peminjaman</h2>
            </div>
        </div>
        
        @if($borrowHistory->isEmpty())
            <div class="glass-effect rounded-xl p-12 text-center">
                <div class="text-6xl mb-4">📋</div>
                <p class="text-gray-600 text-lg">Belum ada riwayat peminjaman.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                @foreach($borrowHistory->take(3) as $borrow)
                    <div class="bg-white rounded-xl shadow-lg p-6 card-hover border-l-4 border-orange-500">
                        <div class="flex items-start mb-4">
                            <div class="flex-shrink-0 w-14 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg overflow-hidden flex items-center justify-center">
                                @if($borrow->book && $borrow->book->cover_image)
                                    <img src="{{ asset('storage/' . $borrow->book->cover_image) }}" 
                                         alt="{{ $borrow->book->title }}" 
                                         class="object-cover w-full h-full">
                                @else
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                @endif
                            </div>
                            <div class="ml-4 flex-1">
                                <div class="font-bold text-gray-800 mb-1 truncate w-[240px]">{{ $borrow->book->title ?? 'Judul tidak tersedia' }}</div>
                                <div class="text-sm text-gray-600 truncate w-[200px]">{{ $borrow->book->author ?? 'Penulis tidak tersedia' }}</div>
                            </div>
                        </div>
                        
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center text-sm text-gray-700">
                                <svg class="w-4 h-4 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8a4 4 0 100-8 4 4 0 000 8zm6-32H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2z" />
                                </svg>
                                <span class="font-medium">Dipinjam:</span>
                                <span class="ml-1">{{ $borrow->borrowed_at ? \Carbon\Carbon::parse($borrow->borrowed_at)->format('d M Y') : '-' }}</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-700">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="font-medium">Dikembalikan:</span>
                                <span class="ml-1">{{ $borrow->returned_at ? \Carbon\Carbon::parse($borrow->returned_at)->format('d M Y') : 'Belum dikembalikan' }}</span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="status-badge px-3 py-1 rounded-full text-xs">
                                {{ ucfirst($borrow->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-right items-end mr-0">
                <a href="{{ route('user.borrow-history') }}" 
                   class="custom-button2">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Lihat Semua Riwayat
                </a>
            </div>
            
        @endif
    </div>

    {{-- SwiperJS JS --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new Swiper('.mySwiper', {
                slidesPerView: 1,
                spaceBetween: 24,
                loop: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    640: { slidesPerView: 1 },
                    768: { slidesPerView: 2 },
                    1024: { slidesPerView: 2 }
                }
            });
        });
    </script>
@endsection