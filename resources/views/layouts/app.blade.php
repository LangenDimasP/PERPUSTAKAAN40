<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Perpustakaan SMKN 40 - @yield('title')</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('storage/images/logo.png') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    @livewireStyles
    <style>
        :root {
            --primary-color: #F97A00;
            --primary-dark: #E06800;
            --primary-light: #FF8C1A;
        }

        .bg-primary {
            background-color: var(--primary-color);
        }

        .bg-primary-dark {
            background-color: var(--primary-dark);
        }

        .bg-primary-light {
            background-color: var(--primary-light);
        }

        .text-primary {
            color: var(--primary-color);
        }

        .border-primary {
            border-color: var(--primary-color);
        }

        /* Search Animation */
        .search-container {
            transition: all 0.3s ease-in-out;
        }

        .search-box {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            transform-origin: right center;
        }

        .search-box.collapsed {
            width: 0;
            opacity: 0;
            transform: scaleX(0);
        }

        .search-box.expanded {
            width: 16rem;
            opacity: 1;
            transform: scaleX(1);
        }

        /* Mobile search popup */
        .mobile-search-popup {
            transform: translateY(-10px);
            opacity: 0;
            transition: all 0.3s ease-in-out;
            pointer-events: none;
        }

        .mobile-search-popup.show {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        /* Gradient backgrounds */
        .gradient-bg {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        }

        /* Hover effects */
        .hover-lift {
            transition: transform 0.2s ease-in-out;
        }

        .hover-lift:hover {
            transform: translateY(-1px);
        }

        /* Notification badge pulse */
        .notification-pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }
    </style>
</head>

<body class="bg-gray-50 font-sans">
    <nav class="gradient-bg text-white shadow-xl fixed top-0 left-0 w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo & Hamburger -->
                <div class="flex items-center">
                    <button type="button" id="menu-button"
                        class="inline-flex items-center justify-center p-2 rounded-md text-white hover:bg-black hover:bg-opacity-20 focus:outline-none hover-lift transition-all duration-200">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    @auth
                        <a href="{{ route('user.dashboard') }}">
                            <img src="{{ asset('storage/images/logo.png') }}" alt="Logo Perpustakaan"
                                class="h-10 w-auto ml-3 mr-2 object-contain cursor-pointer" />
                        </a>
                    @else
                        <a href="{{ url('/') }}">
                            <img src="{{ asset('storage/images/logo.png') }}" alt="Logo Perpustakaan"
                                class="h-10 w-auto ml-3 mr-2 object-contain cursor-pointer" />
                        </a>
                    @endauth
                    <a href="{{ route('home') }}"
                        class="ml-2 text-xl font-bold hover:text-orange-200 transition-colors hidden sm:inline">
                        Perpustakaan SMKN 40
                    </a>
                </div>

                <!-- Search, Profile & Notifications -->
                <div class="flex items-center space-x-2 md:space-x-4">
                                        <!-- Desktop Search -->
<div class="hidden md:flex items-center search-container relative">
    <form action="{{ route('books.index') }}" method="GET" class="flex items-center w-full">
        <div class="flex items-center w-full">
            <input type="text" id="desktop-search" name="q"
                placeholder="Cari judul, penulis, penerbit..." autocomplete="off"
                class="search-box collapsed rounded-l-lg px-3 py-1.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-orange-300 border-2 border-transparent w-48 md:w-64"
                value="{{ request('q') }}">
            <button type="button" id="desktop-search-toggle"
                class="bg-white bg-opacity-20 hover:bg-opacity-30 p-1.5 rounded-lg hover-lift transition-all duration-200 flex items-center justify-center">
                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </div>
        <ul id="search-suggestion"
            class="absolute left-0 top-full mt-1 w-full bg-white border border-gray-200 rounded shadow z-50 hidden max-h-72 overflow-y-auto">
        </ul>
    </form>
</div>

<!-- Mobile Search -->
<div class="md:hidden relative">
    <button type="button" id="mobile-search-toggle"
        class="bg-white bg-opacity-20 hover:bg-opacity-30 p-1.5 rounded-lg hover-lift transition-all duration-200 flex items-center justify-center">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
    </button>
    <!-- Mobile Search Popup -->
    <div id="mobile-search-popup"
        class="mobile-search-popup fixed left-0 right-0 mx-auto top-16 mt-2 w-[95vw] max-w-xs sm:max-w-sm bg-white rounded-lg shadow-xl z-50 p-2 border border-orange-200"
        style="max-width: 360px;">
        <form action="{{ route('books.index') }}" method="GET" class="flex items-center">
            <input type="text" id="mobile-search" name="q"
                placeholder="Cari judul, penulis, penerbit..."
                class="flex-1 px-2 py-1 text-xs text-gray-900 rounded-l-lg border-2 border-orange-200 focus:outline-none focus:border-primary"
                value="{{ request('q') }}">
            <button type="submit"
                class="bg-primary hover:bg-primary-dark px-2 py-1 rounded-r-lg text-white transition-colors flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </form>
        <ul id="mobile-search-suggestion"
            class="absolute left-0 top-full mt-1 w-full bg-white border border-gray-200 rounded shadow z-50 hidden max-h-72 overflow-y-auto">
        </ul>
    </div>
</div>

@auth
<!-- Cart Icon -->
<div class="relative flex-shrink-0 flex items-center justify-center">
    <a href="{{ route('cart.index') }}"
        class="relative flex items-center justify-center p-1.5 rounded-lg bg-white bg-opacity-20 hover:bg-opacity-40 focus:outline-none hover-lift transition-all duration-200"
        title="Keranjang Buku">
        <svg class="w-5 h-5 md:w-6 md:h-6 text-white group-hover:text-green-400 transition" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        @php
            $cartCount = auth()->check() ? auth()->user()->carts()->count() : 0;
        @endphp
        @if($cartCount > 0)
            <span
                class="absolute -top-1 -right-1 min-w-[16px] h-[16px] flex items-center justify-center px-1 text-xs font-bold leading-none text-white bg-green-500 border-2 border-white rounded-full shadow text-[10px]">
                {{ $cartCount }}
            </span>
        @endif
    </a>
</div>
<!-- Notifications -->
<div class="relative flex-shrink-0 flex items-center justify-center">
    <button id="notification-button"
        class="relative p-1.5 rounded-lg bg-white bg-opacity-20 hover:bg-opacity-30 focus:outline-none hover-lift transition-all duration-200 flex items-center justify-center">
        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 15.118V11A6.002 6.002 0 006 11v4.118c0 .375-.148.735-.405 1.041L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        <span id="notification-count"
            class="absolute -top-1 -right-1 inline-flex items-center justify-center px-1 py-0.5 text-[10px] font-bold leading-none text-white bg-red-500 rounded-full hidden notification-pulse h-[16px] min-w-[16px]"></span>
    </button>
    <div id="notification-dropdown"
        class="hidden absolute right-0 top-full mt-2 w-72 sm:w-80 bg-white rounded-lg shadow-xl z-50 max-h-80 overflow-y-auto border border-orange-200"
        style="min-width: 260px;">
        <div class="p-3 border-b border-orange-100 bg-gradient-to-r from-orange-50 to-orange-100 rounded-t-lg">
            <h3 class="text-base font-semibold text-gray-900">Notifikasi</h3>
        </div>
        <div class="divide-y divide-orange-100" id="notification-list">
            <!-- Notifications will be rendered here -->
        </div>
    </div>
</div>
                        <!-- Profile -->
                        <a href="{{ route('profile.show') }}"
                            class="flex items-center space-x-2 hover:bg-white hover:bg-opacity-20 rounded-lg p-2 transition-all duration-200 hover-lift">
                            @if(Auth::user()->profile_photo)
                                <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Profile"
                                    class="w-8 h-8 rounded-full object-cover border-2 border-white border-opacity-50">
                            @else
                                <span
                                    class="w-8 h-8 rounded-full bg-white bg-opacity-20 flex items-center justify-center border-2 border-white border-opacity-50">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </span>
                            @endif
                            <span class="hidden md:block text-sm font-medium">{{ Auth::user()->name }}</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Sidebar Menu (Slides from left) -->
        <div class="fixed inset-0 z-40 transform transition-transform duration-300 ease-in-out" id="sidebar-container"
            style="pointer-events: none;">
            <!-- Dark overlay -->
            <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm opacity-0 transition-opacity duration-300"
                id="sidebar-backdrop"></div>

            <!-- Sidebar content -->
<div class="fixed top-0 left-0 bottom-0 w-64 gradient-bg transform -translate-x-full transition-transform duration-300 ease-in-out overflow-y-auto shadow-2xl"
    id="sidebar-menu">
    <div class="px-4 py-6">
        @auth
            <div class="text-lg font-bold text-white mb-6 flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                Menu
            </div>
            <nav class="space-y-2">
                <a href="{{ route('user.dashboard') }}"
                    class="flex items-center px-3 py-3 rounded-lg
                    {{ request()->routeIs('user.dashboard') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                    hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('books.index') }}"
                    class="flex items-center px-3 py-3 rounded-lg
                    {{ request()->routeIs('books.index') || request()->routeIs('books.show') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                    hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Katalog Buku
                </a>
                <a href="{{ route('books.categories') }}"
                    class="flex items-center px-3 py-3 rounded-lg
                    {{ request()->routeIs('books.categories') || request()->routeIs('books.category') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                    hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    Kategori
                </a>
                <a href="{{ route('user.history') }}"
                    class="flex items-center px-3 py-3 rounded-lg
                    {{ request()->routeIs('user.history') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                    hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    History
                </a>
                <a href="{{ route('wishlists.index') }}"
                    class="flex items-center px-3 py-3 rounded-lg
                    {{ request()->routeIs('wishlists.*') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                    hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                        </path>
                    </svg>
                    Wishlist
                </a>
                @if(Auth::user()->isAdmin())
                    <div class="border-t border-white border-opacity-30 my-4"></div>
                    <div class="text-sm font-semibold text-white text-opacity-70 mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        Admin Menu
                    </div>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center px-3 py-3 rounded-lg
                        {{ request()->routeIs('admin.dashboard') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                        hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Dashboard Admin
                    </a>
                    <a href="{{ route('admin.books.index') }}"
                        class="flex items-center px-3 py-3 rounded-lg
                        {{ request()->routeIs('admin.books.*') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                        hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        Manajemen Buku
                    </a>
                    <a href="{{ route('admin.returns') }}"
                        class="flex items-center px-3 py-3 rounded-lg
                        {{ request()->routeIs('admin.returns') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                        hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                        </svg>
                        Pengembalian Buku
                    </a>
                    <a href="{{ route('admin.users.verification') }}"
                        class="flex items-center px-3 py-3 rounded-lg
                        {{ request()->routeIs('admin.users.*') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                        hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Verifikasi Pengguna
                    </a>
                @elseif(auth()->user()->isLibrarian())
                    <div class="border-t border-white border-opacity-30 my-4"></div>
                    <div class="text-sm font-semibold text-white text-opacity-70 mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        Menu Penjaga Perpustakaan
                    </div>
                    <a href="{{ route('librarian.dashboard') }}"
                        class="flex items-center px-3 py-3 rounded-lg
                        {{ request()->routeIs('librarian.dashboard') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                        hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('librarian.guest-borrowings.index') }}"
                        class="flex items-center px-3 py-3 rounded-lg
                        {{ request()->routeIs('librarian.guest-borrowings.*') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                        hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        Peminjaman Tamu
                    </a>
                @endif
                <div class="border-t border-white border-opacity-30 my-4"></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center px-3 py-3 rounded-lg text-white hover:bg-red-500 hover:bg-opacity-80 transition-all duration-200 hover-lift">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            </nav>
        @else
            <div class="text-lg font-bold text-white mb-6 flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                Menu
            </div>
            <nav class="space-y-2">
                <a href="{{ route('login') }}"
                    class="flex items-center px-3 py-3 rounded-lg
                    {{ request()->routeIs('login') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                    hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Login
                </a>
                <a href="{{ route('register') }}"
                    class="flex items-center px-3 py-3 rounded-lg
                    {{ request()->routeIs('register') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                    hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Register
                </a>
                <a href="{{ url('/wishlist-guest') }}" id="guest-wishlist-link"
                    class="flex items-center px-3 py-3 rounded-lg
                    {{ request()->is('wishlist-guest') ? 'bg-white bg-opacity-20 text-orange-200 font-bold shadow' : 'text-white' }}
                    hover:bg-white hover:bg-opacity-20 transition-all duration-200 hover-lift">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                        </path>
                    </svg>
                    Wishlist
                    <span id="guest-wishlist-count"
                        class="ml-auto text-xs bg-red-500 text-white rounded-full px-2 py-0.5 hidden"></span>
                </a>
            </nav>
        @endauth
    </div>
</div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 pt-20">
        @yield('content')
    </main>



    <script>
        // Definisi fungsi global untuk handle notification click
        function handleNotificationClick(id) {

            fetch('{{ route("notifications.markAsRead") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ notification_id: id })
            })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then((data) => {
                    const notificationEl = document.querySelector(`[onclick="handleNotificationClick(${id})"]`);
                    if (notificationEl) {
                        notificationEl.classList.remove('bg-orange-50', 'border-l-4', 'border-primary');
                    }
                })
                .catch(error => {
                    console.error('Error marking notification as read:', error);
                });
        }

        document.addEventListener('DOMContentLoaded', function () {
            // DOM Elements
            const notificationButton = document.getElementById('notification-button');
            const notificationDropdown = document.getElementById('notification-dropdown');
            const notificationList = document.getElementById('notification-list');
            const desktopSearchToggle = document.getElementById('desktop-search-toggle');
            const desktopSearch = document.getElementById('desktop-search');
            const mobileSearchToggle = document.getElementById('mobile-search-toggle');
            const mobileSearchPopup = document.getElementById('mobile-search-popup');
            const menuButton = document.getElementById('menu-button');
            const sidebarContainer = document.getElementById('sidebar-container');
            const sidebarMenu = document.getElementById('sidebar-menu');
            const sidebarBackdrop = document.getElementById('sidebar-backdrop');

            let notifications = [];
            let searchExpanded = false;

            // Sidebar Functions
            function openSidebar() {
                if (!sidebarContainer || !sidebarBackdrop || !sidebarMenu) return;
                sidebarContainer.style.pointerEvents = 'auto';
                sidebarBackdrop.classList.add('opacity-100');
                sidebarMenu.classList.remove('-translate-x-full');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                if (!sidebarContainer || !sidebarBackdrop || !sidebarMenu) return;
                sidebarMenu.classList.add('-translate-x-full');
                sidebarBackdrop.classList.remove('opacity-100');
                document.body.style.overflow = '';
                setTimeout(() => {
                    sidebarContainer.style.pointerEvents = 'none';
                }, 300);
            }

            // Search Functions
            function toggleDesktopSearch() {
                if (!desktopSearch) return;
                if (searchExpanded) {
                    desktopSearch.classList.remove('expanded');
                    desktopSearch.classList.add('collapsed');
                    desktopSearch.blur();
                    searchExpanded = false;
                } else {
                    desktopSearch.classList.remove('collapsed');
                    desktopSearch.classList.add('expanded');
                    setTimeout(() => desktopSearch.focus(), 300);
                    searchExpanded = true;
                }
            }

            function toggleMobileSearch() {
                if (!mobileSearchPopup) return;
                const isVisible = mobileSearchPopup.classList.contains('show');
                if (isVisible) {
                    mobileSearchPopup.classList.remove('show');
                } else {
                    mobileSearchPopup.classList.add('show');
                    setTimeout(() => {
                        const input = mobileSearchPopup.querySelector('input');
                        if (input) input.focus();
                    }, 300);
                }
            }

            // Notification Functions
            function fetchNotifications() {
                if (!notificationList) return;

                notificationList.innerHTML = `
                    <div class="px-4 py-8 text-center text-gray-500">
                        <svg class="animate-spin w-8 h-8 mx-auto mb-3 text-primary" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h6"/>
                        </svg>
                        <p class="text-sm">Memuat notifikasi...</p>
                    </div>
                `;

                fetch('{{ route("notifications.get") }}', {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                    .then(response => {
                        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                        return response.json();
                    })
                    .then(data => {
                        notifications = Array.isArray(data) ? data : [];
                        updateNotificationCount();
                        renderNotifications();
                    })
                    .catch(error => {
                        console.error('Error fetching notifications:', error);
                        notificationList.innerHTML = `
                        <div class="px-4 py-3 text-sm text-red-500 text-center">
                            <svg class="w-8 h-8 mx-auto mb-2 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Gagal memuat notifikasi
                        </div>
                    `;
                    });
            }

            // FUNGSI UTAMA - LANGSUNG SEMBUNYIKAN BADGE & MARK ALL AS READ
            function instantHideBadgeAndMarkAllRead() {

                // 1. LANGSUNG SEMBUNYIKAN BADGE (TIDAK MENUNGGU APAPUN)
                const badge = document.getElementById('notification-count');
                if (badge) {
                    badge.classList.add('hidden');
                    badge.textContent = '0';
                }

                // 2. UPDATE LOCAL NOTIFICATIONS ARRAY (LANGSUNG SET SEMUA JADI READ)
                if (Array.isArray(notifications)) {
                    notifications.forEach(notification => {
                        notification.is_read = true;
                    });
                }

                // 3. MARK ALL AS READ DI SERVER (BACKGROUND PROCESS)
                fetch('{{ route("notifications.markAllAsRead") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                    })
                    .catch(error => {
                        console.error('❌ Error marking all notifications as read:', error);
                        // Tidak apa-apa jika error, badge sudah disembunyikan untuk UX yang baik
                    });
            }

            function updateNotificationCount() {
                const badge = document.getElementById('notification-count');
                if (!badge) return;

                const unreadCount = Array.isArray(notifications) ?
                    notifications.filter(n => !n.is_read).length : 0;


                if (unreadCount > 0) {
                    badge.textContent = unreadCount;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            }

            function renderNotifications() {
                if (!notificationList || !Array.isArray(notifications)) return;

                const notificationHTML = notifications.length > 0
                    ? notifications.map(notification => {
                        if (!notification.id || !notification.message) return '';
                        return `
                            <div class="px-4 py-3 hover:bg-orange-50 cursor-pointer transition-colors ${!notification.is_read ? 'bg-orange-50 border-l-4 border-primary' : ''}" 
                                 onclick="handleNotificationClick(${notification.id})">
                                <p class="text-sm text-gray-900 font-medium">${escapeHtml(notification.message)}</p>
                                <p class="text-xs text-gray-500 mt-1 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    ${timeAgo(notification.created_at)}
                                </p>
                            </div>
                        `;
                    }).filter(Boolean).join('')
                    : `<div class="px-4 py-8 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 15.118V11A6.002 6.002 0 006 11v4.118c0 .375-.148.735-.405 1.041L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <p class="text-sm">Tidak ada notifikasi</p>
                    </div>`;

                notificationList.innerHTML = notificationHTML;
            }

            // Utility Functions
            function escapeHtml(unsafe) {
                if (typeof unsafe !== 'string') return '';
                return unsafe.replace(/[&<>"']/g, function (m) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
                });
            }

            function timeAgo(datetime) {
                const date = new Date(datetime);
                if (isNaN(date.getTime())) return 'Tanggal tidak valid';
                const seconds = Math.floor((new Date() - date) / 1000);

                if (seconds < 60) return "Baru saja";
                if (seconds < 3600) return Math.floor(seconds / 60) + " menit lalu";
                if (seconds < 86400) return Math.floor(seconds / 3600) + " jam lalu";
                if (seconds < 2592000) return Math.floor(seconds / 86400) + " hari lalu";
                if (seconds < 31536000) return Math.floor(seconds / 2592000) + " bulan lalu";
                return Math.floor(seconds / 31536000) + " tahun lalu";
            }

            // Event Listeners
            if (menuButton && sidebarContainer && sidebarMenu && sidebarBackdrop) {
                menuButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (sidebarMenu.classList.contains('-translate-x-full')) {
                        openSidebar();
                    } else {
                        closeSidebar();
                    }
                });
                sidebarBackdrop.addEventListener('click', closeSidebar);
            }

            if (desktopSearchToggle && desktopSearch) {
                desktopSearchToggle.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    if (searchExpanded && desktopSearch.value.trim()) {
                        desktopSearch.closest('form').submit();
                    } else {
                        toggleDesktopSearch();
                    }
                });

                desktopSearch.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') desktopSearch.closest('form').submit();
                    if (e.key === 'Escape') toggleDesktopSearch();
                });
            }

            if (mobileSearchToggle && mobileSearchPopup) {
                mobileSearchToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    toggleMobileSearch();
                });
            }

            // EVENT LISTENER NOTIFIKASI - YANG PALING PENTING!
            if (notificationButton && notificationDropdown && notificationList) {
                notificationButton.addEventListener('click', (e) => {
                    e.stopPropagation();

                    const isHidden = notificationDropdown.classList.contains('hidden');

                    if (isHidden) {

                        // 1. BUKA DROPDOWN
                        notificationDropdown.classList.remove('hidden');

                        // 2. LANGSUNG SEMBUNYIKAN BADGE & MARK ALL AS READ
                        instantHideBadgeAndMarkAllRead();

                        // 3. FETCH & RENDER NOTIFICATIONS
                        fetchNotifications();

                    } else {
                    }
                });
            }

            // Click Outside Event Listeners
            document.addEventListener('click', (e) => {
                if (notificationDropdown && !notificationDropdown.contains(e.target) && !notificationButton.contains(e.target)) {
                    notificationDropdown.classList.add('hidden');
                }
                if (mobileSearchPopup && !mobileSearchPopup.contains(e.target) && !mobileSearchToggle.contains(e.target)) {
                    mobileSearchPopup.classList.remove('show');
                }
                if (desktopSearch && searchExpanded && !desktopSearch.contains(e.target) && !desktopSearchToggle.contains(e.target)) {
                    toggleDesktopSearch();
                }
            });

            // Keyboard Event Listener
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeSidebar();
                    if (notificationDropdown) notificationDropdown.classList.add('hidden');
                    if (mobileSearchPopup) mobileSearchPopup.classList.remove('show');
                    if (searchExpanded) toggleDesktopSearch();
                }
            });

            // Initialize
            if (notificationButton && notificationDropdown && notificationList) {
                fetchNotifications();

                // Auto-refresh setiap 30 detik jika dropdown tertutup
                setInterval(() => {
                    if (notificationDropdown.classList.contains('hidden')) {
                        fetchNotifications();
                    }
                }, 30000);
            }

        });
        document.addEventListener('DOMContentLoaded', function () {
            // DESKTOP SEARCH
            const searchInput = document.getElementById('desktop-search');
            const suggestionBox = document.getElementById('search-suggestion');

            // MOBILE SEARCH
            const mobileSearchInput = document.getElementById('mobile-search');
            const mobileSuggestionBox = document.getElementById('mobile-search-suggestion');

            function renderStars(rating) {
                rating = Math.round(rating * 2) / 2;
                let stars = '';
                for (let i = 1; i <= 5; i++) {
                    if (rating >= i) {
                        stars += '<svg class="w-4 h-4 text-yellow-400 inline" fill="currentColor" viewBox="0 0 20 20"><polygon points="9.9,1.1 7.6,6.6 1.6,7.7 6,12.1 5,18.1 9.9,15.2 14.8,18.1 13.8,12.1 18.2,7.7 12.2,6.6 "/></svg>';
                    } else if (rating >= i - 0.5) {
                        stars += '<svg class="w-4 h-4 text-yellow-400 inline" fill="currentColor" viewBox="0 0 20 20"><defs><linearGradient id="half"><stop offset="50%" stop-color="currentColor"/><stop offset="50%" stop-color="white"/></linearGradient></defs><polygon points="9.9,1.1 7.6,6.6 1.6,7.7 6,12.1 5,18.1 9.9,15.2 14.8,18.1 13.8,12.1 18.2,7.7 12.2,6.6 " fill="url(#half)"/></svg>';
                    } else {
                        stars += '<svg class="w-4 h-4 text-gray-300 inline" fill="currentColor" viewBox="0 0 20 20"><polygon points="9.9,1.1 7.6,6.6 1.6,7.7 6,12.1 5,18.1 9.9,15.2 14.8,18.1 13.8,12.1 18.2,7.7 12.2,6.6 "/></svg>';
                    }
                }
                return stars;
            }

            function renderSuggestionItem(book) {
                return `<li class="flex items-center gap-3 px-3 py-2 hover:bg-orange-100 cursor-pointer border-b last:border-b-0"
                    data-id="${book.id}" data-title="${book.title}">
                    <img src="${book.cover}" alt="cover" class="w-10 h-14 object-cover rounded shadow border border-gray-200 flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-900 truncate">${book.title}</div>
                        <div class="text-xs text-gray-500 truncate">${book.author ? book.author : ''}${book.author && book.publisher ? ' • ' : ''}${book.publisher ? book.publisher : ''}</div>
                        <div class="flex items-center mt-1">${renderStars(book.rating)}<span class="ml-2 text-xs text-gray-500">${book.rating ? book.rating.toFixed(1) : '-'}</span></div>
                    </div>
                </li>`;
            }
            
            // DESKTOP
            if (searchInput && suggestionBox) {
                let timeout = null;
            
                searchInput.addEventListener('input', function () {
                    clearTimeout(timeout);
                    const q = this.value.trim();
                    if (q.length < 2) {
                        suggestionBox.classList.add('hidden');
                        suggestionBox.innerHTML = '';
                        return;
                    }
                    timeout = setTimeout(() => {
                        fetch(`/books/suggest?q=${encodeURIComponent(q)}`)
                            .then(res => res.json())
                            .then(data => {
                                if (data && data.books && data.books.length > 0) {
                                    let html = data.books.map(renderSuggestionItem).join('');
                                    if (data.total > data.books.length) {
                                        html += `<li class="px-3 py-2 text-sm text-gray-600 bg-orange-50 hover:bg-orange-100 cursor-pointer text-center border-t"
                                            data-more="true" data-q="${q}">
                                            dan ${data.total - data.books.length} buku lainnya
                                        </li>`;
                                    }
                                    suggestionBox.innerHTML = html;
                                    suggestionBox.classList.remove('hidden');
                                } else {
                                    suggestionBox.classList.add('hidden');
                                    suggestionBox.innerHTML = '';
                                }
                            });
                    }, 200);
                });
            
                suggestionBox.addEventListener('click', function (e) {
                    let li = e.target.closest('li[data-id],li[data-more]');
                    if (li) {
                        if (li.dataset.more) {
                            // Klik "dan xx buku lainnya"
                            window.location.href = `/books?q=${encodeURIComponent(li.dataset.q)}`;
                        } else {
                            searchInput.value = li.dataset.title;
                            suggestionBox.classList.add('hidden');
                            window.location.href = `/books?q=${encodeURIComponent(li.dataset.title)}`;
                        }
                    }
                });
            
                document.addEventListener('click', function (e) {
                    if (!suggestionBox.contains(e.target) && e.target !== searchInput) {
                        suggestionBox.classList.add('hidden');
                    }
                });
            }
            
            // MOBILE
            if (mobileSearchInput && mobileSuggestionBox) {
                let timeout = null;
            
                mobileSearchInput.addEventListener('input', function () {
                    clearTimeout(timeout);
                    const q = this.value.trim();
                    if (q.length < 2) {
                        mobileSuggestionBox.classList.add('hidden');
                        mobileSuggestionBox.innerHTML = '';
                        return;
                    }
                    timeout = setTimeout(() => {
                        fetch(`/books/suggest?q=${encodeURIComponent(q)}`)
                            .then(res => res.json())
                            .then(data => {
                                if (data && data.books && data.books.length > 0) {
                                    let html = data.books.map(renderSuggestionItem).join('');
                                    if (data.total > data.books.length) {
                                        html += `<li class="px-3 py-2 text-sm text-gray-600 bg-orange-50 hover:bg-orange-100 cursor-pointer text-center border-t"
                                            data-more="true" data-q="${q}">
                                            dan ${data.total - data.books.length} buku lainnya
                                        </li>`;
                                    }
                                    mobileSuggestionBox.innerHTML = html;
                                    mobileSuggestionBox.classList.remove('hidden');
                                } else {
                                    mobileSuggestionBox.classList.add('hidden');
                                    mobileSuggestionBox.innerHTML = '';
                                }
                            });
                    }, 200);
                });
            
                mobileSuggestionBox.addEventListener('click', function (e) {
                    let li = e.target.closest('li[data-id],li[data-more]');
                    if (li) {
                        if (li.dataset.more) {
                            window.location.href = `/books?q=${encodeURIComponent(li.dataset.q)}`;
                        } else {
                            mobileSearchInput.value = li.dataset.title;
                            mobileSuggestionBox.classList.add('hidden');
                            window.location.href = `/books?q=${encodeURIComponent(li.dataset.title)}`;
                        }
                    }
                });
            
                document.addEventListener('click', function (e) {
                    if (!mobileSuggestionBox.contains(e.target) && e.target !== mobileSearchInput) {
                        mobileSuggestionBox.classList.add('hidden');
                    }
                });
            }
        });
    </script>

    @include('components.chatbot')
    @stack('scripts')
    @livewireScripts
</body>

</html>