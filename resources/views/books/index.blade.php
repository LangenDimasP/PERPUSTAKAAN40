@extends('layouts.app')

@section('content')
<!-- Main Container with Responsive Padding -->
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-10">
    <!-- Skeleton Loading State -->
    <div id="skeletonLoader" class="animate-pulse">
        <!-- Breadcrumb Skeleton -->
        <div class="h-4 bg-gray-200 rounded w-48 mb-4"></div>
        
        <!-- Page Title Skeleton -->
        <div class="h-8 bg-gray-200 rounded w-64 mb-6 sm:mb-8"></div>

        <!-- Filter Section Skeleton -->
        <div class="mb-8">
            <div class="flex flex-wrap gap-4 items-center">
                <div class="h-11 bg-gray-200 rounded-lg w-48"></div>
                <div class="flex space-x-3">
                    <div class="h-11 bg-gray-200 rounded-lg w-32"></div>
                    <div class="h-11 bg-gray-200 rounded-lg w-32"></div>
                </div>
            </div>
        </div>

        <!-- Book Grid Skeleton -->
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 md:gap-8">
            @for ($i = 0; $i < 8; $i++)
            <div class="book-card-skeleton">
                <div class="aspect-[2/3] bg-gray-200 rounded-xl mb-4"></div>
                <div class="space-y-2 px-1">
                    <div class="h-5 bg-gray-200 rounded w-full"></div>
                    <div class="h-4 bg-gray-200 rounded w-3/4"></div>
                    <div class="h-3 bg-gray-200 rounded w-1/2"></div>
                </div>
            </div>
            @endfor
        </div>
    </div>

    <!-- Actual Content (Initially Hidden) -->
    <div id="actualContent" class="hidden">
        <!-- Breadcrumb -->
        <nav id="breadcrumb" class="text-md text-gray-500 mb-4" aria-label="Breadcrumb"></nav>
        
        <!-- Page Title -->
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-6 sm:mb-8">Koleksi Buku</h1>

        <!-- Category Filter Section - Enhanced with TailwindCSS -->
        <div class="mb-8">
            <div class="flex flex-wrap gap-4 items-center">
                <!-- Category Dropdown - Enhanced -->
                <div class="relative">
                    <select id="categoryFilter" onchange="updateFilters()" 
                            class="appearance-none px-4 py-2.5 pr-10 rounded-lg border-2 border-gray-200 bg-white hover:border-[#F97A00] focus:border-[#F97A00] focus:ring-2 focus:ring-[#F97A00]/20 focus:outline-none transition-all duration-200 cursor-pointer shadow-sm text-gray-700 font-medium">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                        </svg>
                    </div>
                </div>

                <!-- Sort Buttons - Enhanced -->
                <div class="flex space-x-3">
                    <button onclick="updateFilters('rating')" 
                            class="px-4 py-2.5 rounded-lg font-medium transition-all duration-200 shadow-sm {{ request('sort') === 'rating' ? 'bg-[#F97A00] text-white hover:bg-[#E06A00]' : 'bg-white border-2 border-gray-200 text-gray-700 hover:border-[#F97A00] hover:text-[#F97A00]' }}">
                        <span class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                            Terpopuler
                        </span>
                    </button>
                    <button onclick="updateFilters('newest')" 
                            class="px-4 py-2.5 rounded-lg font-medium transition-all duration-200 shadow-sm {{ request('sort') === 'newest' ? 'bg-[#F97A00] text-white hover:bg-[#E06A00]' : 'bg-white border-2 border-gray-200 text-gray-700 hover:border-[#F97A00] hover:text-[#F97A00]' }}">
                        <span class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Terbaru
                        </span>
                    </button>
                </div>

                <!-- Active Filters - Enhanced -->
                @if(request('sort') || request('category'))
                    <div class="flex flex-wrap items-center gap-2 mt-2 sm:mt-0">
                        <span class="text-sm text-gray-500 font-medium">Filter aktif:</span>
                        @if(request('category'))
                            <span class="px-3 py-1.5 rounded-full bg-[#F97A00]/10 text-[#F97A00] text-sm font-medium flex items-center">
                                Kategori: {{ request('category') }}
                                <button onclick="removeFilter('category')" class="ml-1.5 text-[#F97A00] hover:text-[#E06A00] focus:outline-none" aria-label="Remove category filter">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </span>
                        @endif
                        @if(request('sort'))
                            <span class="px-3 py-1.5 rounded-full bg-[#F97A00]/10 text-[#F97A00] text-sm font-medium flex items-center">
                                {{ request('sort') === 'rating' ? 'Terpopuler' : 'Terbaru' }}
                                <button onclick="removeFilter('sort')" class="ml-1.5 text-[#F97A00] hover:text-[#E06A00] focus:outline-none" aria-label="Remove sort filter">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 md:gap-8">
            @foreach ($books as $book)
            <div class="book-card group cursor-pointer transform transition-all duration-300 hover:-translate-y-1" onclick="showBookDetail({{ $book->id }})">
                <div class="aspect-[2/3] overflow-hidden rounded-xl shadow-md hover:shadow-xl transition-all duration-300 bg-white">
                    <div class="relative w-full h-full overflow-hidden">
                        <img src="{{ asset('storage/' . $book->cover_image) }}"
                             alt="{{ $book->title }}"
                             onerror="this.onerror=null; this.src='{{ asset('images/default-book.png') }}'"
                             class="w-full h-full object-cover transform transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#F97A00] text-white">
                                {{ number_format($book->average_rating, 1) }}
                                <svg class="w-3 h-3 ml-1 fill-current" viewBox="0 0 20 20">
                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 space-y-2 px-1">
                    <h3 class="font-bold text-base sm:text-lg leading-tight text-gray-800 truncate group-hover:text-[#F97A00] transition-colors duration-200">{{ $book->title }}</h3>
                    <div class="flex flex-col gap-1">
                        <div class="flex flex-row items-center justify-between">
                            <span class="truncate block max-w-[90px] sm:max-w-[120px] text-sm text-gray-600 font-medium">{{ $book->author }}</span>
                            <span class="text-gray-500 text-xs flex-shrink-0 ml-2">{{ $book->publication_year }}</span>
                        </div>
                        <div class="flex items-center mt-1">
                            <div class="flex text-[#F97A00] flex-shrink-0">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $book->average_rating)
                                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 fill-current" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                        </svg>
                                    @else
                                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 fill-current text-gray-300" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                        </svg>
                                    @endif
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination Section - Added -->
        <div class="mt-12 flex justify-center">
            {{ $books->links('pagination::tailwind') }}
        </div>

        <!-- Empty State - Added -->
        @if(count($books) === 0)
        <div class="flex flex-col items-center justify-center py-12 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Tidak ada buku ditemukan</h3>
            <p class="text-gray-500 mb-6">Coba ubah filter pencarian Anda</p>
            <button onclick="removeAllFilters()" class="px-4 py-2 bg-[#F97A00] text-white rounded-lg hover:bg-[#E06A00] transition-colors duration-200">
                Reset Filter
            </button>
        </div>
        @endif
    </div>

    <!-- Modal Detail Buku - Enhanced with TailwindCSS -->
    <div id="bookDetailModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-50 overflow-auto transition-opacity duration-300">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl mx-auto transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
                <!-- Modal Skeleton Loading -->
                <div id="modalSkeleton" class="hidden animate-pulse p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div class="h-6 bg-gray-200 rounded w-32"></div>
                        <div class="h-6 w-6 bg-gray-200 rounded"></div>
                    </div>
                    <div class="flex flex-col md:flex-row">
                        <div class="w-full md:w-1/3 mb-6 md:mb-0">
                            <div class="aspect-[2/3] bg-gray-200 rounded-xl"></div>
                        </div>
                        <div class="w-full md:w-2/3 md:pl-8 space-y-4">
                            <div class="h-8 bg-gray-200 rounded w-3/4"></div>
                            <div class="h-5 bg-gray-200 rounded w-1/2"></div>
                            <div class="space-y-2">
                                <div class="h-4 bg-gray-200 rounded w-full"></div>
                                <div class="h-4 bg-gray-200 rounded w-full"></div>
                                <div class="h-4 bg-gray-200 rounded w-2/3"></div>
                            </div>
                            <div class="h-32 bg-gray-200 rounded"></div>
                        </div>
                    </div>
                </div>

                <!-- Modal Actual Content -->
                <div id="modalActualContent">
                    <!-- Header Modal -->
                    <div class="flex justify-between items-center p-5 border-b border-gray-100">
                        <h3 class="text-xl font-bold text-gray-800">Detail Buku</h3>
                        <button onclick="closeModal()" class="text-gray-400 hover:text-[#F97A00] transition-colors duration-200 focus:outline-none" aria-label="Close modal">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Content Modal -->
                    <div class="flex flex-col md:flex-row p-6">
                        <!-- Cover Buku -->
                        <div class="w-full md:w-1/3 mb-6 md:mb-0">
                            <div class="aspect-[2/3] overflow-hidden rounded-xl shadow-lg relative group">
                                <img id="modalBookCover" 
                                     src="" 
                                     alt="Cover Buku"
                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                        </div>

                        <!-- Informasi Buku -->
                        <div class="w-full md:w-2/3 md:pl-8 space-y-5">
                            <h2 id="modalBookTitle" class="text-2xl md:text-3xl font-bold text-gray-800 leading-tight truncate max-w-full sm:max-w-[400px] md:max-w-[500px] whitespace-nowrap overflow-hidden"></h2>

                            <div class="flex flex-wrap gap-3 items-center">
                                <div class="flex items-center text-[#F97A00]">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                    </svg>
                                    <span class="ml-1 font-bold" id="modalBookRating"></span>
                                </div>
                                <span class="h-4 w-px bg-gray-300"></span>
                                <span class="text-gray-600 text-sm">Kategori: <span class="font-medium text-gray-800" id="modalBookCategory"></span></span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-600">
                                <div class="space-y-1">
                                    <p class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <span class="font-medium text-gray-700">Penulis:</span> 
                                        <span id="modalBookAuthor" class="ml-1 truncate block w[100px]"></span>
                                    </p>
                                    <p class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        <span class="font-medium text-gray-700">Penerbit:</span> 
                                        <span id="modalBookPublisher" class="ml-1 truncate block w[100px]"></span>
                                    </p>
                                </div>
                                <div class="space-y-1">
                                    <p class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span class="font-medium text-gray-700">Tahun Terbit:</span> 
                                        <span id="modalBookYear" class="ml-1"></span>
                                    </p>
                                    <p class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                                        </svg>
                                        <span class="font-medium text-gray-700">ISBN:</span> 
                                        <span id="modalBookIsbn" class="ml-1"></span>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="pt-2">
                                <h3 class="font-bold text-gray-800 mb-2">Sinopsis:</h3>
                                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                                    <p id="modalBookSynopsis" class="text-gray-600 leading-relaxed truncate block w[400px]"></p>
                                </div>
                            </div>
                            
                            <div class="flex justify-end pt-4">
                                <a id="modalDetailLink" href="" 
                                   class="inline-flex items-center px-5 py-2.5 rounded-lg bg-[#F97A00] text-white font-medium hover:bg-[#E06A00] transition-colors duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-[#F97A00]/50">
                                    <span>Lihat Detail Lengkap</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Show content after page load
document.addEventListener('DOMContentLoaded', function() {
    // Simulate loading time (remove this in production or adjust as needed)
    setTimeout(function() {
        document.getElementById('skeletonLoader').classList.add('hidden');
        document.getElementById('actualContent').classList.remove('hidden');
        
        // Fade in animation
        document.getElementById('actualContent').style.opacity = '0';
        setTimeout(function() {
            document.getElementById('actualContent').style.transition = 'opacity 0.5s ease-in-out';
            document.getElementById('actualContent').style.opacity = '1';
        }, 10);
    }, 800); // Adjust loading time as needed
    
    const bookCovers = document.querySelectorAll('.book-card img');
    bookCovers.forEach(img => {
        img.addEventListener('load', function() {
            this.classList.add('loaded');
        });
    });
        const breadcrumbDiv = document.getElementById('breadcrumb');
    const ref = document.referrer;
    let breadcrumbHtml = `
        <ol class="list-reset flex">
            <li>
                <a href="{{ route('user.dashboard') }}" class="text-gray-600 hover:text-[#F97A00]">Beranda</a>
            </li>
    `;

    if (ref) {
        let label = '';
        let url = '';

        // Mapping referrer ke label dan url
        if (ref.includes('/cart')) {
            label = 'Keranjang Buku';
            url = '{{ route('cart.index') }}';
        } else if (ref.includes('/books/') && !ref.endsWith('/books')) {
            label = 'Detail Buku';
            url = ref;
        } else if (ref.includes('/books')) {
            label = 'Katalog Buku';
            url = '{{ route('books.index') }}';
        } else {
            label = 'Halaman Sebelumnya';
            url = ref;
        }

        if (label && url) {
            breadcrumbHtml += `
                <li><span class="mx-2">/</span></li>
                <li><a href="${url}" class="hover:text-[#F97A00]">${label}</a></li>
            `;
        }
    }

    breadcrumbHtml += `
        <li><span class="mx-2">/</span></li>
        <li class="text-primary font-semibold">Katalog Buku</li>
        </ol>
    `;
    breadcrumbDiv.innerHTML = breadcrumbHtml;
});

function updateFilters(sort = null) {
    const category = document.getElementById('categoryFilter').value;
    const currentSort = sort || '{{ request('sort') }}';
    
    // Build query parameters
    const params = new URLSearchParams();
    if (category) params.set('category', category);
    if (currentSort) params.set('sort', currentSort);
    
    // Redirect with new filters
    window.location.href = '{{ route('books.index') }}' + (params.toString() ? '?' + params.toString() : '');
}

function removeFilter(type) {
    const params = new URLSearchParams(window.location.search);
    params.delete(type);
    params.delete('page'); // Reset pagination when removing filters
    
    window.location.href = '{{ route('books.index') }}' + (params.toString() ? '?' + params.toString() : '');
}

function removeAllFilters() {
    window.location.href = '{{ route('books.index') }}';
}

// Enhanced modal animation with loading state
function showBookDetail(bookId) {
    const modal = document.getElementById('bookDetailModal');
    const modalContent = document.getElementById('modalContent');
    const modalSkeleton = document.getElementById('modalSkeleton');
    const modalActualContent = document.getElementById('modalActualContent');
    
    // Prevent background scroll
    document.body.classList.add('overflow-hidden');
    
    // Show modal with skeleton
    modal.classList.remove('hidden');
    modalSkeleton.classList.remove('hidden');
    modalActualContent.classList.add('hidden');
    
    // Trigger reflow for animation
    void modal.offsetWidth;
    
    // Animate in
    setTimeout(() => {
        modalContent.classList.remove('scale-95', 'opacity-0');
        modalContent.classList.add('scale-100', 'opacity-100');
    }, 10);
    
    fetch(`/api/books/${bookId}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(book => {
            console.log('Book data:', book); // Untuk debugging
            
            // Update gambar dengan proper error handling
            const modalCover = document.getElementById('modalBookCover');
            modalCover.src = book.cover_image;
            modalCover.onerror = function() {
                this.src = "{{ asset('images/default-book-cover.jpg') }}";
            };

            // Update informasi buku lainnya
            document.getElementById('modalBookTitle').textContent = book.title;
            document.getElementById('modalBookAuthor').textContent = book.author;
            document.getElementById('modalBookRating').textContent = book.average_rating ? Number(book.average_rating).toFixed(1) : '-';
            document.getElementById('modalBookCategory').textContent = book.category ? book.category : '-';
            document.getElementById('modalBookPublisher').textContent = book.publisher;
            document.getElementById('modalBookYear').textContent = book.publication_year;
            document.getElementById('modalBookIsbn').textContent = book.isbn;
            document.getElementById('modalBookSynopsis').textContent = book.synopsis;
            document.getElementById('modalDetailLink').href = `/books/${book.id}`;
            
            // Hide skeleton and show content
            setTimeout(() => {
                modalSkeleton.classList.add('hidden');
                modalActualContent.classList.remove('hidden');
            }, 500);
        })
        .catch(error => {
            closeModal();
            alert('Terjadi kesalahan saat memuat detail buku');
        });
}

function closeModal() {
    const modal = document.getElementById('bookDetailModal');
    const modalContent = document.getElementById('modalContent');
    
    // Allow background scroll again
    document.body.classList.remove('overflow-hidden');
    
    // Animate out
    modalContent.classList.remove('scale-100', 'opacity-100');
    modalContent.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Tambahkan event listener untuk close modal dengan klik di luar
document.addEventListener('click', function(event) {
    const modal = document.getElementById('bookDetailModal');
    const modalContent = document.getElementById('modalContent');
    
    if (event.target === modal) {
        closeModal();
    }
});

// Add keyboard support for modal
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});
</script>

<!-- Add this to your <head> section or in a style tag -->
<style>
/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* Skeleton animation */
@keyframes shimmer {
    0% {
        background-position: -468px 0;
    }
    100% {
        background-position: 468px 0;
    }
}

.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: .5;
    }
}
</style>
@endpush