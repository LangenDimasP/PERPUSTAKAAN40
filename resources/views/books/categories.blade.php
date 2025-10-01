@extends('layouts.app')

@section('content')
<div class="min-h-screen py-6">
    <div class="container mx-auto px-4">

        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-orange-500 to-orange-600 rounded-full mb-4 shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-gray-800 mb-3">Kategori Buku</h1>
            <p class="text-gray-600 text-lg">Jelajahi koleksi buku berdasarkan kategori favorit Anda</p>
        </div>

        <nav class="text-md text-gray-500 mb-6" aria-label="Breadcrumb">
    <ol class="list-reset flex">
        <li>
            <a href="{{ url('/') }}" class="hover:text-[#F97A00]">Beranda</a>
        </li>
        <li><span class="mx-2">/</span></li>
        <li class="text-primary font-semibold">Kategori Buku</li>
    </ol>
</nav>

        <!-- Categories Grid -->
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-8">
                @forelse($categories as $cat)
                    <a href="{{ route('books.category', $cat) }}" 
                       class="group relative overflow-hidden rounded-2xl bg-white shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-orange-100">
                        <!-- Gradient Background -->
                        <div class="absolute inset-0 bg-gradient-to-br from-orange-400 to-orange-600 opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                        <!-- Content -->
                        <div class="relative p-6 text-center">
                            <!-- Icon -->
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-r from-orange-500 to-orange-600 rounded-full mb-4 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                            </div>
                            <!-- Category Name -->
                            <h3 class="text-lg font-semibold text-gray-800 group-hover:text-orange-600 transition-colors duration-300 mb-2">
                                {{ $cat }}
                            </h3>
                            <!-- Decorative Line -->
                            <div class="w-12 h-0.5 bg-gradient-to-r from-orange-500 to-orange-600 mx-auto opacity-50 group-hover:opacity-100 group-hover:w-16 transition-all duration-300"></div>
                        </div>
                        <!-- Hover Effect Border -->
                        <div class="absolute inset-0 border-2 border-orange-500 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>
                @empty
                    <!-- Empty State -->
                    <div class="text-center py-16 col-span-4">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-6">
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak Ada Kategori</h3>
                        <p class="text-gray-500">Belum ada kategori buku yang tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
</div>

<style>
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

/* Custom hover effects */
.group:hover .animate-float {
    animation-duration: 1s;
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}
</style>
@endsection