@extends('layouts.app')

@section('content')
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        .swiper-button-next,
        .swiper-button-prev {
            background: white !important;
            width: 40px !important;
            height: 40px !important;
            border-radius: 50% !important;
            border: 1px solid #e5e7eb !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 16px !important;
            color: #f97316 !important;
            font-weight: bold !important;
        }

        .swiper-pagination-bullet {
            background: #f97316 !important;
            opacity: 0.3 !important;
            width: 8px !important;
            height: 8px !important;
            border-radius: 9999px !important;
            transition: all 0.3s;
            margin: 0 3px !important;
        }

        .swiper-pagination-bullet-active {
            opacity: 1 !important;
            width: 28px !important;
            /* lebih panjang, tapi tetap kurus */
            height: 8px !important;
            /* lebih tipis */
            border-radius: 9999px !important;
            background: #f97316 !important;
        }

        .hidden-important {
            display: none !important;
        }
        .swiper.mySwiper {
    position: relative;
    padding-bottom: 40px; /* ruang untuk dots */
}
.swiper-pagination {
    position: absolute !important;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100% !important;
    margin: 0 auto !important;
    z-index: 10;
    text-align: center;
}
    </style>

    {{-- Header Section --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 md:p-8 mb-8 shadow-sm">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4 w-full lg:w-auto">
                <div class="flex-shrink-0">
                    @if(Auth::user()->profile_photo)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto Profil"
                            class="w-16 h-16 md:w-20 md:h-20 rounded-full object-cover border-4 border-orange-100">
                    @else
                        <div
                            class="w-16 h-16 md:w-20 md:h-20 rounded-full bg-orange-500 flex items-center justify-center text-white border-4 border-orange-100">
                            <span class="material-symbols-outlined text-3xl md:text-4xl">person</span>
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="inline-block align-middle" style="width:28px;height:28px;">
                            <svg fill="#F97316" width="28" height="28" viewBox="0 0 281.983 281.983" xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <g>
                                        <path d="M173.031,29.851c-58.7-7.3-140.1,2.5-165.4,65.9c-10.6,26.4-12.9,63.9,11.2,84.9c28.3,24.6,65.6,19.7,100.6,21.1l0,0 
                                            c0.8,16.101,5.6,33.2,10.5,48.2c1.7,5.3,7.9,5.5,11,1.4c6.201-8.2,8.9-18.801,11.5-28.601c1.3-5,4.899-12.8,4.6-18.7 
                                            c0.7,0,1.3,0,2.101-0.3c47-17.3,114.199-0.399,122.199-66.5C289.031,74.351,227.132,36.55,173.031,29.851z 
                                            M263.531,157.45c-14.7,33.2-78.5,23-107.7,34.1c-3.1,1.2-4.3,4-4.199,6.601c-7.301,1.3-8.101,10.399-9.601,16.5
                                            c-1.4,5.5-2.7,11.3-4.6,16.899c-3.2-12.8-5.9-25.8-11.1-37.6c-1.2-2.7-4.5-2.2-6.1-0.3c-20.3-4.7-40-5-60.6-7.9
                                            c-61.1-8.399-52.1-75.7-23.7-109.8c32.5-39,98.5-40.1,144.201-32.4C232.031,52.351,289.632,98.45,263.531,157.45z"/>
                                        <path d="M90.331,91.25c-1.6-4.3-7.4-5.6-10-1.3c-5,8.3-3.6,21.5-4.1,30.8c-0.3,5.1-0.7,10.6-1,16.1
                                            c-5.1,0.8-10.1,1.2-15.3,1.6c0-4.1-0.1-8.2-0.1-12.3c0-6.7,0.3-13.5,0.6-20.2c0.1-2.9,0.4-5.8,0.9-8.7c0.8-4.3,1.8-3.1-0.9-1.8
                                            c3.4-1.7,3.6-7.6,0-9.3c-21.3-9.6-12.4,67.3-11.7,77c0.5,7,10.5,7,10.8,0c0.3-5.101,0.3-10.101,0.3-15.2
                                            c5,0.3,10.1,0.4,15.2,0.2c0.2,5.5,0.9,10.8,2.5,15.7c0.6,1.899,2.2,3.899,4.3,4.3c2.1,0.399,4.4,0.3,6.1-1
                                            c1.2-0.9,1.3-2.2,0.8-3.101c1.1-3.899,0.3-7.8,0.1-12.199c-0.2-8.5,0.1-17.1,0.5-25.6C90.131,115.75,94.131,101.25,90.331,91.25z"/>
                                        <path d="M125.131,92.25c-0.1-0.2-0.3-0.4-0.4-0.6c-1.7-2.3-3.6-2.9-6.3-2.6c-3.2,0.4-6.5,0.5-9.8,0.7
                                            c-1.6-0.9-3.9-0.4-4.7,1.4c-1.5,1.3-1.8,3.5-1.1,5.2c-3.6,22.5-3.9,46.1-4.1,68.699c0,3.7,2.9,5.9,6.2,6.2
                                            c8.5,0.9,19.8-0.7,19.1-11.7c-0.2-3.399-3.7-5.8-6.9-4c-2.4,1.4-4,2.4-5.8,2.9c0.1-4,0.2-8,0.4-12c1.4,0.2,2.8,0.3,4.1,0.5
                                            c2.8,0.4,4.7-0.3,6.4-2.6l0.1-0.101c1-1.3,1-4.1,0-5.399l-0.1-0.1c-1.7-2.2-3.6-3-6.4-2.6c-1.2,0.2-2.5,0.3-3.8,0.4
                                            c0.4-12.5,0.5-25-0.9-37.2c2.4,0.1,4.9,0.2,7.2,0.6c2.7,0.4,4.7-0.3,6.3-2.6c0.1-0.2,0.3-0.4,0.4-0.6
                                            C125.931,95.65,125.931,93.45,125.131,92.25z"/>
                                        <path d="M155.331,154.25c-2.6-0.8-5.3-1.2-8-1.7c-0.399-19.299-1.699-38.899-4-58c-0.6-5.2-7.5-5.2-8.1,0
                                            c-2.3,20.9-0.6,42.4-0.6,63.3c0,2.899,2,5.399,4.7,6.199c5.4,1.5,10.4,2.7,15.9,1.101C160.831,163.55,160.632,155.851,155.331,154.25z"/>
                                        <path d="M183.632,158.55c-1.301,0.601-2.4,1.4-3.5,1.9c0.1-21.8,0.699-43.9-4.5-65.2c-1-4.2-7.601-3.3-7.5,1
                                            c0.699,23.6-0.4,47-0.801,70.6c0,3,2,5.199,4.7,6.199c8,3,15.5,1.301,19.101-7C193.331,161.05,188.932,156.05,183.632,158.55z"/>
                                        <path d="M220.731,98.65c-3.9-5.3-12-2-11.8,3.2c-0.2,0-0.3,0-0.601,0c-2.8-0.1-4.1,2.4-5.3,4.4c-3.899,6.7-5.8,15.2-7.6,22.6
                                            c-2.9,11.9-6.3,31.8,6.5,39.199c14.8,8.601,24.6-10.8,26.2-22.1C230.231,131.95,229.531,110.55,220.731,98.65z
                                            M214.831,149.05c-0.6,2.5-4.699,11.4-7.8,6.5c-5-8,0.101-24.199,2-32.5c1-4.3,2.101-8.6,3.3-12.9c0-0.1,0-0.2,0.101-0.3
                                            c2.8,7,3.5,15.5,3.8,22.5C216.531,137.851,216.132,143.55,214.831,149.05z"/>
                                    </g>
                                </g>
                            </svg>
                        </span>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-900">Selamat datang, {{ Auth::user()->name }}!</h1>
                    </div>
                    @if(Auth::user()->role === 'student')
                        <p class="text-sm md:text-base text-gray-600 font-medium">
                            {{ Auth::user()->class ?? 'Kelas tidak tersedia' }} -
                            {{ Auth::user()->major ?? 'Jurusan tidak tersedia' }}
                        </p>
                    @elseif(Auth::user()->role === 'teacher')
                        <p class="text-sm md:text-base text-gray-600 font-medium">Guru</p>
                    @endif
                </div>
            </div>
            <div class="hidden lg:block flex-shrink-0">
                <img src="{{ asset('storage/images/bg.png') }}" alt="Welcome" class="h-32 w-auto object-contain">
            </div>
        </div>
    </div>

<div class="mb-12">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-1 h-8 bg-orange-500 rounded-full"></div>
        <span class="material-symbols-outlined text-orange-500 text-3xl">insights</span>
        <h2 class="text-2xl font-bold text-gray-900">Rekapan Aktivitas</h2>
    </div>
    <div class="flex flex-col gap-6">
        <div class="flex flex-row gap-6 flex-wrap sm:flex-nowrap">
            <!-- Donut Chart Card -->
            <div class="flex-1 bg-white rounded-2xl border border-gray-200 p-6 md:p-8 shadow-sm flex flex-col items-center py-2">
                <h3 class="font-semibold mb-2">Status Buku</h3>
                <canvas id="donutChart" width="160" height="140" style="max-height:140px"></canvas>
            </div>
            <!-- Bar Chart Card -->
            <div class="flex-1 bg-white rounded-2xl border border-gray-200 p-6 md:p-8 shadow-sm flex flex-col items-center py-2">
                <h3 class="font-semibold mb-2">Top 5 Kategori Terpopuler</h3>
                <canvas id="barChart" width="220" height="140" style="max-height:140px"></canvas>
            </div>
        </div>
        <!-- Line Chart Card -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 md:p-8 shadow-sm flex flex-col items-center w-full">
            <h3 class="font-semibold mb-2">Peminjaman Hari Ini</h3>
            <canvas id="lineChart" width="400" height="90" style="max-height:90px"></canvas>
            <div id="readingTrend" class="mt-4 text-sm font-medium"></div>
        </div>
    </div>
</div>

    {{-- Popular Books Section --}}
    <div class="mb-12">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1 h-8 bg-orange-500 rounded-full"></div>
            <span class="material-symbols-outlined text-orange-500 text-3xl">local_fire_department</span>
            <h2 class="text-2xl font-bold text-gray-900">Buku Terpopuler Minggu Ini</h2>
        </div>

        @if ($popularBooks->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
                <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">menu_book</span>
                <p class="text-gray-500 text-lg">Tidak ada buku populer saat ini.</p>
            </div>
        @else
            {{-- Skeleton --}}
            <div id="popularBooksSkeleton" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @for ($i = 0; $i < 2; $i++)
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 animate-pulse h-full flex">
                        <div class="w-24 h-32 bg-gray-200 rounded-xl flex-shrink-0 relative overflow-hidden mr-4"></div>
                        <div class="flex-1 flex flex-col">
                            <div class="h-6 bg-gray-200 rounded w-3/4 mb-2"></div>
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-4 h-4 bg-orange-200 rounded-full"></div>
                                <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                            </div>
                            <div class="flex items-center gap-2 mb-4">
                                <div class="w-4 h-4 bg-orange-200 rounded-full"></div>
                                <div class="h-4 bg-gray-200 rounded w-1/3"></div>
                            </div>
                            <div class="mt-auto flex items-center justify-between">
                                <div class="flex items-center gap-1">
                                    <div class="w-4 h-4 bg-orange-200 rounded-full"></div>
                                    <div class="h-4 bg-gray-200 rounded w-16"></div>
                                </div>
                                <div class="h-8 bg-orange-200 rounded w-20"></div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            {{-- Actual Content --}}
            <div class="swiper mySwiper hidden-important relative" id="popularBooksGrid">
                <div class="swiper-wrapper">
                    @foreach ($popularBooks as $book)
                        <div class="swiper-slide">
                            <div
                                class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6 hover:border-orange-500 hover:shadow-lg transition-all duration-300">
                                <div class="flex flex-col sm:flex-row gap-4 h-full">
                                    <div class="w-24 h-32 bg-gray-100 rounded-xl flex-shrink-0 overflow-hidden relative mx-auto sm:mx-0">
                                        @if($book->cover_image)
                                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <span class="material-symbols-outlined text-4xl">menu_book</span>
                                            </div>
                                        @endif
                                        <div
                                            class="absolute top-2 right-2 bg-orange-500 text-white text-xs px-2 py-1 rounded-md font-bold">
                                            HOT
                                        </div>
                                    </div>
                                    <div class="flex-1 flex flex-col min-w-0">
                                        <h3 class="text-base md:text-lg font-bold text-gray-900 mb-2 line-clamp-2 break-words">{{ $book->title }}</h3>
                                        <div class="flex items-center gap-2 text-xs md:text-sm text-gray-600 mb-1 min-w-0">
                                            <span class="material-symbols-outlined text-orange-500 text-base">person</span>
                                            <span class="line-clamp-1 break-all">{{ $book->author }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-xs md:text-sm text-gray-600 mb-4 min-w-0">
                                            <span class="material-symbols-outlined text-orange-500 text-base">category</span>
                                            <span class="truncate">{{ $book->category }}</span>
                                        </div>
                                        <div class="mt-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                                            <div class="flex items-center gap-1 text-xs md:text-sm font-semibold text-gray-700">
                                                <span class="material-symbols-outlined text-orange-500 text-base">trending_up</span>
                                                <span>{{ $book->borrowings_count }} peminjaman</span>
                                            </div>
                                            <a href="{{ route('books.show', $book) }}"
                                                class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 rounded-lg text-xs md:text-sm font-semibold transition-all inline-flex items-center gap-1 w-full sm:w-auto justify-center">
                                                Detail
                                                <span class="material-symbols-outlined text-base">arrow_forward</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
        @endif
    </div>

    {{-- Recommended Books Section --}}
    <div class="mb-12">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1 h-8 bg-orange-500 rounded-full"></div>
            <span class="material-symbols-outlined text-orange-500 text-3xl">recommend</span>
            <h2 class="text-2xl font-bold text-gray-900">Rekomendasi Buku</h2>
        </div>

        @if ($recommendedBooks->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
                <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">lightbulb</span>
                <p class="text-gray-500 text-lg">Tidak ada rekomendasi saat ini.</p>
            </div>
        @else
            <div id="recommendedBooksSkeleton" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @for ($i = 0; $i < 3; $i++)
                    <div
                        class="bg-white rounded-2xl border border-gray-200 p-6 animate-pulse flex hover:border-orange-500 transition-all duration-300">
                        <div class="w-20 h-28 bg-gray-200 rounded-xl flex-shrink-0 overflow-hidden relative mr-4">
                        </div>
                        <div class="flex-1 flex flex-col">
                            <div class="h-5 bg-gray-200 rounded w-3/4 mb-2"></div>
                            <div class="flex items-center gap-1 text-xs text-gray-600 mb-1">
                                <span class="material-symbols-outlined text-orange-500" style="font-size:14px;">person</span>
                                <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                            </div>
                            <div class="flex items-center gap-1 text-xs text-gray-600 mb-4">
                                <span class="material-symbols-outlined text-orange-500" style="font-size:14px;">category</span>
                                <div class="h-4 bg-gray-200 rounded w-1/3"></div>
                            </div>
                            <div class="mt-auto flex">
                                <div class="bg-orange-200 rounded-lg h-8 w-full"></div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            {{-- Actual Content --}}
            <div id="recommendedBooksGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 hidden">
                @foreach ($recommendedBooks as $book)
                    <div
                        class="bg-white rounded-2xl border border-gray-200 p-6 hover:border-orange-500 hover:shadow-lg transition-all duration-300">
                        <div class="flex gap-4">
                            <div class="w-20 h-28 bg-gray-100 rounded-xl flex-shrink-0 overflow-hidden relative">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <span class="material-symbols-outlined text-3xl">menu_book</span>
                                    </div>
                                @endif
                                <div class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded-md font-bold">
                                    REC
                                </div>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <h3 class="text-base font-bold text-gray-900 mb-2 line-clamp-2">{{ $book->title }}</h3>
                                <div class="flex items-center gap-1 text-xs text-gray-600 mb-1">
                                    <span class="material-symbols-outlined text-orange-500" style="font-size: 14px;">person</span>
                                    <span class="line-clamp-1">{{ $book->author }}</span>
                                </div>
                                <div class="flex items-center gap-1 text-xs text-gray-600 mb-4">
                                    <span class="material-symbols-outlined text-orange-500" style="font-size: 14px;">category</span>
                                    <span>{{ $book->category }}</span>
                                </div>
                                <a href="{{ route('books.show', $book) }}"
                                    class="mt-auto bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all text-center inline-flex items-center justify-center gap-1">
                                    Lihat Detail
                                    <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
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
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1 h-8 bg-orange-500 rounded-full"></div>
            <span class="material-symbols-outlined text-orange-500 text-3xl">history</span>
            <h2 class="text-2xl font-bold text-gray-900">Riwayat Peminjaman</h2>
        </div>

        @if($borrowHistory->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
                <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">assignment</span>
                <p class="text-gray-500 text-lg">Belum ada riwayat peminjaman.</p>
            </div>
        @else
            {{-- Skeleton --}}
            <div id="borrowHistorySkeleton" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                @for ($i = 0; $i < 3; $i++)
                    <div class="bg-white rounded-2xl border-l-4 border-orange-400 border border-gray-200 p-6 animate-pulse">
                        <div class="flex gap-4 mb-4">
                            <div class="w-16 h-20 bg-gray-200 rounded-lg flex-shrink-0 relative overflow-hidden">
                            </div>
                            <div class="flex-1 space-y-2">
                                <div class="h-5 bg-gray-200 rounded w-3/4"></div>
                                <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                            </div>
                        </div>
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-orange-400" style="font-size:18px;">event</span>
                                <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-green-400" style="font-size:18px;">check_circle</span>
                                <div class="h-4 bg-gray-200 rounded w-1/3"></div>
                            </div>
                        </div>
                        <div class="h-6 bg-orange-200 rounded w-24"></div>
                    </div>
                @endfor
            </div>

            {{-- Actual Content --}}
            <div id="borrowHistoryGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6 hidden">
                @foreach($borrowHistory->take(3) as $borrow)
                    <div
                        class="bg-white rounded-2xl border border-l-4 border-orange-500 p-6 hover:shadow-lg transition-all duration-300">
                        <div class="flex gap-4 mb-4">
                            <div class="w-16 h-20 bg-gray-100 rounded-lg flex-shrink-0 overflow-hidden">
                                @if($borrow->book && $borrow->book->cover_image)
                                    <img src="{{ asset('storage/' . $borrow->book->cover_image) }}" alt="{{ $borrow->book->title }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <span class="material-symbols-outlined text-2xl">menu_book</span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900 mb-1 line-clamp-2 text-sm">
                                    {{ $borrow->book->title ?? 'Judul tidak tersedia' }}</h3>
                                <p class="text-xs text-gray-600 line-clamp-1">
                                    {{ $borrow->book->author ?? 'Penulis tidak tersedia' }}</p>
                            </div>
                        </div>
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center gap-2 text-sm text-gray-700">
                                <span class="material-symbols-outlined text-orange-500 text-base">event</span>
                                <span class="font-medium">Dipinjam:</span>
                                <span
                                    class="text-gray-600">{{ $borrow->borrowed_at ? \Carbon\Carbon::parse($borrow->borrowed_at)->format('d M Y') : '-' }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-700">
                                <span class="material-symbols-outlined text-green-500 text-base">check_circle</span>
                                <span class="font-medium">Dikembalikan:</span>
                                <span
                                    class="text-gray-600">{{ $borrow->returned_at ? \Carbon\Carbon::parse($borrow->returned_at)->format('d M Y') : 'Belum' }}</span>
                            </div>
                        </div>
                        <div>
                            <span
                                class="bg-orange-500 text-white px-3 py-1 rounded-lg text-xs font-semibold uppercase tracking-wide">
                                {{ ucfirst($borrow->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="borrowHistoryButton" class="text-right hidden">
                <a href="{{ route('user.borrow-history') }}"
                    class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-semibold transition-all">
                    <span class="material-symbols-outlined">visibility</span>
                    Lihat Semua Riwayat
                </a>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const popularBooksSkeleton = document.getElementById('popularBooksSkeleton');
            const popularBooksGrid = document.getElementById('popularBooksGrid');
            const recommendedBooksSkeleton = document.getElementById('recommendedBooksSkeleton');
            const recommendedBooksGrid = document.getElementById('recommendedBooksGrid');
            const borrowHistorySkeleton = document.getElementById('borrowHistorySkeleton');
            const borrowHistoryGrid = document.getElementById('borrowHistoryGrid');
            const borrowHistoryButton = document.getElementById('borrowHistoryButton');

            function hideSkeletonLoading() {
                if (popularBooksSkeleton && popularBooksGrid) {
                    popularBooksSkeleton.classList.add('hidden');
                    popularBooksGrid.classList.remove('hidden-important');
                    // Inisialisasi Swiper di sini!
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
                }
                if (recommendedBooksSkeleton && recommendedBooksGrid) {
                    recommendedBooksSkeleton.classList.add('hidden');
                    recommendedBooksGrid.classList.remove('hidden');
                }
                if (borrowHistorySkeleton && borrowHistoryGrid) {
                    borrowHistorySkeleton.classList.add('hidden');
                    borrowHistoryGrid.classList.remove('hidden');
                    if (borrowHistoryButton) borrowHistoryButton.classList.remove('hidden');
                }
            }

            @if(!$popularBooks->isEmpty() || !$recommendedBooks->isEmpty() || !$borrowHistory->isEmpty())
                setTimeout(() => {
                    hideSkeletonLoading();
                }, 1000);
            @endif
            });
    </script>
    <script>
    window.REKAPAN_DATA = {
        donut: {
            booked: {{ $booked }},
            borrowed: {{ $borrowed }},
            returned: {{ $returned }},
        },
        bar: {
            labels: {!! json_encode(collect($topCategories)->pluck('category')) !!},
            data: {!! json_encode(collect($topCategories)->pluck('count')) !!}
        },
        line: {
            labels: {!! json_encode(collect($borrowingsPerDay)->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))) !!},
            data: {!! json_encode(collect($borrowingsPerDay)->pluck('count')) !!}
        },
        trend: {{ $trend }},
        today: {{ $todayCount }},
        yesterday: {{ $yesterdayCount }}
    };
    </script>
        <script>
    document.addEventListener('DOMContentLoaded', function () {
        const data = window.REKAPAN_DATA;
    
        // Donut Chart
const donutCtx = document.getElementById('donutChart');
new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: ['Booked', 'Dipinjam', 'Dikembalikan'],
        datasets: [{
            data: [data.donut.booked, data.donut.borrowed, data.donut.returned],
            backgroundColor: ['#fbbf24', '#f97316', '#10b981'],
            borderWidth: 0
        }]
    },
    options: {
        cutout: '75%',
        plugins: { 
            legend: { 
                position: 'right',
                labels: {
                    usePointStyle: true,
                    pointStyle: 'circle',
                    padding: 15,
                    font: { size: 12 }
                }
            },
            tooltip: { enabled: true }
        }
    },
    plugins: [{
    id: 'centerText',
    afterDraw: function(chart) {
        const {ctx, chartArea, _metasets} = chart;
        ctx.save();

        // Ambil center donut dari chartArea (bukan dari width/height canvas)
        const centerX = (chartArea.left + chartArea.right) / 2;
        const centerY = (chartArea.top + chartArea.bottom) / 2;

        // Ukuran font proporsional dengan diameter bolongan donut
        const innerRadius = chart.getDatasetMeta(0).data[0].innerRadius;
        const fontSize = innerRadius * 0.7; // 70% dari innerRadius
        ctx.font = `bold ${fontSize}px sans-serif`;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillStyle = '#1f2937';

        const total = data.donut.booked + data.donut.borrowed + data.donut.returned;
        ctx.fillText(total.toString(), centerX, centerY);
        ctx.restore();
    }
}]
});
    
        // Bar Chart
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: data.bar.labels,
        datasets: [{
            label: 'Jumlah Peminjaman',
            data: data.bar.data,
            backgroundColor: '#f97316',
            borderRadius: 6,
            barPercentage: 0.6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: { 
            legend: { display: false },
            tooltip: {
                enabled: true,
                backgroundColor: '#f97316',
                titleColor: '#fff',
                bodyColor: '#fff',
                padding: 10,
                displayColors: false,
                callbacks: {
                    label: function(context) {
                        return context.parsed.y;
                    }
                }
            }
        },
        scales: { 
            y: { 
                beginAtZero: true,
                grid: {
                    display: true,
                    color: '#f3f4f6'
                },
                ticks: {
                    stepSize: 10
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});
    
        // Line Chart
        new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: data.line.labels,
                datasets: [{
                    label: 'Peminjaman',
                    data: data.line.data,
                    borderColor: '#f97316',
                    backgroundColor: 'rgba(249,115,22,0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    
        // Trend Info
        const trendDiv = document.getElementById('readingTrend');
        let trendText = '';
        if (data.trend > 0) {
            trendText = `<span class="text-green-600 font-bold">+${data.trend}%</span> kenaikan minat baca dibanding kemarin`;
        } else if (data.trend < 0) {
            trendText = `<span class="text-red-600 font-bold">${data.trend}%</span> penurunan minat baca dibanding kemarin`;
        } else {
            trendText = `<span class="text-gray-600 font-bold">0%</span> perubahan minat baca dibanding kemarin`;
        }
        trendDiv.innerHTML = trendText;
    });
    </script>
@endsection