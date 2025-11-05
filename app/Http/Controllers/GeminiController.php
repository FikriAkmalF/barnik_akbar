<?php

namespace App\Http\Controllers;

use App\Models\DataKepuasan;
use GuzzleHttp\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GeminiController extends Controller
{
    // Properti dan konstruktor tetap sama
    protected $geminiApiKey;
    protected $httpClient;
    protected $geminiModel;

    public function __construct()
    {
        $this->geminiApiKey = env('GEMINI_API_KEY');
        $this->httpClient = new Client();
        $this->geminiModel = 'gemini-1.5-flash-latest';
    }

    private function getGeminiApiUrl(): string
    {
        if (empty($this->geminiApiKey)) {
            Log::error('GEMINI_API_KEY tidak ditemukan di file .env.');
            throw new \Exception('GEMINI_API_KEY tidak tersedia.');
        }
        return "https://generativelanguage.googleapis.com/v1beta/models/{$this->geminiModel}:generateContent?key={$this->geminiApiKey}";
    }

    // Fungsi calculateNaiveBayes tetap sama dan sudah benar
    private function calculateNaiveBayes(array $data_kepuasan, string $konsumen, array $kategori, array $newData): string
    {
        $total_responden = count($data_kepuasan);
        $probabilitas = [];

        foreach ($kategori as $label) {
            $probabilitas[$label] = [
                'count' => 0,
                'pelayanan' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'kualitas_produk' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'harga' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'kenyamanan_bertransaksi' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
            ];
        }

        foreach ($data_kepuasan as $data) {
            $kategori_label = $kategori[$data['pelayanan']];
            $probabilitas[$kategori_label]['count']++;
            $probabilitas[$kategori_label]['pelayanan'][$data['pelayanan']]++;
            $probabilitas[$kategori_label]['kualitas_produk'][$data['kualitas_produk']]++;
            $probabilitas[$kategori_label]['harga'][$data['harga']]++;
            $probabilitas[$kategori_label]['kenyamanan_bertransaksi'][$data['kenyamanan_bertransaksi']]++;
        }
        
        $hasil = [];
        foreach ($kategori as $label) {
            $prior = $probabilitas[$label]['count'] > 0 ? $probabilitas[$label]['count'] / $total_responden : 0;
            $denominator = $probabilitas[$label]['count'] + 4;
            $prob_pelayanan = ($probabilitas[$label]['pelayanan'][$newData['pelayanan']] + 1) / $denominator;
            $prob_produk = ($probabilitas[$label]['kualitas_produk'][$newData['kualitas_produk']] + 1) / $denominator;
            $prob_harga = ($probabilitas[$label]['harga'][$newData['harga']] + 1) / $denominator;
            $prob_kenyamanan = ($probabilitas[$label]['kenyamanan_bertransaksi'][$newData['kenyamanan_bertransaksi']] + 1) / $denominator;
            $posterior = $prior * $prob_pelayanan * $prob_produk * $prob_harga * $prob_kenyamanan;
            $hasil[$label] = $posterior;
        }

        $klasifikasi_naive_bayes = 'Tidak Diketahui';
        if (!empty($hasil)) {
            $hasil_tertinggi = array_keys($hasil, max($hasil));
            $klasifikasi_naive_bayes = reset($hasil_tertinggi);
        }

        return $klasifikasi_naive_bayes;
    }

    public function sendMessageToGemini(Request $request): JsonResponse
    {
        $userMessage = $request->input('message');
        Log::info('Pesan diterima dari user (Chatbot): ' . $userMessage);

        if (!$userMessage) {
            return response()->json(['error' => 'Pesan tidak boleh kosong.'], 400);
        }

        $konsumen = $this->extractKonsumen($userMessage);

        if ($konsumen) {
            $data_kepuasan = DataKepuasan::all()->makeHidden(['id', 'created_at', 'updated_at'])->toArray();
            $target_konsumen = null;

            foreach ($data_kepuasan as $data) {
                if (Str::lower($data['konsumen']) === Str::lower($konsumen)) {
                    $target_konsumen = $data;
                    break;
                }
            }

            if ($target_konsumen) {
                $kategori = [
                    4 => 'Sangat Puas',
                    3 => 'Puas',
                    2 => 'Kurang Puas',
                    1 => 'Tidak Puas',
                ];

                $klasifikasi = $this->calculateNaiveBayes($data_kepuasan, $konsumen, $kategori, $target_konsumen);
                
                // Membangun respons secara langsung, tanpa memanggil API Gemini
                $botResponse = "Hallo {$target_konsumen['konsumen']}, Terima kasih atas waktu dan tanggapan Anda mengenai pengalaman berbelanja di Barnik Akbar! Berdasarkan penilaian Anda, kami melihat bahwa Anda memberikan skor pelayanan ({$target_konsumen['pelayanan']}), kualitas produk ({$target_konsumen['kualitas_produk']}), harga ({$target_konsumen['harga']}) dan kenyamanan bertransaksi ({$target_konsumen['kenyamanan_bertransaksi']}) dapat disimpulkan bahwa Anda merasa ({$klasifikasi}) berbelanja di toko kami! Terima Kasih!";
                
                Log::info('Respons dibuat secara lokal untuk konsumen: ' . $konsumen);
                return response()->json(['response' => $botResponse]);

            } else {
                // Jika konsumen tidak ditemukan, baru panggil API Gemini untuk respons umum
                $prompt = "Maaf, data konsumen dengan nama '{$konsumen}' tidak ditemukan. Apakah ada hal lain yang bisa saya bantu?";
                try {
                    $response = $this->httpClient->post(
                        $this->getGeminiApiUrl(),
                        [
                            'headers' => ['Content-Type' => 'application/json'],
                            'json' => ['contents' => [['parts' => [['text' => $prompt]]]]]
                        ]
                    );
                    $responseBody = json_decode($response->getBody(), true);
                    $botResponse = $responseBody['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, tidak ada respons yang dihasilkan.';
                    return response()->json(['response' => $botResponse]);
                } catch (\Exception $e) {
                    Log::error('Gagal berkomunikasi dengan API Gemini: ' . $e->getMessage());
                    return response()->json(['error' => 'Gagal berkomunikasi dengan API Gemini: ' . $e->getMessage()], 500);
                }
            }
        }

        // Jika tidak ada nama konsumen, gunakan API Gemini untuk respons umum
        try {
            $response = $this->httpClient->post(
                $this->getGeminiApiUrl(),
                [
                    'headers' => ['Content-Type' => 'application/json'],
                    'json' => ['contents' => [['parts' => [['text' => $userMessage]]]]]
                ]
            );
            $responseBody = json_decode($response->getBody(), true);
            $botResponse = $responseBody['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, tidak ada respons yang dihasilkan.';
            return response()->json(['response' => $botResponse]);
        } catch (\Exception $e) {
            Log::error('Gagal berkomunikasi dengan API Gemini: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal berkomunikasi dengan API Gemini: ' . $e->getMessage()], 500);
        }
    }

    private function extractKonsumen(string $message): ?string
    {
        // Pola regex yang lebih fleksibel
        $patterns = [
            '/(?:Seberapa puas konsumen|bagaimana kepuasan konsumen|tingkat kepuasan konsumen)\s+([A-Za-z\s]+)\??$/i',
            '/(?:konsumen|pelanggan)\s+([A-Za-z\s]+)\??$/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $message, $matches)) {
                return trim($matches[1]);
            }
        }
        return null;
    }
}