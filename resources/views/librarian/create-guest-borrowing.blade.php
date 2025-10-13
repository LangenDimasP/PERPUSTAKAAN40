@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-orange-500 p-6">
            <h1 class="text-2xl font-bold text-white flex items-center">
                <i class="fas fa-user-friends mr-3"></i>
                Peminjaman Buku untuk Tamu
            </h1>
            <p class="text-orange-100 mt-2">Masukkan data tamu dan scan barcode buku</p>
        </div>

        <form id="guestBorrowingForm" action="{{ route('librarian.guest-borrowings.store') }}" method="POST" class="p-6">
            @csrf
            
            <!-- Guest Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Tamu</label>
                    <input type="text" name="name" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                    <input type="tel" name="phone" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
            </div>

            <!-- Book Selection -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Buku yang Dipinjam (Maksimal 2)</label>
                
                <!-- Camera Scanner -->
                <div class="mb-4">
                    <button type="button" id="startScan" 
                            class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors mr-2">
                        <i class="fas fa-camera mr-2"></i>
                        Scan Barcode Buku
                    </button>
                    <button type="button" id="manualInputBtn" 
                            class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                        <i class="fas fa-keyboard mr-2"></i>
                        Masukkan Manual
                    </button>
                    <div id="scanner-container" class="hidden mt-4">
                        <video id="video" width="100%" height="300" class="border rounded-lg"></video>
                        <p class="text-sm text-gray-600 mt-2">Arahkan kamera ke barcode buku</p>
                    </div>
                    <div id="manual-input-container" class="hidden mt-4">
                        <input type="text" id="manualIsbn" placeholder="Masukkan ISBN buku" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 mr-2">
                        <button type="button" id="searchManualBtn" 
                                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-search mr-2"></i>
                            Cari Buku
                        </button>
                    </div>
                </div>

                <!-- Selected Books -->
                <div id="selectedBooks" class="space-y-2">
                    <!-- Books will be added here -->
                </div>
                <input type="hidden" name="book_ids" id="bookIdsInput">
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('librarian.dashboard') }}" 
                   class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                    Batal
                </a>
                <button type="submit" id="submitBtn" disabled
                        class="px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors disabled:opacity-50">
                    Buat Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@zxing/library@0.18.6/umd/index.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const startScanBtn = document.getElementById('startScan');
    const manualInputBtn = document.getElementById('manualInputBtn');
    const scannerContainer = document.getElementById('scanner-container');
    const manualInputContainer = document.getElementById('manual-input-container');
    const searchManualBtn = document.getElementById('searchManualBtn');
    const manualIsbn = document.getElementById('manualIsbn');
    const video = document.getElementById('video');
    const selectedBooks = document.getElementById('selectedBooks');
    const bookIdsInput = document.getElementById('bookIdsInput');
    const submitBtn = document.getElementById('submitBtn');
    
    let codeReader;
    let selectedBooksData = [];

        manualIsbn.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault(); // Prevent form submission
            searchManualBtn.click();
        }
    });
    
    startScanBtn.addEventListener('click', function() {
        manualInputContainer.classList.add('hidden');
        if (scannerContainer.classList.contains('hidden')) {
            startScanning();
        } else {
            stopScanning();
        }
    });
    
    manualInputBtn.addEventListener('click', function() {
        scannerContainer.classList.add('hidden');
        stopScanning();
        manualInputContainer.classList.toggle('hidden');
    });
    
    searchManualBtn.addEventListener('click', function() {
        const isbn = manualIsbn.value.trim();
        if (isbn) {
            addBookByISBN(isbn);
            manualIsbn.value = '';
        } else {
            alert('Masukkan ISBN terlebih dahulu');
        }
    });
    
    function startScanning() {
        scannerContainer.classList.remove('hidden');
        startScanBtn.innerHTML = '<i class="fas fa-stop mr-2"></i>Stop Scan';
        
        codeReader = new ZXing.BrowserMultiFormatReader();
        codeReader.decodeFromVideoDevice(null, 'video', (result, err) => {
            if (result) {
                const isbn = result.text;
                addBookByISBN(isbn);
            }
        });
    }
    
    function stopScanning() {
        scannerContainer.classList.add('hidden');
        startScanBtn.innerHTML = '<i class="fas fa-camera mr-2"></i>Scan Barcode Buku';
        
        if (codeReader) {
            codeReader.reset();
            codeReader = null;
        }
    }
    
    function addBookByISBN(isbn) {
        if (selectedBooksData.length >= 2) {
            alert('Maksimal 2 buku per peminjaman');
            return;
        }
    
        // Hilangkan semua karakter selain angka/X/x
        const cleanIsbn = isbn.replace(/[^0-9Xx]/g, '');
    
        // Cek duplikat
        if (selectedBooksData.some(book => book.isbn.replace(/[^0-9Xx]/g, '') === cleanIsbn)) {
            alert('Buku sudah dipilih');
            return;
        }
    
        // Fungsi fetch dengan fallback
        function fetchBook(isbnTry, onFail) {
            fetch(`/api/books/by-isbn/${isbnTry}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.book.available_copies < 1) {
                            alert('Buku tidak tersedia');
                            return;
                        }
                        selectedBooksData.push(data.book);
                        updateSelectedBooksUI();
                        updateSubmitButton();
                    } else if (onFail) {
                        onFail();
                    } else {
                        alert('Buku tidak ditemukan');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
        }
    
        // Coba tanpa strip dulu, kalau gagal coba dengan format asli
        fetchBook(cleanIsbn, function() {
            if (isbn !== cleanIsbn) {
                fetchBook(isbn);
            } else {
                alert('Buku tidak ditemukan');
            }
        });
    }
    
    function updateSelectedBooksUI() {
        selectedBooks.innerHTML = '';
        selectedBooksData.forEach((book, index) => {
            const bookElement = document.createElement('div');
            bookElement.className = 'flex items-center justify-between bg-gray-50 p-3 rounded-lg';
            bookElement.innerHTML = `
                <div class="flex items-center space-x-3">
                    <img src="${book.cover_image ? '/storage/' + book.cover_image : '/images/book-placeholder.png'}" 
                         alt="${book.title}" class="w-10 h-14 object-cover rounded">
                    <div>
                        <p class="font-medium text-gray-900">${book.title}</p>
                        <p class="text-sm text-gray-600">${book.author}</p>
                    </div>
                </div>
                <button type="button" onclick="removeBook(${index})" 
                        class="text-red-500 hover:text-red-700">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            selectedBooks.appendChild(bookElement);
        });
        
        // Update hidden input
        bookIdsInput.value = selectedBooksData.map(book => book.id).join(',');
    }
    
    function updateSubmitButton() {
        submitBtn.disabled = selectedBooksData.length === 0;
    }
    
    window.removeBook = function(index) {
        selectedBooksData.splice(index, 1);
        updateSelectedBooksUI();
        updateSubmitButton();
    };


});
</script>
@endsection