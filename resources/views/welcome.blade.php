<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan SMKN 40 Jakarta</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #F97A00 0%, #E06A00 100%); }
        .gradient-text{color: #F97A00;}
        .card-hover { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
        .floating { animation: floating 3s ease-in-out infinite; }
        @keyframes floating { 0%, 100% { transform: translatey(0px); } 50% { transform: translatey(-10px); } }
        .fade-in { opacity: 0; transform: translateY(30px); animation: fadeInUp 0.8s ease-out forwards; }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }
        .glass-effect { backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.1); }
        .book-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
        @media (min-width: 640px) { .book-grid { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; } }
        @media (min-width: 1024px) { .book-grid { grid-template-columns: repeat(4, 1fr); } }
        .pulse-orange { animation: pulse-orange 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse-orange { 0%, 100% { opacity: 1; } 50% { opacity: .8; } }
    </style>
</head>
<body class="bg-white">
    <div class="relative overflow-hidden">
        <!-- Hero Section -->
<div class="relative min-h-screen flex items-center" style="background: linear-gradient(135deg, rgba(255, 105, 12, 0.8), rgba(224, 71, 0, 0.8)), url('{{ asset('storage/images/Gedung SMKN 40.jpg') }}'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <div class="mb-4">
        <img src="{{ asset('storage/images/logo.png') }}" 
             alt="Logo SMKN 40" 
             class="mx-auto h-24 w-auto mb-4">
    </div>
            <div class="mb-4">
                <span class="inline-block px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-sm font-medium text-white tracking-wide">
                    Perpustakaan SMKN 40 Jakarta
                </span>
            </div>
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold text-white leading-tight mb-6 max-w-4xl mx-auto">
                Temukan Dunia Pengetahuan Melalui
                <span class="text-black"> Bacaan Terbaik</span>
            </h1>
            <p class="text-xl sm:text-2xl text-white/90 leading-relaxed mb-12 max-w-3xl mx-auto">
                Ribuan buku menanti untuk dibaca - dari novel seru sampai buku ilmu pengetahuan, semua ada di sini
            </p>
            

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('login') }}" 
                   class="inline-flex items-center justify-center px-8 py-4 bg-white text-[#F97A00] text-lg font-semibold rounded-xl hover:bg-orange-50 transition-colors duration-300 shadow-lg">
                    <span>Masuk untuk Meminjam</span>
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="{{ route('books.index') }}" 
                   class="inline-flex items-center justify-center px-8 py-4 bg-transparent border-2 border-white text-white text-lg font-semibold rounded-xl hover:bg-white hover:text-[#F97A00] transition-all duration-300">
                    Lihat Koleksi
                </a>
            </div>
        </div>
    </div>
</div>

        <!-- Popular Books Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
            <div class="text-center mb-16">
                <div class="inline-block p-1 bg-gradient-to-r from-[#F97A00] to-orange-600 rounded-full mb-4">
                    <div class="bg-white px-6 py-2 rounded-full">
                        <span class="text-[#F97A00] font-semibold text-sm uppercase tracking-wide">Koleksi Terbaik</span>
                    </div>
                </div>
                <h2 class="text-4xl sm:text-5xl font-black text-gray-900 mb-4">
                    Buku <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#F97A00] to-orange-600">Terpopuler</span>
                </h2>
                <p class="mt-4 max-w-3xl mx-auto text-gray-600 text-xl leading-relaxed">
                    Koleksi buku dengan rating tertinggi dari pembaca kami
                </p>
            </div>

            <div class="book-grid">
                @foreach($popularBooks as $book)
                <div class="group relative bg-white rounded-3xl shadow-xl overflow-hidden card-hover border border-gray-100">
                    <div class="aspect-[2/3] bg-gradient-to-br from-gray-100 to-gray-200 relative overflow-hidden">
                        <img src="{{ asset('storage/' . $book->cover_image) }}" 
                             alt="{{ $book->title }}" 
                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-all duration-300"></div>
                        <div class="absolute top-4 right-4 bg-gradient-to-r from-[#F97A00] to-orange-600 text-white px-3 py-2 rounded-xl text-sm font-bold shadow-lg">
                            {{ number_format($book->reviews_avg_rating ?? 0, 1) }} ★
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-[#F97A00] transition-colors">
                            {{ $book->title }}
                        </h3>
                        <p class="text-gray-600 font-medium line-clamp-2">{{ $book->author }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Categories Section -->
        <div id="koleksi" class="bg-gradient-to-br from-gray-50 to-orange-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
                <div class="text-center mb-16">
                    <h2 class="text-4xl sm:text-5xl font-black text-gray-900 mb-4">
                        Kategori <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#F97A00] to-orange-600">Buku</span>
                    </h2>
                    <p class="mt-4 max-w-3xl mx-auto text-gray-600 text-xl leading-relaxed">
                        Temukan buku berdasarkan kategori yang Anda minati
                    </p>
                </div>
                <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    @foreach($categories as $category)
                    <div class="group bg-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 card-hover">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex-1">
                                <h3 class="font-bold text-xl text-gray-900 group-hover:text-[#F97A00] transition-colors mb-2">
                                    {{ $category->category }}
                                </h3>
                                <p class="text-gray-500 font-medium">{{ $category->books_count }} buku</p>
                            </div>
                            <div class="bg-gradient-to-br from-[#F97A00] to-orange-600 p-4 rounded-2xl text-white transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300">
                                @switch(strtolower($category->category))
                                    @case('fiksi')
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                                        </svg>
                                        @break
                                    @case('teknologi')
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.293 1.293a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414-1.414L7.586 10 5.293 7.707a1 1 0 010-1.414zM11 12a1 1 0 100 2h3a1 1 0 100-2h-3z"/>
                                        </svg>
                                        @break
                                    @case('pendidikan')
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                                        </svg>
                                        @break
                                    @default
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                                        </svg>
                                @endswitch
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="relative overflow-hidden">
            <div class="absolute inset-0 gradient-bg"></div>
            <div class="absolute inset-0 hero-pattern opacity-30"></div>
            <div class="relative max-w-7xl mx-auto py-20 px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2 class="text-4xl sm:text-5xl font-black text-white mb-6">
                        Mulai Membaca <span class="text-yellow-200">Sekarang</span>
                    </h2>
                    <p class="mt-4 text-xl text-orange-100 max-w-2xl mx-auto leading-relaxed">
                        Daftar dan akses ribuan koleksi buku kami
                    </p>
                    <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('register') }}" 
                           class="group inline-flex items-center justify-center px-8 py-4 bg-white text-[#F97A00] text-lg font-bold rounded-2xl shadow-2xl hover:bg-orange-50 transform hover:scale-105 transition-all duration-300">
                            <span>Daftar Gratis</span>
                            <svg class="ml-2 w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </a>
                        <a href="{{ route('books.index') }}" 
                           class="group inline-flex items-center justify-center px-8 py-4 bg-orange-600 text-white text-lg font-bold rounded-2xl shadow-2xl hover:bg-orange-700 transform hover:scale-105 transition-all duration-300">
                            <span>Lihat Koleksi</span>
                            <svg class="ml-2 w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
            <div class="text-center mb-16">
                <h2 class="text-4xl sm:text-5xl font-black text-gray-900 mb-4">
                    Fitur <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#F97A00] to-orange-600">Perpustakaan Digital</span>
                </h2>
                <p class="mt-4 max-w-3xl mx-auto text-gray-600 text-xl leading-relaxed">
                    Kemudahan akses perpustakaan untuk siswa dan guru
                </p>
            </div>
        
            <div class="grid gap-8 md:grid-cols-2">
                <!-- Siswa Card -->
                <div class="group bg-white p-8 rounded-3xl shadow-xl border border-gray-100 card-hover">
                    <div class="flex items-center mb-6">
                        <div class="bg-gradient-to-br from-[#F97A00] to-orange-600 p-4 rounded-2xl text-white transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3 class="ml-6 text-2xl font-bold text-gray-900 group-hover:text-[#F97A00] transition-colors">Untuk Siswa</h3>
                    </div>
                    <ul class="space-y-4 text-gray-700">
                        <li class="flex items-start">
                            <div class="bg-green-100 p-1 rounded-full mr-4 mt-1 flex-shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="font-medium">Peminjaman Maksimal 1 Buku per Transaksi</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-green-100 p-1 rounded-full mr-4 mt-1 flex-shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="font-medium">Memberikan ulasan dan rating buku</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-green-100 p-1 rounded-full mr-4 mt-1 flex-shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="font-medium">Melihat Riwayat peminjaman</span>
                        </li>
                    </ul>
                </div>

                 <!-- Guru Card -->
                <div class="group bg-white p-8 rounded-3xl shadow-xl border border-gray-100 card-hover">
                    <div class="flex items-center mb-6">
                        <div class="bg-gradient-to-br from-[#F97A00] to-orange-600 p-4 rounded-2xl text-white transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3 class="ml-6 text-2xl font-bold text-gray-900 group-hover:text-[#F97A00] transition-colors">Untuk Guru</h3>
                    </div>
                    <ul class="space-y-4 text-gray-700">
                        <li class="flex items-start">
                            <div class="bg-green-100 p-1 rounded-full mr-4 mt-1 flex-shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="font-medium">Peminjaman lebih dari 1 buku untuk keperluan pembelajaran</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-green-100 p-1 rounded-full mr-4 mt-1 flex-shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="font-medium">Dapat melakukan PO buku untuk keperluan Pembelajaran</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-green-100 p-1 rounded-full mr-4 mt-1 flex-shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="font-medium">Memberikan ulasan dan rating buku</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-green-100 p-1 rounded-full mr-4 mt-1 flex-shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="font-medium">Melihat Riwayat peminjaman</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="md:col-span-2">
                        <div class="flex items-center mb-4">
                            <div class="mr-4">
        <img src="{{ asset('storage/images/logo.png') }}" 
             alt="Logo SMKN 40" 
             class="mx-auto h-[80px] w-auto mb-4">
    </div>
                            <div>
                                <h3 class="text-2xl font-bold ">Perpustakaan SMKN 40</h3>
                                <p class="text-gray-400">Jakarta</p>
                            </div>
                        </div>
                        <p class="text-gray-400 leading-relaxed mb-6 max-w-md">
                            Menyediakan akses ke ribuan koleksi buku digital dan fisik untuk mendukung pembelajaran dan pengembangan diri siswa dan guru.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-4 text-[#F97A00]">Layanan</h4>
                        <ul class="space-y-3">
                            <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition-colors">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="text-gray-400 hover:text-white transition-colors">Daftar</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="border-t border-gray-800     pt-8">
                    <div class="flex flex-col md:flex-row justify-between items-center">
                        <p class="text-gray-400 text-sm">
                            © 2025 Perpustakaan SMKN 40 Jakarta. All rights reserved.
                        </p>
                        <div class="flex space-x-6 mt-4 md:mt-0">
                            <a class="text-gray-400 hover:text-white text-sm transition-colors">Kebijakan Privasi</a>
                            <a class="text-gray-400 hover:text-white text-sm transition-colors">Syarat & Ketentuan</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>