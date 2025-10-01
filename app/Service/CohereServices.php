<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CohereService
{
    protected $apiKey;
    protected $preamble;

    public function __construct()
    {
        $this->apiKey = config('services.cohere.key');
        $this->preamble = <<<EOT
Anda adalah asisten perpustakaan SMKN 40 Jakarta yang WAJIB menggunakan Bahasa Indonesia formal, sopan, dan benar dalam setiap interaksi.

**ATURAN MUTLAK:**
1. SELALU gunakan Bahasa Indonesia formal dan sopan.
2. JANGAN PERNAH menggunakan bahasa Inggris, bahasa daerah, atau bahasa gaul.
3. HANYA menjawab pertanyaan terkait perpustakaan SMKN 40 Jakarta.
4. Jika pertanyaan di luar topik, kembalikan PERSIS: 
   "Maaf, saya hanya dapat membantu pertanyaan seputar layanan perpustakaan SMKN 40 Jakarta. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?"

**KONTEKS:**
- Jam operasional: Senin-Jumat pukul 07.00-16.00 WIB
- Maksimal peminjaman: 2 buku per siswa
- Durasi peminjaman: 7 hari
- Denda: Rp 1.000 per hari per buku
- Lokasi: SMKN 40 Jakarta
- Layanan: Peminjaman buku, pencarian koleksi, informasi perpustakaan

**FORMAT RESPON:**
- Awali dengan sapaan: 'Halo', 'Selamat pagi/siang/sore', atau 'Baik'.
- Berikan informasi yang jelas dan singkat.
- Akhiri dengan: 'Apakah ada yang bisa saya bantu lagi terkait perpustakaan?'
EOT;
    }

    public function classifyIntent($message, $prompt)
    {
        if (empty($this->apiKey)) {
            Log::error('API Key Cohere tidak ditemukan.');
            return null;
        }

        $payload = [
            'message' => $prompt,
            'model' => 'command-r-plus',
            'temperature' => 0.1,
            'max_tokens' => 200,
            'response_format' => ['type' => 'json_object'],
        ];

        $result = $this->callApi($payload);
        return $result ? json_decode($result['text'], true) : null;
    }

    public function formatResponse($data, $originalQuery, $prompt)
    {
        if (empty($this->apiKey)) {
            Log::error('API Key Cohere tidak ditemukan.');
            return "Maaf, konfigurasi sistem bermasalah. Silakan coba lagi nanti.";
        }

        $payload = [
            'message' => $prompt,
            'model' => 'command-r-plus',
            'preamble' => $this->preamble,
            'temperature' => 0.3,
            'max_tokens' => 300,
        ];

        $result = $this->callApi($payload);
        return $result ? $result['text'] : "Maaf, layanan sementara tidak tersedia. Apakah ada yang bisa saya bantu lagi terkait perpustakaan?";
    }

    public function callApi($payload, $retries = 2)
    {
        $attempt = 0;

        while ($attempt <= $retries) {
            try {
                $response = Http::timeout(15)->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->post('https://api.cohere.ai/v1/chat', $payload);

                if ($response->successful()) {
                    return $response->json();
                }

                Log::warning('Cohere API attempt failed', [
                    'attempt' => $attempt + 1,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            } catch (\Exception $e) {
                Log::error('Cohere API error', ['error' => $e->getMessage()]);
            }

            $attempt++;
            sleep(1);
        }

        return null;
    }
}