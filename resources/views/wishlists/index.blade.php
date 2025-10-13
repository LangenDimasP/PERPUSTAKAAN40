@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('user.dashboard') }}" class="text-gray-600 hover:text-[#F97A00]">Beranda</a>
            </li>
            @php
                $referer = request()->headers->get('referer');
                // Cek agar tidak looping ke wishlist sendiri
                $isFromWishlist = $referer && Str::contains($referer, route('wishlists.index'));
            @endphp
            @if($referer && !$isFromWishlist)
                <li>
                    <div class="flex items-center">
                        <span class="text-gray-400 mx-2">/</span>
                        <a href="{{ $referer }}" class="text-gray-600 hover:text-[#F97A00]">Sebelumnya</a>
                    </div>
                </li>
            @endif
            <li>
                <div class="flex items-center">
                    <span class="text-gray-400 mx-2">/</span>
                    <span class="text-[#F97A00] font-medium">Wishlist Saya</span>
                </div>
            </li>
        </ol>
    </nav>

    @if($wishlists->count() > 0)
        <!-- Skeleton Loading Cards -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 hidden" id="wishlistSkeleton">
            @for ($i = 0; $i < 10; $i++)
                <div class="skeleton bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="relative aspect-[2/3] overflow-hidden bg-gray-200 animate-pulse"></div>
                    <div class="p-4 space-y-2">
                        <div class="h-5 bg-gray-200 rounded w-3/4 animate-pulse"></div>
                        <div class="h-4 bg-gray-200 rounded w-1/2 animate-pulse"></div>
                        <div class="flex items-center space-x-1">
                            <div class="h-4 bg-gray-200 rounded w-16 animate-pulse"></div>
                            <div class="h-4 bg-gray-200 rounded w-8 animate-pulse"></div>
                        </div>
                        <div class="h-10 bg-gray-200 rounded-lg animate-pulse"></div>
                    </div>
                </div>
            @endfor
        </div>

        <!-- Wishlist Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6" id="wishlistGrid">
            @foreach($wishlists as $wishlist)
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden group animate-fadeInUp">
                    <!-- Book Cover -->
                    <div class="relative aspect-[2/3] overflow-hidden bg-orange-50">
                        @if($wishlist->book->cover_image)
                            <img src="{{ asset('storage/' . $wishlist->book->cover_image) }}" 
                                 alt="{{ $wishlist->book->title }}"
                                 class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center">
                                <svg class="w-16 h-16 text-orange-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        @endif
                        
                        <!-- Wishlist Button -->
                        <button 
                            onclick="toggleWishlist({{ $wishlist->book->id }})"
                            class="absolute top-2 right-2 p-2 bg-white rounded-full shadow-md hover:bg-gray-100 transition-colors"
                        >
                            <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <!-- Status Badge -->
                        <div class="absolute bottom-2 left-2">
                            @if($wishlist->book->available_copies > 0)
                                <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-lg">
                                    Tersedia
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-lg">
                                    Tidak Tersedia
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Book Info -->
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 mb-1 truncate">{{ $wishlist->book->title }}</h3>
                        <p class="text-sm text-gray-600 mb-2 truncate">{{ $wishlist->book->author }}</p>
                        
                        <!-- Rating -->
                        <div class="flex items-center mb-3">
                            <div class="flex text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= ($wishlist->book->reviews->avg('rating') ?: 0))
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-gray-300 fill-current" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                        </svg>
                                    @endif
                                @endfor
                            </div>
                            <span class="text-xs text-gray-500 ml-1">({{ $wishlist->book->reviews->count() }})</span>
                        </div>

                        <a href="{{ route('books.show', $wishlist->book) }}" 
                           class="block w-full text-center bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
            <svg class="w-16 h-16 text-orange-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Wishlist Kosong</h3>
            <p class="text-gray-600 mb-6">Anda belum menambahkan buku ke wishlist</p>
            <a href="{{ route('books.index') }}" 
               class="inline-flex items-center px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-xl transition-colors">
                Jelajahi Koleksi Buku
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    @endif
</div>

@push('scripts')
<style>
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
</style>

<script>
function toggleWishlist(bookId) {
    fetch(`/wishlists/${bookId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'removed') {
            // Remove the book card from the view with animation
            const card = document.querySelector(`[onclick="toggleWishlist(${bookId})"]`).closest('.bg-white');
            card.classList.add('opacity-0', 'scale-95');
            setTimeout(() => {
                card.remove();
                // If no more books, show empty state
                if (document.querySelectorAll('.bg-white').length === 0) {
                    location.reload();
                }
            }, 300);
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const wishlistSkeleton = document.getElementById('wishlistSkeleton');
    const wishlistGrid = document.getElementById('wishlistGrid');

    function showSkeletonLoading() {
        wishlistSkeleton.classList.remove('hidden');
        if (wishlistGrid) wishlistGrid.classList.add('hidden');
    }

    function hideSkeletonLoading() {
        wishlistSkeleton.classList.add('hidden');
        if (wishlistGrid) wishlistGrid.classList.remove('hidden');
    }

    // Show skeleton loading initially if there are wishlists
    @if($wishlists->count() > 0)
        showSkeletonLoading();

        // Simulate data loading (remove in production)
        setTimeout(() => {
            hideSkeletonLoading();
        }, 1000); // Adjust delay as needed
    @endif
});
</script>
@endpush
@endsection