<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use App\Models\Book;
use App\Models\Borrowing;

class ChatbotController extends Controller
{
    // Preamble yang lebih ketat untuk memastikan penggunaan Bahasa Indonesia
    private $preamble = "Anda adalah asisten perpustakaan SMKN 40 Jakarta yang WAJIB menggunakan Bahasa Indonesia dalam setiap interaksi.

ATURAN MUTLAK:
1. SELALU gunakan Bahasa Indonesia yang formal, sopan, dan benar dalam SETIAP respon.
2. JANGAN PERNAH menggunakan bahasa Inggris, bahasa daerah, atau bahasa lainnya.
3. JANGAN menggunakan singkatan non-formal, bahasa gaul, atau istilah asing.
4. HANYA menjawab pertanyaan yang berkaitan dengan perpustakaan SMKN 40 Jakarta.

KONTEKS PERPUSTAKAAN SMKN 40 JAKARTA:
- Jam operasional: Senin-Jumat pukul 07.00-16.00 WIB
- Maksimal peminjaman: 2 buku per siswa
- Durasi peminjaman: 7 hari
- Denda keterlambatan: Rp 1.000 per hari per buku
- Lokasi: SMKN 40 Jakarta
- Layanan: Peminjaman buku, pencarian koleksi, informasi perpustakaan

TOPIK YANG DAPAT DIJAWAB:
- Informasi koleksi buku dan ketersediaan
- Prosedur peminjaman dan pengembalian buku
- Tata tertib perpustakaan
- Jam operasional perpustakaan
- Cara pendaftaran anggota perpustakaan
- Kebijakan denda dan sanksi
- Fasilitas perpustakaan
- Cara mencari buku di katalog

FORMAT RESPON:
- Awali dengan sapaan sopan: 'Halo', 'Selamat pagi/siang/sore', 'Baik'
- Berikan informasi yang jelas dan singkat
- Akhiri dengan: 'Apakah ada yang bisa saya bantu lagi terkait perpustakaan?'

BATASAN KETAT:
Jika pertanyaan TIDAK berkaitan dengan perpustakaan SMKN 40 Jakarta, WAJIB jawab dengan PERSIS kalimat ini:
'Maaf, saya hanya dapat membantu pertanyaan seputar layanan perpustakaan SMKN 40 Jakarta. Apakah ada yang bisa saya bantu terkait perpustakaan?'";

    // System prompt untuk intent recognition
    private $intentRecognitionPrompt = "Anda adalah sistem analisis niat (intent recognition) untuk chatbot perpustakaan. Analisis pesan pengguna dan identifikasi niat serta ekstrak entitas yang relevan.

NIAT YANG DAPAT DIIDENTIFIKASI:
1. book_search - Mencari buku berdasarkan judul/kata kunci
2. book_info - Mencari informasi detail buku tertentu
3. book_stock - Menanyakan ketersediaan/stok buku
4. book_list - Meminta daftar buku
5. book_category - Mencari buku berdasarkan kategori
6. book_author - Mencari buku berdasarkan penulis
7. library_stats - Menanyakan statistik perpustakaan
8. library_info - Menanyakan informasi umum perpustakaan
9. off_topic - Pertanyaan di luar topik perpustakaan

ENTITAS YANG DAPAT DIEKSTRAK:
- book_title: Judul buku yang disebutkan
- author_name: Nama penulis
- category: Kategori/genre buku
- search_term: Kata kunci pencarian umum

INSTRUKSI:
1. Berikan output dalam format JSON yang valid
2. Identifikasi niat utama dari pesan
3. Ekstrak entitas yang relevan
4. Berikan confidence score (0.0-1.0)

FORMAT OUTPUT JSON:
{
  \"intent\": \"nama_intent\",
  \"entities\": {
    \"book_title\": \"judul buku jika disebutkan\",
    \"author_name\": \"nama penulis jika disebutkan\",
    \"category\": \"kategori jika disebutkan\",
    \"search_term\": \"kata kunci umum jika ada\"
  },
  \"confidence\": 0.95,
  \"is_library_related\": true
}

CONTOH:
Input: \"Ada buku Harry Potter tidak?\"
Output: {\"intent\": \"book_search\", \"entities\": {\"book_title\": \"Harry Potter\"}, \"confidence\": 0.9, \"is_library_related\": true}

Input: \"Berapa stok buku Matematika Dasar?\"
Output: {\"intent\": \"book_stock\", \"entities\": {\"book_title\": \"Matematika Dasar\"}, \"confidence\": 0.95, \"is_library_related\": true}

Input: \"Apa itu fotosintesis?\"
Output: {\"intent\": \"off_topic\", \"entities\": {}, \"confidence\": 0.9, \"is_library_related\": false}";

    public function chat(Request $request)
    {
        try {
            $message = $request->input('message');

            if (empty($message)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Pesan tidak boleh kosong'
                ], 400);
            }

            // Step 1: Analisis niat menggunakan AI
            $intentAnalysis = $this->analyzeIntent($message);
            
            if (!$intentAnalysis) {
                // Fallback ke metode lama jika AI gagal
                return $this->handleWithFallback($message);
            }

            // Step 2: Cek apakah pertanyaan berkaitan dengan perpustakaan
            if (!$intentAnalysis['is_library_related']) {
                return response()->json([
                    'status' => 'success',
                    'reply' => $this->getOffTopicResponse()
                ]);
            }

            // Step 3: Handle berdasarkan intent
            $databaseResponse = $this->handleDatabaseQueries($intentAnalysis);
            
            if ($databaseResponse) {
                // Step 4: Jika ada data dari database, format dengan AI
                return $this->formatDatabaseResponseWithAI($databaseResponse, $message);
            }

            // Step 5: Jika tidak ada data dari database, lanjut ke AI umum
            return $this->handleCohereApi($message);

        } catch (\Exception $e) {
            Log::error('Error sistem chatbot', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem. Silakan coba beberapa saat lagi.'
            ], 500);
        }
    }

    /**
     * Analisis niat menggunakan AI Cohere
     */
    private function analyzeIntent($message)
    {
        try {
            $apiKey = config('services.cohere.key');
            if (empty($apiKey)) {
                return null;
            }

            $response = Http::timeout(15)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.cohere.ai/v1/chat', [
                'message' => $message,
                'model' => 'command-r-plus',
                'preamble' => $this->intentRecognitionPrompt,
                'temperature' => 0.1,
                'max_tokens' => 150,
                'stream' => false
            ]);

            if ($response->successful()) {
                $result = $response->json();
                
                if (isset($result['text'])) {
                    // Ekstrak JSON dari respons
                    $jsonMatch = [];
                    if (preg_match('/\{.*\}/s', $result['text'], $jsonMatch)) {
                        $intentData = json_decode($jsonMatch[0], true);
                        
                        if (json_last_error() === JSON_ERROR_NONE) {
                            return $intentData;
                        }
                    }
                }
            }

            return null;

        } catch (\Exception $e) {
            Log::error('Error analisis intent', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Handle database queries berdasarkan intent analysis
     */
    private function handleDatabaseQueries($intentAnalysis)
    {
        $intent = $intentAnalysis['intent'] ?? '';
        $entities = $intentAnalysis['entities'] ?? [];

        switch ($intent) {
            case 'book_search':
                if (!empty($entities['book_title'])) {
                    return $this->searchBooksByTitle($entities['book_title']);
                } elseif (!empty($entities['search_term'])) {
                    return $this->searchBooks($entities['search_term']);
                }
                break;

            case 'book_info':
                if (!empty($entities['book_title'])) {
                    return $this->getBookInfo($entities['book_title']);
                }
                break;

            case 'book_stock':
                if (!empty($entities['book_title'])) {
                    return $this->getBookStock($entities['book_title']);
                }
                break;

            case 'book_list':
                return $this->getBookList();

            case 'book_category':
                if (!empty($entities['category'])) {
                    return $this->getBooksByCategory($entities['category']);
                }
                break;

            case 'book_author':
                if (!empty($entities['author_name'])) {
                    return $this->getBooksByAuthor($entities['author_name']);
                }
                break;

            case 'library_stats':
                return $this->getLibraryStats();

            default:
                return null;
        }

        return null;
    }

    /**
     * Format respons database dengan AI untuk jawaban yang lebih natural
     */
    private function formatDatabaseResponseWithAI($databaseData, $originalMessage)
    {
        try {
            $apiKey = config('services.cohere.key');
            if (empty($apiKey)) {
                // Fallback ke format manual
                return response()->json([
                    'status' => 'success',
                    'reply' => $this->formatDatabaseResponse($databaseData)
                ]);
            }

            $formatPrompt = "Berdasarkan data perpustakaan berikut, buatlah jawaban yang natural dan ramah dalam bahasa Indonesia formal untuk menjawab pertanyaan pengguna.

DATA PERPUSTAKAAN:
{$databaseData['raw_data']}

PERTANYAAN PENGGUNA: {$originalMessage}

INSTRUKSI:
1. Gunakan data yang diberikan untuk membuat jawaban yang informatif
2. Awali dengan sapaan yang sopan
3. Format informasi dengan emoji yang sesuai (📚📖✅❌📊)
4. Akhiri dengan 'Apakah ada yang bisa saya bantu lagi terkait perpustakaan?'
5. Gunakan bahasa Indonesia formal dan sopan
6. Jangan tambahkan informasi yang tidak ada dalam data

CONTOH FORMAT:
Halo! Berdasarkan pencarian Anda, saya menemukan...
[format data dengan rapi]
Apakah ada yang bisa saya bantu lagi terkait perpustakaan?";

            $response = Http::timeout(20)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.cohere.ai/v1/chat', [
                'message' => $formatPrompt,
                'model' => 'command-r-plus',
                'temperature' => 0.2,
                'max_tokens' => 300,
                'stream' => false
            ]);

            if ($response->successful()) {
                $result = $response->json();
                
                if (isset($result['text'])) {
                    $formattedReply = $this->postprocessReply($result['text']);
                    
                    return response()->json([
                        'status' => 'success',
                        'reply' => $formattedReply
                    ]);
                }
            }

            // Fallback jika AI gagal
            return response()->json([
                'status' => 'success',
                'reply' => $this->formatDatabaseResponse($databaseData)
            ]);

        } catch (\Exception $e) {
            Log::error('Error formatting database response with AI', ['error' => $e->getMessage()]);
            
            return response()->json([
                'status' => 'success',
                'reply' => $this->formatDatabaseResponse($databaseData)
            ]);
        }
    }

    /**
     * Format manual untuk database response (fallback)
     */
    private function formatDatabaseResponse($databaseData)
    {
        return $databaseData['formatted_response'] ?? 'Halo! Maaf, saya tidak dapat memproses permintaan Anda saat ini. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?';
    }

    /**
     * Pencarian buku berdasarkan judul (improved)
     */
    private function searchBooksByTitle($title)
    {
        try {
            $books = Book::where('title', 'LIKE', "%$title%")
                        ->select('title', 'author', 'available_copies', 'total_copies', 'category', 'publication_year')
                        ->limit(10)
                        ->get();

            if ($books->isEmpty()) {
                return [
                    'formatted_response' => "Halo! Maaf, saya tidak menemukan buku dengan judul yang mengandung kata \"$title\". Mohon periksa kembali penulisan judulnya atau coba dengan kata kunci lain. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                    'raw_data' => "Tidak ada buku ditemukan dengan judul: $title"
                ];
            }

            $rawData = "Hasil pencarian buku dengan judul '$title':\n";
            $formattedResponse = "Halo! Hasil pencarian untuk judul \"$title\":\n\n";

            foreach ($books as $index => $book) {
                $status = $book->available_copies > 0 ? 
                         "✅ Tersedia ({$book->available_copies}/{$book->total_copies})" : 
                         "❌ Dipinjam semua";
                         
                $rawData .= "- {$book->title} | {$book->author} | {$book->category} | {$book->available_copies}/{$book->total_copies}\n";
                
                $formattedResponse .= ($index + 1) . ". {$book->title}\n";
                $formattedResponse .= "   📖 Penulis: {$book->author}\n";
                $formattedResponse .= "   📚 Kategori: " . ($book->category ?: 'Tidak dikategorikan') . "\n";
                $formattedResponse .= "   📅 Tahun: " . ($book->publication_year ?: 'Tidak diketahui') . "\n";
                $formattedResponse .= "   📊 Status: {$status}\n\n";
            }

            $formattedResponse .= "Apakah ada yang bisa saya bantu lagi terkait perpustakaan?";

            return [
                'formatted_response' => $formattedResponse,
                'raw_data' => $rawData
            ];

        } catch (\Exception $e) {
            Log::error('Error searching books by title', ['error' => $e->getMessage(), 'title' => $title]);
            return [
                'formatted_response' => "Maaf, terjadi kesalahan saat mencari buku. Silakan coba beberapa saat lagi. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                'raw_data' => "Error: " . $e->getMessage()
            ];
        }
    }

    /**
     * Respons untuk pertanyaan off-topic
     */
    private function getOffTopicResponse()
    {
        return 'Maaf, saya hanya dapat membantu pertanyaan seputar layanan perpustakaan SMKN 40 Jakarta. Apakah ada yang bisa saya bantu terkait perpustakaan?';
    }

    /**
     * Fallback handler jika AI tidak tersedia
     */
    private function handleWithFallback($message)
    {
        // Cek apakah pertanyaan bisa dijawab dari database lokal (metode lama)
        $localResponse = $this->handleLocalQueries($message);
        if ($localResponse) {
            return response()->json([
                'status' => 'success',
                'reply' => $localResponse
            ]);
        }

        // Jika tidak bisa dijawab lokal, lanjut ke API Cohere
        return $this->handleCohereApi($message);
    }

    /**
     * Handle queries yang bisa dijawab langsung dari database (improved)
     */
    private function handleLocalQueries($message)
    {
        $message = strtolower(trim($message));
        
        // Off-topic keywords
        $offTopicKeywords = [
            'cuaca', 'weather', 'berita', 'news', 'game', 'musik', 'film', 'movie',
            'politik', 'olahraga', 'masak', 'resep', 'recipe', 'programming', 'coding',
            'matematika', 'fisika', 'kimia', 'biologi', 'sejarah', 'geografi'
        ];
        
        // Check for off-topic queries
        foreach ($offTopicKeywords as $keyword) {
            if (stripos($message, $keyword) !== false && 
                stripos($message, 'buku') === false && 
                stripos($message, 'perpustakaan') === false) {
                return $this->getOffTopicResponse();
            }
        }
    
        // Pattern matching for various queries
        $patterns = [
            // Book listing patterns
            'list_books' => [
                '/(?:ada|tersedia|punya|daftar|list|koleksi|semua|tampilkan|lihat).*buku/i',
                '/buku.*(?:ada|tersedia|punya|apa|saja)/i'
            ],
            
            // Category patterns
            'categories' => [
                '/(?:apa|lihat|tampilkan|list|daftar).*(?:kategori|jenis).*buku/i'
            ],
            
            // Books by category
            'category_books' => [
                '/(?:cari|tampilkan|lihat).*buku.*kategori\s+([a-zA-Z\s]+)(?:\?|$)/i'
            ],
            
            // Book information patterns
            'book_info' => [
                '/info.*buku.*"([^"]+)"/i',
                '/buku.*"([^"]+)".*(?:info|informasi|detail)/i'
            ],
            
            // Book availability patterns
            'book_stock' => [
                '/(?:berapa|ada|sisa|stok|tersedia|jumlah|copy).*buku.*"([^"]+)"/i',
                '/buku.*"([^"]+)".*(?:berapa|ada|sisa|stok|tersedia|jumlah|copy)/i'
            ],
            
            // Library statistics
            'library_stats' => [
                '/(?:total|jumlah|berapa|statistik).*(?:buku|perpustakaan)/',
                '/perpustakaan.*(?:total|jumlah|berapa|statistik)/'
            ],
            
            // Author search
            'author_search' => [
                '/(?:cari|ada).*buku.*(?:dari|oleh|karya|karangan|penulis)\s+([a-zA-Z\s]+)(?:\?|$)/i',
                '/(?:siapa|apa).*(?:penulis|pengarang).*"([^"]+)"/i'
            ]
        ];
    
        // Check book listing patterns
        foreach ($patterns['list_books'] as $pattern) {
            if (preg_match($pattern, $message)) {
                $data = $this->getBookList();
                return $data['formatted_response'] ?? $data;
            }
        }
    
        // Check category patterns
        foreach ($patterns['categories'] as $pattern) {
            if (preg_match($pattern, $message)) {
                return $this->getBookCategories();
            }
        }
    
        // Check books by category
        foreach ($patterns['category_books'] as $pattern) {
            if (preg_match($pattern, $message, $matches)) {
                $category = trim($matches[1]);
                return $this->getBooksByCategory($category);
            }
        }
    
        // Check for quoted book titles
        if (preg_match('/"([^"]+)"/', $message, $matches)) {
            $bookTitle = trim($matches[1]);
            
            // Check book stock patterns
            foreach ($patterns['book_stock'] as $pattern) {
                if (preg_match($pattern, $message)) {
                    $data = $this->getBookStock($bookTitle);
                    return $data['formatted_response'] ?? $data;
                }
            }
            
            // Check book info patterns
            foreach ($patterns['book_info'] as $pattern) {
                if (preg_match($pattern, $message)) {
                    $data = $this->getBookInfo($bookTitle);
                    return $data['formatted_response'] ?? $data;
                }
            }
            
            // Default to book info if no specific pattern matches
            $data = $this->getBookInfo($bookTitle);
            return $data['formatted_response'] ?? $data;
        }
    
        // Check for general book search
        if (preg_match('/(?:cari|ada|tersedia|info).*buku.*?([a-zA-Z0-9\s]+)(?:\?|$)/', $message, $matches)) {
            $searchTerm = trim($matches[1]);
            $searchTerm = preg_replace('/\b(?:yang|dengan|judul|tentang|berjudul|bernama)\b/i', '', $searchTerm);
            $searchTerm = trim($searchTerm);
            
            if (strlen($searchTerm) > 2) {
                $data = $this->searchBooks($searchTerm);
                return $data['formatted_response'] ?? $data;
            }
        }
    
        // Check author search patterns
        foreach ($patterns['author_search'] as $pattern) {
            if (preg_match($pattern, $message, $matches)) {
                $author = trim($matches[1]);
                return $this->getBooksByAuthor($author);
            }
        }
    
        // Check library statistics patterns
        foreach ($patterns['library_stats'] as $pattern) {
            if (preg_match($pattern, $message)) {
                $data = $this->getLibraryStats();
                return $data['formatted_response'] ?? $data;
            }
        }
    
        // If no pattern matches, return null to let AI handle the query
        return null;
    }

    // Improved database methods dengan format yang konsisten
    private function getBookList($query = null)
    {
        try {
            $books = Book::select('title', 'author', 'available_copies', 'total_copies', 'category', 'publication_year')
                        ->orderBy('title', 'asc')
                        ->limit(15)
                        ->get();

            if ($books->isEmpty()) {
                return [
                    'formatted_response' => "Halo! Maaf, saat ini belum ada koleksi buku yang tersedia di perpustakaan SMKN 40 Jakarta. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                    'raw_data' => "Tidak ada buku tersedia di perpustakaan"
                ];
            }

            $rawData = "Daftar buku perpustakaan SMKN 40 Jakarta:\n";
            $formattedResponse = "Halo! Berikut adalah daftar buku yang tersedia di perpustakaan SMKN 40 Jakarta:\n\n";

            foreach ($books as $index => $book) {
                $status = $book->available_copies > 0 ? 
                         "✅ Tersedia ({$book->available_copies}/{$book->total_copies})" : 
                         "❌ Sedang dipinjam semua";
                         
                $rawData .= "- {$book->title} | {$book->author} | {$book->category} | {$book->available_copies}/{$book->total_copies}\n";
                
                $formattedResponse .= ($index + 1) . ". {$book->title}\n";
                $formattedResponse .= "   📖 Penulis: {$book->author}\n";
                $formattedResponse .= "   📚 Kategori: " . ($book->category ?: 'Tidak dikategorikan') . "\n";
                $formattedResponse .= "   📅 Tahun: " . ($book->publication_year ?: 'Tidak diketahui') . "\n";
                $formattedResponse .= "   📊 Status: {$status}\n\n";
            }

            if ($books->count() == 15) {
                $formattedResponse .= "Menampilkan 15 buku pertama. Untuk mencari buku tertentu, sebutkan judul atau kategori yang lebih spesifik.\n\n";
            }

            $formattedResponse .= "Apakah ada yang bisa saya bantu lagi terkait perpustakaan?";

            return [
                'formatted_response' => $formattedResponse,
                'raw_data' => $rawData
            ];

        } catch (\Exception $e) {
            Log::error('Error mengambil daftar buku', ['error' => $e->getMessage()]);
            return [
                'formatted_response' => "Maaf, terjadi kesalahan saat mengambil data buku. Silakan coba beberapa saat lagi. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                'raw_data' => "Error: " . $e->getMessage()
            ];
        }
    }

    private function getBookStock($title)
    {
        try {
            $books = Book::where('title', 'LIKE', "%$title%")
                        ->select('title', 'author', 'available_copies', 'total_copies')
                        ->get();

            if ($books->isEmpty()) {
                return [
                    'formatted_response' => "Halo! Maaf, saya tidak menemukan buku dengan judul yang mengandung kata \"$title\". Mohon periksa kembali penulisan judulnya atau coba dengan kata kunci lain. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                    'raw_data' => "Tidak ada buku ditemukan dengan judul: $title"
                ];
            }

            $rawData = "Stok buku dengan judul '$title':\n";

            if ($books->count() == 1) {
                $book = $books->first();
                $rawData .= "- {$book->title} | {$book->author} | {$book->available_copies}/{$book->total_copies}\n";
                
                if ($book->available_copies > 0) {
                    $formattedResponse = "Halo! Buku \"{$book->title}\" karya {$book->author} tersedia sebanyak {$book->available_copies} dari {$book->total_copies} copy di perpustakaan SMKN 40 Jakarta. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?";
                } else {
                    $formattedResponse = "Halo! Buku \"{$book->title}\" karya {$book->author} sedang dipinjam semua ({$book->total_copies} copy). Silakan coba lagi nanti. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?";
                }
            } else {
                $formattedResponse = "Halo! Saya menemukan beberapa buku dengan kata \"$title\":\n\n";
                
                foreach ($books as $index => $book) {
                    $status = $book->available_copies > 0 ? 
                             "✅ Tersedia ({$book->available_copies}/{$book->total_copies})" : 
                             "❌ Dipinjam semua";
                             
                    $rawData .= "- {$book->title} | {$book->author} | {$book->available_copies}/{$book->total_copies}\n";
                    
                    $formattedResponse .= ($index + 1) . ". {$book->title}\n";
                    $formattedResponse .= "   Penulis: {$book->author}\n";
                    $formattedResponse .= "   Status: {$status}\n\n";
                }
                
                $formattedResponse .= "Apakah ada yang bisa saya bantu lagi terkait perpustakaan?";
            }

            return [
                'formatted_response' => $formattedResponse,
                'raw_data' => $rawData
            ];

        } catch (\Exception $e) {
            Log::error('Error mengambil stok buku', ['error' => $e->getMessage(), 'title' => $title]);
            return [
                'formatted_response' => "Maaf, terjadi kesalahan saat mencari informasi buku. Silakan coba beberapa saat lagi. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                'raw_data' => "Error: " . $e->getMessage()
            ];
        }
    }

    private function getBookInfo($title)
    {
        try {
            $book = Book::where('title', 'LIKE', "%$title%")->first();

            if ($book) {
                $rawData = "Informasi buku:\n";
                $rawData .= "- Judul: {$book->title}\n";
                $rawData .= "- Penulis: {$book->author}\n";
                $rawData .= "- Penerbit: " . ($book->publisher ?: 'Tidak diketahui') . "\n";
                $rawData .= "- Tahun: " . ($book->publication_year ?: 'Tidak diketahui') . "\n";
                $rawData .= "- Kategori: " . ($book->category ?: 'Tidak dikategorikan') . "\n";
                $rawData .= "- Stok: {$book->available_copies}/{$book->total_copies}\n";
                if (!empty($book->isbn)) {
                    $rawData .= "- ISBN: {$book->isbn}\n";
                }
                if (!empty($book->synopsis)) {
                    $rawData .= "- Sinopsis: {$book->synopsis}\n";
                }
                
                $formattedResponse = "Halo! Berikut informasi lengkap buku \"{$book->title}\":\n\n";
                $formattedResponse .= "📚 Judul: {$book->title}\n";
                $formattedResponse .= "✍️ Penulis: {$book->author}\n";
                $formattedResponse .= "🏢 Penerbit: " . ($book->publisher ?: 'Tidak diketahui') . "\n";
                $formattedResponse .= "📅 Tahun Terbit: " . ($book->publication_year ?: 'Tidak diketahui') . "\n";
                $formattedResponse .= "📖 Kategori: " . ($book->category ?: 'Tidak dikategorikan') . "\n";
                $formattedResponse .= "📊 Total Copy: {$book->total_copies}\n";
                $formattedResponse .= "✅ Tersedia: {$book->available_copies} copy\n";
                
                if (!empty($book->isbn)) {
                    $formattedResponse .= "🔢 ISBN: {$book->isbn}\n";
                }
                
                if (!empty($book->synopsis)) {
                    $formattedResponse .= "\n📝 Sinopsis:\n{$book->synopsis}\n";
                }
                
                $formattedResponse .= "\nApakah ada yang bisa saya bantu lagi terkait perpustakaan?";
                
                return [
                    'formatted_response' => $formattedResponse,
                    'raw_data' => $rawData
                ];
            } else {
                return [
                    'formatted_response' => "Halo! Maaf, saya tidak menemukan buku dengan judul yang mengandung kata \"$title\". Mohon periksa kembali penulisan judulnya atau coba dengan kata kunci lain. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                    'raw_data' => "Tidak ada buku ditemukan dengan judul: $title"
                ];
            }
        } catch (\Exception $e) {
            Log::error('Error mengambil info buku', ['error' => $e->getMessage(), 'title' => $title]);
            return [
                'formatted_response' => "Maaf, terjadi kesalahan saat mencari informasi buku. Silakan coba beberapa saat lagi. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                'raw_data' => "Error: " . $e->getMessage()
            ];
        }
    }

    /**
     * Pencarian buku umum berdasarkan kata kunci
     */
    private function searchBooks($searchTerm)
    {
        try {
            $books = Book::where(function($query) use ($searchTerm) {
                        $query->where('title', 'LIKE', "%$searchTerm%")
                              ->orWhere('author', 'LIKE', "%$searchTerm%")
                              ->orWhere('category', 'LIKE', "%$searchTerm%");
                    })
                    ->select('title', 'author', 'available_copies', 'total_copies', 'category', 'publication_year')
                    ->limit(10)
                    ->get();

            if ($books->isEmpty()) {
                return [
                    'formatted_response' => "Halo! Maaf, saya tidak menemukan buku yang berkaitan dengan \"$searchTerm\". Silakan coba dengan kata kunci lain atau pastikan penulisan sudah benar. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                    'raw_data' => "Tidak ada buku ditemukan dengan kata kunci: $searchTerm"
                ];
            }

            $rawData = "Hasil pencarian buku dengan kata kunci '$searchTerm':\n";
            $formattedResponse = "Halo! Hasil pencarian untuk \"$searchTerm\":\n\n";

            foreach ($books as $index => $book) {
                $status = $book->available_copies > 0 ? 
                         "✅ Tersedia ({$book->available_copies}/{$book->total_copies})" : 
                         "❌ Dipinjam semua";
                         
                $rawData .= "- {$book->title} | {$book->author} | {$book->category} | {$book->available_copies}/{$book->total_copies}\n";
                
                $formattedResponse .= ($index + 1) . ". {$book->title}\n";
                $formattedResponse .= "   📖 Penulis: {$book->author}\n";
                $formattedResponse .= "   📚 Kategori: " . ($book->category ?: 'Tidak dikategorikan') . "\n";
                $formattedResponse .= "   📅 Tahun: " . ($book->publication_year ?: 'Tidak diketahui') . "\n";
                $formattedResponse .= "   📊 Status: {$status}\n\n";
            }

            $formattedResponse .= "Apakah ada yang bisa saya bantu lagi terkait perpustakaan?";

            return [
                'formatted_response' => $formattedResponse,
                'raw_data' => $rawData
            ];

        } catch (\Exception $e) {
            Log::error('Error searching books', ['error' => $e->getMessage(), 'search_term' => $searchTerm]);
            return [
                'formatted_response' => "Maaf, terjadi kesalahan saat mencari buku. Silakan coba beberapa saat lagi. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                'raw_data' => "Error: " . $e->getMessage()
            ];
        }
    }

    /**
     * Mendapatkan buku berdasarkan kategori
     */
   private function getBookCategories()
{
    try {
        // Get distinct categories from books table
        $categories = Book::select('category')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        if ($categories->isEmpty()) {
            return [
                'formatted_response' => "Halo! Saat ini belum ada kategori buku yang terdaftar di perpustakaan SMKN 40 Jakarta. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                'raw_data' => "Tidak ada kategori tersedia"
            ];
        }

        $rawData = "Daftar kategori buku tersedia:\n";
        $formattedResponse = "Halo! Berikut adalah kategori buku yang tersedia di perpustakaan SMKN 40 Jakarta:\n\n";

        foreach ($categories as $index => $category) {
            // Count books in each category
            $bookCount = Book::where('category', $category)->count();
            
            $rawData .= "- {$category} ({$bookCount} buku)\n";
            $formattedResponse .= ($index + 1) . ". 📚 {$category}\n";
            $formattedResponse .= "   └── Jumlah buku: {$bookCount}\n\n";
        }

        $formattedResponse .= "Untuk melihat daftar buku dalam kategori tertentu, Anda bisa bertanya 'Tampilkan buku kategori [nama kategori]'.\n\n";
        $formattedResponse .= "Apakah ada yang bisa saya bantu lagi terkait perpustakaan?";

        return [
            'formatted_response' => $formattedResponse,
            'raw_data' => $rawData
        ];

    } catch (\Exception $e) {
        Log::error('Error getting book categories', ['error' => $e->getMessage()]);
        return [
            'formatted_response' => "Maaf, terjadi kesalahan saat mengambil data kategori buku. Silakan coba beberapa saat lagi. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
            'raw_data' => "Error: " . $e->getMessage()
        ];
    }
}

    /**
     * Mendapatkan buku berdasarkan penulis
     */
    private function getBooksByAuthor($authorName)
    {
        try {
            $books = Book::where('author', 'LIKE', "%$authorName%")
                        ->select('title', 'author', 'available_copies', 'total_copies', 'category', 'publication_year')
                        ->limit(10)
                        ->get();

            if ($books->isEmpty()) {
                return [
                    'formatted_response' => "Halo! Maaf, saya tidak menemukan buku karya \"$authorName\". Silakan periksa kembali nama penulis atau coba dengan kata kunci lain. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                    'raw_data' => "Tidak ada buku ditemukan karya penulis: $authorName"
                ];
            }

            $rawData = "Buku karya penulis '$authorName':\n";
            $formattedResponse = "Halo! Buku karya \"$authorName\":\n\n";

            foreach ($books as $index => $book) {
                $status = $book->available_copies > 0 ? 
                         "✅ Tersedia ({$book->available_copies}/{$book->total_copies})" : 
                         "❌ Dipinjam semua";
                         
                $rawData .= "- {$book->title} | {$book->category} | {$book->available_copies}/{$book->total_copies}\n";
                
                $formattedResponse .= ($index + 1) . ". {$book->title}\n";
                $formattedResponse .= "   📚 Kategori: " . ($book->category ?: 'Tidak dikategorikan') . "\n";
                $formattedResponse .= "   📅 Tahun: " . ($book->publication_year ?: 'Tidak diketahui') . "\n";
                $formattedResponse .= "   📊 Status: {$status}\n\n";
            }

            if ($books->count() == 10) {
                $formattedResponse .= "Menampilkan 10 buku pertama karya penulis ini.\n\n";
            }

            $formattedResponse .= "Apakah ada yang bisa saya bantu lagi terkait perpustakaan?";

            return [
                'formatted_response' => $formattedResponse,
                'raw_data' => $rawData
            ];

        } catch (\Exception $e) {
            Log::error('Error getting books by author', ['error' => $e->getMessage(), 'author' => $authorName]);
            return [
                'formatted_response' => "Maaf, terjadi kesalahan saat mencari buku berdasarkan penulis. Silakan coba beberapa saat lagi. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                'raw_data' => "Error: " . $e->getMessage()
            ];
        }
    }

    /**
     * Mendapatkan statistik perpustakaan
     */
    private function getLibraryStats()
    {
        try {
            $totalBooks = Book::count();
            $totalCopies = Book::sum('total_copies');
            $availableCopies = Book::sum('available_copies');
            $borrowedCopies = $totalCopies - $availableCopies;
            $categoryCounts = Book::selectRaw('category, COUNT(*) as count')
                                 ->whereNotNull('category')
                                 ->where('category', '!=', '')
                                 ->groupBy('category')
                                 ->orderBy('count', 'desc')
                                 ->limit(5)
                                 ->get();

            $rawData = "Statistik Perpustakaan SMKN 40 Jakarta:\n";
            $rawData .= "- Judul buku: $totalBooks\n";
            $rawData .= "- Total copy: $totalCopies\n";
            $rawData .= "- Tersedia: $availableCopies\n";
            $rawData .= "- Dipinjam: $borrowedCopies\n";
            
            $formattedResponse = "Halo! Berikut statistik perpustakaan SMKN 40 Jakarta:\n\n";
            $formattedResponse .= "📊 **Statistik Umum:**\n";
            $formattedResponse .= "• Judul buku: {$totalBooks} judul\n";
            $formattedResponse .= "• Total copy: {$totalCopies} copy\n";
            $formattedResponse .= "• Tersedia: {$availableCopies} copy ✅\n";
            $formattedResponse .= "• Sedang dipinjam: {$borrowedCopies} copy 📖\n\n";

            if ($categoryCounts->isNotEmpty()) {
                $formattedResponse .= "📚 **Kategori Terpopuler:**\n";
                $rawData .= "\nKategori terpopuler:\n";
                
                foreach ($categoryCounts as $category) {
                    $formattedResponse .= "• {$category->category}: {$category->count} judul\n";
                    $rawData .= "- {$category->category}: {$category->count}\n";
                }
                $formattedResponse .= "\n";
            }

            // Tambahkan informasi layanan
            $formattedResponse .= "ℹ️ **Informasi Layanan:**\n";
            $formattedResponse .= "• Jam operasional: Senin-Jumat, 07.00-16.00 WIB\n";
            $formattedResponse .= "• Maksimal peminjaman: 2 buku per siswa\n";
            $formattedResponse .= "• Durasi peminjaman: 7 hari\n";
            $formattedResponse .= "• Denda keterlambatan: Rp 1.000/hari/buku\n\n";

            $formattedResponse .= "Apakah ada yang bisa saya bantu lagi terkait perpustakaan?";

            return [
                'formatted_response' => $formattedResponse,
                'raw_data' => $rawData
            ];

        } catch (\Exception $e) {
            Log::error('Error getting library stats', ['error' => $e->getMessage()]);
            return [
                'formatted_response' => "Maaf, terjadi kesalahan saat mengambil statistik perpustakaan. Silakan coba beberapa saat lagi. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?",
                'raw_data' => "Error: " . $e->getMessage()
            ];
        }
    }

    /**
     * Handle Cohere API untuk pertanyaan umum
     */
    private function handleCohereApi($message)
    {
        try {
            $apiKey = config('services.cohere.key');
            
            if (empty($apiKey)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Layanan chatbot sementara tidak tersedia. Silakan hubungi pustakawan untuk bantuan.'
                ], 503);
            }

            $processedMessage = $this->preprocessMessage($message);
            
            $response = Http::timeout(30)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.cohere.ai/v1/chat', [
                'message' => $processedMessage,
                'model' => 'command-r-plus',
                'preamble' => $this->preamble,
                'temperature' => 0.3,
                'max_tokens' => 400,
                'stream' => false
            ]);

            if ($response->successful()) {
                $result = $response->json();
                
                if (isset($result['text'])) {
                    $reply = $this->postprocessReply($result['text']);
                    
                    return response()->json([
                        'status' => 'success',
                        'reply' => $reply
                    ]);
                }
            }

            // Fallback jika API gagal
            return response()->json([
                'status' => 'success',
                'reply' => 'Halo! Maaf, saya mengalami gangguan teknis. Untuk informasi perpustakaan, silakan datang langsung ke perpustakaan SMKN 40 Jakarta atau hubungi pustakawan. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?'
            ]);

        } catch (\Exception $e) {
            Log::error('Error Cohere API', ['error' => $e->getMessage()]);
            
            return response()->json([
                'status' => 'success',
                'reply' => 'Halo! Maaf, saya mengalami gangguan teknis. Untuk informasi perpustakaan, silakan datang langsung ke perpustakaan SMKN 40 Jakarta atau hubungi pustakawan. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?'
            ]);
        }
    }

    /**
     * Preprocess pesan pengguna
     */
    private function preprocessMessage($message)
    {
        // Bersihkan pesan dari karakter yang tidak diinginkan
        $message = trim($message);
        $message = preg_replace('/\s+/', ' ', $message); // Normalize whitespace
        
        // Tambahkan konteks jika pesan sangat singkat
        if (strlen($message) < 10) {
            $message = "Saya ingin bertanya tentang: " . $message;
        }
        
        return $message;
    }

    /**
     * Postprocess balasan dari AI
     */
    private function postprocessReply($reply)
    {
        // Bersihkan reply
        $reply = trim($reply);
        
        // Pastikan menggunakan bahasa Indonesia jika ada bahasa Inggris
        if ($this->containsEnglish($reply)) {
            // Ganti beberapa kata Inggris umum
            $replacements = [
                'Hello' => 'Halo',
                'Hi' => 'Halo',
                'Good morning' => 'Selamat pagi',
                'Good afternoon' => 'Selamat siang',
                'Good evening' => 'Selamat sore',
                'Thank you' => 'Terima kasih',
                'Sorry' => 'Maaf',
                'Please' => 'Silakan',
                'Welcome' => 'Selamat datang',
                'Library' => 'Perpustakaan',
                'Book' => 'Buku',
                'Available' => 'Tersedia',
                'Not available' => 'Tidak tersedia'
            ];
            
            foreach ($replacements as $english => $indonesian) {
                $reply = str_ireplace($english, $indonesian, $reply);
            }
        }
        
        // Pastikan ada sapaan di awal jika belum ada
        $greetings = ['halo', 'selamat', 'baik'];
        $hasGreeting = false;
        
        foreach ($greetings as $greeting) {
            if (stripos($reply, $greeting) === 0) {
                $hasGreeting = true;
                break;
            }
        }
        
        if (!$hasGreeting) {
            $reply = 'Halo! ' . $reply;
        }
        
        // Pastikan ada penutup yang sesuai
        $closingPattern = '/apakah ada yang bisa saya bantu lagi terkait perpustakaan\?/i';
        
        if (!preg_match($closingPattern, $reply)) {
            // Hapus tanda tanya atau titik di akhir jika ada
            $reply = rtrim($reply, '.?!');
            $reply .= '. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?';
        }
        
        return $reply;
    }

    /**
     * Cek apakah teks mengandung bahasa Inggris
     */
    private function containsEnglish($text)
    {
        // Kata-kata Inggris umum yang sering muncul
        $englishWords = [
            'hello', 'hi', 'good', 'morning', 'afternoon', 'evening',
            'thank', 'you', 'sorry', 'please', 'welcome', 'library',
            'book', 'available', 'information', 'help', 'service',
            'the', 'and', 'or', 'but', 'with', 'for', 'from', 'to'
        ];
        
        $words = preg_split('/\s+/', strtolower($text));
        
        foreach ($words as $word) {
            // Bersihkan dari tanda baca
            $cleanWord = preg_replace('/[^\w]/', '', $word);
            
            if (in_array($cleanWord, $englishWords) && strlen($cleanWord) > 2) {
                return true;
            }
        }
        
        return false;
    }
}