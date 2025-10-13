@extends('layouts.app')

@section('content')
<div class="min-h-screen py-8">
    <div class="container mx-auto px-4">
        <!-- Header Section -->
        <div class="mb-8">
            <!-- Category Header -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border border-orange-100">
                <div class="flex items-center mb-4">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-orange-500 to-orange-600 rounded-full mr-4 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 50 50" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 3C7.449219 3 7 3.449219 7 4L7 30C7 30.554688 7.449219 31 8 31L13 31C13.554688 31 14 30.554688 14 30L14 4C14 3.449219 13.554688 3 13 3 Z M 17 3C16.449219 3 16 3.449219 16 4L16 30C16 30.554688 16.449219 31 17 31L22 31C22.554688 31 23 30.554688 23 30L23 4C23 3.449219 22.554688 3 22 3 Z M 9.5 7L11.5 7C12.054688 7 12.5 7.449219 12.5 8C12.5 8.550781 12.054688 9 11.5 9L9.5 9C8.945313 9 8.5 8.550781 8.5 8C8.5 7.449219 8.945313 7 9.5 7 Z M 18.5 7L20.5 7C21.054688 7 21.5 7.449219 21.5 8C21.5 8.550781 21.054688 9 20.5 9L18.5 9C17.945313 9 17.5 8.550781 17.5 8C17.5 7.449219 17.945313 7 18.5 7 Z M 37.59375 8.4375L32.75 9.59375C32.492188 9.65625 32.265625 9.804688 32.125 10.03125C32.066406 10.125 32.023438 10.238281 32 10.34375L32 10C32 9.449219 31.554688 9 31 9L26 9C25.449219 9 25 9.449219 25 10L25 30C25 30.554688 25.449219 31 26 31L31 31C31.554688 31 32 30.554688 32 30L32 10.78125L36.8125 30.25C36.921875 30.710938 37.328125 31.03125 37.78125 31.03125C37.855469 31.03125 37.921875 31.015625 38 31L42.875 29.84375C43.132813 29.78125 43.359375 29.632813 43.5 29.40625C43.640625 29.179688 43.6875 28.914063 43.625 28.65625L38.8125 9.1875C38.683594 8.648438 38.128906 8.308594 37.59375 8.4375 Z M 36.96875 12.78125C37.351563 12.847656 37.6875 13.128906 37.78125 13.53125C37.90625 14.070313 37.566406 14.625 37.03125 14.75L36.0625 14.96875C35.984375 14.988281 35.917969 15 35.84375 15C35.390625 15 34.953125 14.679688 34.84375 14.21875C34.71875 13.679688 35.058594 13.15625 35.59375 13.03125L36.5625 12.8125C36.695313 12.78125 36.839844 12.757813 36.96875 12.78125 Z M 28 13L29 13C29.554688 13 30 13.449219 30 14C30 14.550781 29.554688 15 29 15L28 15C27.445313 15 27 14.550781 27 14C27 13.449219 27.445313 13 28 13 Z M 39.53125 24.46875C40.066406 24.347656 40.621094 24.679688 40.75 25.21875C40.875 25.753906 40.539063 26.28125 40 26.40625L39.03125 26.65625C38.953125 26.675781 38.855469 26.6875 38.78125 26.6875C38.328125 26.6875 37.921875 26.367188 37.8125 25.90625C37.6875 25.371094 38.023438 24.8125 38.5625 24.6875 Z M 9.5 25L11.5 25C12.054688 25 12.5 25.449219 12.5 26C12.5 26.550781 12.054688 27 11.5 27L9.5 27C8.945313 27 8.5 26.550781 8.5 26C8.5 25.449219 8.945313 25 9.5 25 Z M 18.5 25L20.5 25C21.054688 25 21.5 25.449219 21.5 26C21.5 26.550781 21.054688 27 20.5 27L18.5 27C17.945313 27 17.5 26.550781 17.5 26C17.5 25.449219 17.945313 25 18.5 25 Z M 28 25L29 25C29.554688 25 30 25.445313 30 26C30 26.554688 29.554688 27 29 27L28 27C27.445313 27 27 26.554688 27 26C27 25.445313 27.445313 25 28 25 Z M 3 32C2.449219 32 2 32.445313 2 33L2 36C2 36.554688 2.449219 37 3 37L47 37C47.554688 37 48 36.554688 48 36L48 33C48 32.445313 47.554688 32 47 32 Z M 6 39L6 44.5C6 45.878906 7.121094 47 8.5 47C9.878906 47 11 45.878906 11 44.5L11 39 Z M 39 39L39 44.5C39 45.878906 40.121094 47 41.5 47C42.878906 47 44 45.878906 44 44.5L44 39Z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">Kategori: {{ $category }}</h1>
                        <p class="text-gray-600">Temukan koleksi buku terbaik dalam kategori ini</p>
                    </div>
                </div>

                @if(!$books->isEmpty())
                    <div class="flex items-center text-sm text-gray-500">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        {{ $books->total() }} buku ditemukan
                    </div>
                @endif
            </div>
        </div>

        <nav class="flex items-center space-x-2 text-md text-gray-600 mb-6">
            <a href="{{ route('books.categories') }}" class="hover:text-[#F97A00] transition-colors duration-200">
                Kategori
            </a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
            </svg>
            <span class="text-[#F97A00] font-medium">{{ $category }}</span>
        </nav>

        <!-- Books Content -->
        @if($books->isEmpty())
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center border border-orange-100">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-semibold text-gray-600 mb-3">Tidak Ada Buku</h3>
                <p class="text-gray-500 mb-6">Belum ada buku yang tersedia di kategori "{{ $category }}" saat ini.</p>
                <a href="{{ route('books.categories') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-full hover:from-orange-600 hover:to-orange-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Kategori
                </a>
            </div>
        @else
            <!-- Skeleton Loading Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8 hidden" id="bookSkeleton">
                @for ($i = 0; $i < 8; $i++)
                    <div class="skeleton bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="relative p-6 pb-4">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 w-16 h-20 bg-gray-200 rounded-lg overflow-hidden animate-pulse"></div>
                                <div class="flex-1 min-w-0 space-y-2">
                                    <div class="h-5 bg-gray-200 rounded w-3/4 animate-pulse"></div>
                                    <div class="h-4 bg-gray-200 rounded w-1/2 animate-pulse"></div>
                                    <div class="h-4 bg-gray-200 rounded w-1/3 animate-pulse"></div>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 pb-6">
                            <div class="w-full h-px bg-gray-200 mb-4 animate-pulse"></div>
                            <div class="h-10 bg-gray-200 rounded-full animate-pulse"></div>
                        </div>
                    </div>
                @endfor
            </div>

            <!-- Books Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8" id="bookGrid">
                @foreach($books as $book)
                    <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-orange-100 overflow-hidden animate-fadeInUp">
                        <!-- Book Cover Section -->
                        <div class="relative p-6 pb-4">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 w-16 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg overflow-hidden shadow-md group-hover:shadow-lg transition-shadow duration-300">
                                    @if($book->cover_image)
                                        <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                             alt="{{ $book->title }}" 
                                             class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="flex items-center justify-center h-full">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Book Info -->
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-gray-800 text-sm mb-1 group-hover:text-orange-600 transition-colors duration-300 truncate max-w-[150px]">{{ $book->title }}</h3>
                                    
                                    <p class="text-xs text-gray-500 mb-2 truncate max-w-[150px]">
                                        <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        {{ $book->author }}
                                    </p>
                                    
                                    <!-- Category Badge -->
                                    <span class="inline-block px-2 py-1 bg-orange-100 text-orange-600 text-xs font-medium rounded-full">
                                        {{ $category }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Section -->
                        <div class="px-6 pb-6">
                            <div class="w-full h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent mb-4"></div>
                            <a href="{{ route('books.show', $book) }}" 
                               class="w-full inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-orange-500 to-orange-600 text-white text-sm font-semibold rounded-full hover:from-orange-600 hover:to-orange-700 transition-all duration-300 transform hover:scale-105 shadow-md group-hover:shadow-lg">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat Detail
                            </a>
                        </div>
                        
                        <!-- Hover Effect Border -->
                        <div class="absolute inset-0 border-2 border-orange-500 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                {{ $books->links('pagination::tailwind') }}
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

/* Custom pagination styles */
.pagination {
    @apply flex items-center space-x-2;
}

.pagination .page-link {
    @apply px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-orange-50 hover:text-orange-600 hover:border-orange-300 transition-all duration-200;
}

.pagination .page-item.active .page-link {
    @apply bg-gradient-to-r from-orange-500 to-orange-600 text-white border-orange-500 shadow-md;
}

.pagination .page-item.disabled .page-link {
    @apply text-gray-300 cursor-not-allowed hover:bg-white hover:text-gray-300 hover:border-gray-300;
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

/* Skeleton loading styles */
.skeleton {
    opacity: 0.7;
}

.skeleton .animate-pulse {
    animation: pulse 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bookSkeleton = document.getElementById('bookSkeleton');
    const bookGrid = document.getElementById('bookGrid');
    const pagination = document.querySelector('.mt-8.flex.justify-center');

    function showSkeletonLoading() {
        bookSkeleton.classList.remove('hidden');
        if (bookGrid) bookGrid.classList.add('hidden');
        if (pagination) pagination.classList.add('hidden');
    }

    function hideSkeletonLoading() {
        bookSkeleton.classList.add('hidden');
        if (bookGrid) bookGrid.classList.remove('hidden');
        if (pagination) pagination.classList.remove('hidden');
    }

    // Show skeleton loading initially
    showSkeletonLoading();

    // Simulate data loading (remove in production)
    setTimeout(() => {
        hideSkeletonLoading();
    }, 1000); // Adjust delay as needed
});
</script>
@endsection