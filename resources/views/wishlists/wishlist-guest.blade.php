@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ url('/') }}" class="text-gray-600 hover:text-[#F97A00]">Beranda</a>
            </li>
            <li>
                <div class="flex items-center">
                    <span class="text-gray-400 mx-2">/</span>
                    <span class="text-[#F97A00] font-medium">Wishlist Saya</span>
                </div>
            </li>
        </ol>
    </nav>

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
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6" id="wishlistGrid"></div>

    <!-- Empty State -->
    <div id="emptyState" class="bg-white rounded-2xl shadow-xl p-8 text-center hidden">
        <svg class="w-16 h-16 text-orange-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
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
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px);}
    to { opacity: 1; transform: translateY(0);}
}
.animate-fadeInUp { animation: fadeInUp 0.6s ease-out; }
.grid > div:nth-child(1) { animation-delay: 0.1s; }
.grid > div:nth-child(2) { animation-delay: 0.2s; }
.grid > div:nth-child(3) { animation-delay: 0.3s; }
.grid > div:nth-child(4) { animation-delay: 0.4s; }
.grid > div:nth-child(5) { animation-delay: 0.5s; }
</style>

<script>
function renderStars(rating) {
    rating = Math.round((rating || 0) * 2) / 2;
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

function renderWishlistCard(book) {
    if (!book) return '';
    return `
    <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden group animate-fadeInUp">
        <div class="relative aspect-[2/3] overflow-hidden bg-orange-50">
            ${book.cover_image ? 
                `<img src="${book.cover_image}" alt="${book.title}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">`
                :
                `<div class="absolute inset-0 flex items-center justify-center">
                    <svg class="w-16 h-16 text-orange-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>`
            }
            <button onclick="removeFromGuestWishlist('${book.id}')" class="absolute top-2 right-2 p-2 bg-white rounded-full shadow-md hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                </svg>
            </button>
            <div class="absolute bottom-2 left-2">
                ${book.available_copies > 0 ?
                    `<span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-lg">Tersedia</span>`
                    :
                    `<span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-lg">Tidak Tersedia</span>`
                }
            </div>
        </div>
        <div class="p-4">
            <h3 class="font-semibold text-gray-800 mb-1 truncate">${book.title}</h3>
            <p class="text-sm text-gray-600 mb-2 truncate">${book.author || ''}</p>
            <div class="flex items-center mb-3">
                <div class="flex text-yellow-400">${renderStars(book.rating)}</div>
                <span class="text-xs text-gray-500 ml-1">(${book.rating_count || 0})</span>
            </div>
            <a href="/books/${book.id}" class="block w-full text-center bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                Lihat Detail
            </a>
        </div>
    </div>
    `;
}

function removeFromGuestWishlist(bookId) {
    let guestWishlist = JSON.parse(localStorage.getItem('guest_wishlist') || '[]');
    guestWishlist = guestWishlist.filter(id => id != bookId);
    localStorage.setItem('guest_wishlist', JSON.stringify(guestWishlist));
    renderGuestWishlist();
    // Update badge di sidebar
    const badge = document.getElementById('guest-wishlist-count');
    if (badge) {
        badge.textContent = guestWishlist.length;
        if (guestWishlist.length > 0) badge.classList.remove('hidden');
        else badge.classList.add('hidden');
    }
}

function renderGuestWishlist() {
    const wishlistGrid = document.getElementById('wishlistGrid');
    const wishlistSkeleton = document.getElementById('wishlistSkeleton');
    const emptyState = document.getElementById('emptyState');
    wishlistGrid.innerHTML = '';
    wishlistSkeleton.classList.remove('hidden');
    emptyState.classList.add('hidden');

    let guestWishlist = JSON.parse(localStorage.getItem('guest_wishlist') || '[]');
    if (!guestWishlist.length) {
        wishlistSkeleton.classList.add('hidden');
        emptyState.classList.remove('hidden');
        return;
    }

    // Ambil detail buku dari server (bisa batch, di sini satu2)
    Promise.all(guestWishlist.map(id =>
        fetch(`/api/books/${id}`)
            .then(res => res.ok ? res.json() : null)
            .catch(() => null)
    )).then(books => {
        wishlistSkeleton.classList.add('hidden');
        books = books.filter(Boolean);
        if (!books.length) {
            emptyState.classList.remove('hidden');
            return;
        }
        wishlistGrid.innerHTML = books.map(renderWishlistCard).join('');
    });
}

document.addEventListener('DOMContentLoaded', function () {
    renderGuestWishlist();
});
</script>
@endpush
@endsection