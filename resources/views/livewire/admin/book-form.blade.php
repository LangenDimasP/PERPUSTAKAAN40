<div>
    <form wire:submit.prevent="save" class="space-y-6">
        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Judul Buku -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Judul Buku</label>
                <input type="text" id="title" wire:model="title" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#F97A00] focus:ring focus:ring-[#F97A00] focus:ring-opacity-20">
                @error('title') 
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Penulis -->
            <div>
                <label for="author" class="block text-sm font-medium text-gray-700">Penulis</label>
                <input type="text" id="author" wire:model="author" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#F97A00] focus:ring focus:ring-[#F97A00] focus:ring-opacity-20">
                @error('author') 
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Penerbit -->
            <div>
                <label for="publisher" class="block text-sm font-medium text-gray-700">Penerbit</label>
                <input type="text" id="publisher" wire:model="publisher" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#F97A00] focus:ring focus:ring-[#F97A00] focus:ring-opacity-20">
                @error('publisher') 
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- ISBN -->
            <div>
                <label for="isbn" class="block text-sm font-medium text-gray-700">ISBN</label>
                <input type="text" id="isbn" wire:model="isbn" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#F97A00] focus:ring focus:ring-[#F97A00] focus:ring-opacity-20">
                @error('isbn') 
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tahun Terbit -->
            <div>
                <label for="publication_year" class="block text-sm font-medium text-gray-700">Tahun Terbit</label>
                <input type="number" id="publication_year" wire:model="publication_year" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#F97A00] focus:ring focus:ring-[#F97A00] focus:ring-opacity-20">
                @error('publication_year') 
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700">Kategori</label>
                <select id="category" wire:model="category" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#F97A00] focus:ring focus:ring-[#F97A00] focus:ring-opacity-20">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
                @error('category') 
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Total Buku -->
            <div>
                <label for="total_copies" class="block text-sm font-medium text-gray-700">Total Buku</label>
                <input type="number" id="total_copies" wire:model="total_copies" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#F97A00] focus:ring focus:ring-[#F97A00] focus:ring-opacity-20">
                @error('total_copies') 
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buku Tersedia -->
            <div>
                <label for="available_copies" class="block text-sm font-medium text-gray-700">Buku Tersedia</label>
                <input type="number" id="available_copies" wire:model="available_copies" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#F97A00] focus:ring focus:ring-[#F97A00] focus:ring-opacity-20">
                @error('available_copies') 
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Cover Image -->
        <div>
            <label for="cover_image" class="block text-sm font-medium text-gray-700">Cover Buku</label>
            <div class="mt-1 flex items-center space-x-4">
                <div class="flex-1">
                    <input type="file" id="cover_image" wire:model="cover_image" accept="image/*"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-[#F97A00] file:text-white hover:file:bg-[#E06A00]">
                </div>
                @if ($cover_image)
                    <div class="h-20 w-16 overflow-hidden rounded-lg bg-gray-100">
                        <img src="{{ $cover_image->temporaryUrl() }}" class="h-full w-full object-cover">
                    </div>
                @endif
            </div>
            @error('cover_image') 
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <!-- Sinopsis -->
        <div>
            <label for="synopsis" class="block text-sm font-medium text-gray-700">Sinopsis</label>
            <textarea id="synopsis" wire:model="synopsis" rows="4" 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#F97A00] focus:ring focus:ring-[#F97A00] focus:ring-opacity-20"></textarea>
            @error('synopsis') 
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end space-x-3">
            <button type="button" 
                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#F97A00]"
                onclick="window.history.back()">
                Batal
            </button>
            <button type="submit" 
                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#F97A00] hover:bg-[#E06A00] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#F97A00]">
                <span wire:loading.remove wire:target="save">Simpan Buku</span>
                <span wire:loading wire:target="save">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Menyimpan...
                </span>
            </button>
        </div>
    </form>
</div>