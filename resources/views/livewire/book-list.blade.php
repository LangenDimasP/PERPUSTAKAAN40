<div>
    <!-- Filter Section -->
    <div class="mb-8">
        <div class="flex flex-wrap gap-4 items-center">
            <!-- Category Dropdown -->
            <div class="relative">
                <select wire:model="category" 
                        class="appearance-none px-4 py-2.5 pr-10 rounded-lg border-2 border-gray-200 bg-white hover:border-[#F97A00] focus:border-[#F97A00] focus:ring-2 focus:ring-[#F97A00]/20 focus:outline-none transition-all duration-200 cursor-pointer shadow-sm text-gray-700 font-medium">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                    </svg>
                </div>
            </div>

            <!-- Sort Buttons -->
            <div class="flex space-x-3">
                <button wire:click="updateSort('rating')" 
                        class="px-4 py-2.5 rounded-lg font-medium transition-all duration-200 shadow-sm {{ $sort === 'rating' ? 'bg-[#F97A00] text-white hover:bg-[#E06A00]' : 'bg-white border-2 border-gray-200 text-gray-700 hover:border-[#F97A00] hover:text-[#F97A00]' }}">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        Terpopuler
                    </span>
                </button>
                <button wire:click="updateSort('newest')" 
                        class="px-4 py-2.5 rounded-lg font-medium transition-all duration-200 shadow-sm {{ $sort === 'newest' ? 'bg-[#F97A00] text-white hover:bg-[#E06A00]' : 'bg-white border-2 border-gray-200 text-gray-700 hover:border-[#F97A00] hover:text-[#F97A00]' }}">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Terbaru
                    </span>
                </button>
            </div>

            <!-- Active Filters -->
            @if($category || $sort)
                <div class="flex flex-wrap items-center gap-2 mt-2 sm:mt-0">
                    <span class="text-sm text-gray-500 font-medium">Filter aktif:</span>
                    @if($category)
                        <span class="px-3 py-1.5 rounded-full bg-[#F97A00]/10 text-[#F97A00] text-sm font-medium flex items-center">
                            Kategori: {{ $category }}
                            <button wire:click="removeFilter('category')" class="ml-1.5 text-[#F97A00] hover:text-[#E06A00] focus:outline-none">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </span>
                    @endif
                    @if($sort)
                        <span class="px-3 py-1.5 rounded-full bg-[#F97A00]/10 text-[#F97A00] text-sm font-medium flex items-center">
                            {{ $sort === 'rating' ? 'Terpopuler' : 'Terbaru' }}
                            <button wire:click="removeFilter('sort')" class="ml-1.5 text-[#F97A00] hover:text-[#E06A00] focus:outline-none">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </span>
                    @endif
                    <button wire:click="removeAllFilters" 
                            class="text-sm text-gray-500 hover:text-[#F97A00] transition-colors duration-200">
                        Reset semua filter
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Book Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 md:gap-8">
        @foreach ($books as $book)
        <div wire:key="book-{{ $book->id }}" 
             class="book-card group cursor-pointer transform transition-all duration-300 hover:-translate-y-1" 
             wire:click="$emit('showBookDetail', {{ $book->id }})">
            <div class="aspect-[2/3] overflow-hidden rounded-xl shadow-md hover:shadow-xl transition-all duration-300 bg-white">
                <div class="relative w-full h-full overflow-hidden">
                    <img src="{{ asset('storage/' . $book->cover_image) }}" 
                         alt="{{ $book->title }}"
                         onerror="this.onerror=null; this.src='{{ asset('images/default-book.png') }}'"
                         class="w-full h-full object-cover transform transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#F97A00] text-white">
    {{ number_format($book->reviews_avg_rating ?? 0, 1) }}
    <svg class="w-3 h-3 ml-1 fill-current" viewBox="0 0 20 20">
        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
    </svg>
</span>
                    </div>
                </div>
            </div>
            <div class="mt-4 space-y-2 px-1">
                <h3 class="font-bold text-lg leading-tight text-gray-800 truncate group-hover:text-[#F97A00] transition-colors duration-200">{{ $book->title }}</h3>
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600 font-medium">
                        <span class="truncate block w-[100px]">{{ $book->author }}</span>
                        <span class="text-gray-500 text-xs">{{ $book->publication_year }}</span>
                    </div>
                    <div class="flex items-center">
                        <div class="flex text-[#F97A00]">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $book->average_rating)
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                    </svg>
                                @else
                                    <svg class="w-3.5 h-3.5 fill-current text-gray-300" viewBox="0 0 20 20">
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

    <!-- Empty State -->
    @if(count($books) === 0)
    <div class="flex flex-col items-center justify-center py-12 text-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
        <h3 class="text-xl font-bold text-gray-700 mb-2">Tidak ada buku ditemukan</h3>
        <p class="text-gray-500 mb-6">Coba ubah filter pencarian Anda</p>
        <button wire:click="removeAllFilters" class="px-4 py-2 bg-[#F97A00] text-white rounded-lg hover:bg-[#E06A00] transition-colors duration-200">
            Reset Filter
        </button>
    </div>
    @endif

    <!-- Pagination -->
    <div class="mt-12 flex justify-center">
        {{ $books->links() }}
    </div>
</div>