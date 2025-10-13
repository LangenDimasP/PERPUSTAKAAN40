@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8">
        {{-- Breadcrumb dinamis --}}
    <nav id="breadcrumb" class="mb-6"></nav>
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Keranjang Buku</h1>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if($cartItems->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <h2 class="text-xl font-semibold mb-2">Keranjang Anda Kosong</h2>
            <p class="text-gray-500 mb-6">Silakan jelajahi koleksi buku dan tambahkan ke keranjang</p>
            <a href="{{ route('books.index') }}" class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-medium px-6 py-3 rounded-lg transition-colors">
                Jelajahi Buku
            </a>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="py-4 px-6 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Buku</th>
                            <th class="py-4 px-6 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Penulis</th>
                            <th class="py-4 px-6 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="py-4 px-6 text-right text-sm font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($cartItems as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="flex items-center space-x-4">
                                        <img src="{{ asset('storage/' . $item->book->cover_image) }}" 
                                             alt="{{ $item->book->title }}" class="w-16 h-20 object-cover rounded">
                                        <div>
                                            <h3 class="font-semibold">{{ $item->book->title }}</h3>
                                            <p class="text-sm text-gray-600">{{ $item->book->author }}</p>
                                            @if(Auth::user()->role === 'teacher')
    <div class="flex items-center mt-2">
        <label class="text-sm mr-2">Qty:</label>
        <input type="number" value="{{ $item->quantity }}" 
               min="1" max="{{ $item->book->available_copies }}" 
               class="quantity-input w-16 px-2 py-1 border rounded" 
               data-cart-id="{{ $item->id }}">
        <button class="update-quantity-btn bg-blue-500 text-white px-3 py-1 rounded text-sm ml-2" 
                data-cart-id="{{ $item->id }}">Update</button>
        <span class="text-red-500 text-sm ml-3 error-message" style="display:none"></span>
    </div>
                                            @else
                                                <p class="text-sm text-gray-500 mt-1">Jumlah: {{ $item->quantity }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-gray-700">
                                    {{ $item->book->author }}
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    @if($item->book->available_copies >= $item->quantity)
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            Stok Tidak Cukup
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-right">
                                    <form action="{{ route('cart.remove', $item) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin ingin menghapus buku ini dari keranjang?')">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-700">
                            Total Buku: <span class="font-semibold">{{ $cartItems->sum('quantity') }}</span>
                        </p>
                        <p class="text-gray-700">
                            Jumlah Item: <span class="font-semibold">{{ $cartItems->count() }}</span>
                        </p>
                        @if(Auth::user()->role === 'student')
                            <p class="text-xs text-gray-500 mt-1">Maksimal 2 buku untuk siswa</p>
                        @endif
                    </div>
                    <form action="{{ route('cart.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-orange-500 border border-transparent rounded-lg font-semibold text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Proses Peminjaman
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update quantity functionality (hanya untuk teacher)
    @if(Auth::user()->role === 'teacher')
        document.querySelectorAll('.update-quantity-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const cartId = this.dataset.cartId;
                const quantityInput = document.querySelector(`.quantity-input[data-cart-id="${cartId}"]`);
                const quantity = parseInt(quantityInput.value, 10);
                const max = parseInt(quantityInput.getAttribute('max'), 10);
                const errorSpan = btn.parentElement.querySelector('.error-message');

                // Reset pesan error
                errorSpan.style.display = 'none';
                errorSpan.textContent = '';

                if (quantity > max) {
                    errorSpan.textContent = 'Jumlah melebihi stok tersedia';
                    errorSpan.style.display = 'inline';
                    quantityInput.value = max;
                    setTimeout(() => {
                        errorSpan.style.display = 'none';
                    }, 3000);
                    return;
                }
                
                fetch(`/cart/${cartId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ quantity: quantity })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // showToast('Quantity berhasil diperbarui', 'success');
                        location.reload(); // Reload untuk update total
                    } else {
                        errorSpan.textContent = 'Gagal memperbarui quantity';
                        errorSpan.style.display = 'inline';
                        setTimeout(() => {
                            errorSpan.style.display = 'none';
                        }, 3000);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    errorSpan.textContent = 'Terjadi kesalahan';
                    errorSpan.style.display = 'inline';
                    setTimeout(() => {
                        errorSpan.style.display = 'none';
                    }, 3000);
                });
            });
        });
    @endif

const breadcrumbDiv = document.getElementById('breadcrumb');
    const ref = document.referrer;
    let breadcrumbHtml = `
        <ol class="flex items-center space-x-2 text-sm text-gray-500">
            <li>
                <a href='{{ route('home') }}' class="hover:text-orange-600">Beranda</a>
            </li>
    `;

    if (ref) {
        // Mapping referrer ke label dan url
        let label = '';
        let url = '';

        // Contoh mapping, tambahkan sesuai kebutuhan
        if (ref.includes('/books')) {
            label = 'Katalog Buku';
            url = '{{ route('books.index') }}';
        } else if (ref.includes('/books/') && !ref.endsWith('/books')) {
            label = 'Detail Buku';
            url = ref;
        } else if (ref.includes('/cart')) {
            label = 'Keranjang Buku';
            url = '{{ route('cart.index') }}';
        } else {
            label = 'Halaman Sebelumnya';
            url = ref;
        }

        if (label && url) {
            breadcrumbHtml += `
                <li>
                    <span class="mx-2">/</span>
                    <a href="${url}" class="hover:text-orange-600">${label}</a>
                </li>
            `;
        }
    }

    breadcrumbHtml += `
        <li>
            <span class="mx-2">/</span>
            <span class="text-orange-600 font-semibold">Keranjang Buku</span>
        </li>
        </ol>
    `;
    breadcrumbDiv.innerHTML = breadcrumbHtml;
});

// Fungsi toast notification (pastikan Anda punya fungsi ini di layout)
function showToast(message, type = 'info') {
    // Implementasi toast sesuai dengan sistem notifikasi Anda
    alert(message); // Placeholder - ganti dengan toast library yang Anda gunakan
}
</script>
@endsection