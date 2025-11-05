<?php

namespace App\Http\Controllers;

use App\Models\DataKepuasan;
use Illuminate\Http\Request;

class PerhitunganController extends Controller
{
    /**
     * Menghitung distribusi data kepuasan pelanggan
     * dan menampilkannya dalam bentuk grafik.
     */
    public function index()
    {
        // Ambil semua data dari database
        $data_kepuasan = DataKepuasan::all();
        $total_responden = $data_kepuasan->count();

        // Siapkan struktur untuk probabilitas
        $probabilitas = [
            'total' => $total_responden,
            'Sangat Puas' => [
                'count' => 0,
                'pelayanan' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'kualitas_produk' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'harga' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'kenyamanan_bertransaksi' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
            ],
            'Puas' => [
                'count' => 0,
                'pelayanan' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'kualitas_produk' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'harga' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'kenyamanan_bertransaksi' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
            ],
            'Kurang Puas' => [
                'count' => 0,
                'pelayanan' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'kualitas_produk' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'harga' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'kenyamanan_bertransaksi' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
            ],
            'Tidak Puas' => [
                'count' => 0,
                'pelayanan' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'kualitas_produk' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'harga' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
                'kenyamanan_bertransaksi' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
            ],
        ];

        $kategori = [
            4 => 'Sangat Puas',
            3 => 'Puas',
            2 => 'Kurang Puas',
            1 => 'Tidak Puas',
        ];

        // Siapkan struktur untuk rekapitulasi kepuasan pelanggan
        $rekapitulasi = [
            'pelayanan' => ['Sangat Puas' => 0, 'Puas' => 0, 'Kurang Puas' => 0, 'Tidak Puas' => 0],
            'kualitas_produk' => ['Sangat Puas' => 0, 'Puas' => 0, 'Kurang Puas' => 0, 'Tidak Puas' => 0],
            'harga' => ['Sangat Puas' => 0, 'Puas' => 0, 'Kurang Puas' => 0, 'Tidak Puas' => 0],
            'kenyamanan_bertransaksi' => ['Sangat Puas' => 0, 'Puas' => 0, 'Kurang Puas' => 0, 'Tidak Puas' => 0],
        ];

        // Hitung probabilitas prior, kondisional, dan rekapitulasi
        foreach ($data_kepuasan as $data) {
            // Periksa apakah kunci pelayanan ada sebelum mengaksesnya
            if (isset($kategori[$data->pelayanan])) {
                $kategori_label = $kategori[$data->pelayanan];
                $probabilitas[$kategori_label]['count']++;
                $probabilitas[$kategori_label]['pelayanan'][$data->pelayanan]++;
                $probabilitas[$kategori_label]['kualitas_produk'][$data->kualitas_produk]++;
                $probabilitas[$kategori_label]['harga'][$data->harga]++;
                $probabilitas[$kategori_label]['kenyamanan_bertransaksi'][$data->kenyamanan_bertransaksi]++;

                // Hitung rekapitulasi
                $rekapitulasi['pelayanan'][$kategori[$data->pelayanan]]++;
                $rekapitulasi['kualitas_produk'][$kategori[$data->kualitas_produk]]++;
                $rekapitulasi['harga'][$kategori[$data->harga]]++;
                $rekapitulasi['kenyamanan_bertransaksi'][$kategori[$data->kenyamanan_bertransaksi]]++;
            }
        }
        
        // Ambil data yang sudah dipaginasi
        $paginated_data = DataKepuasan::paginate(10);
        
        // Lakukan perhitungan Naive Bayes untuk setiap data (semua data, bukan hanya yang dipaginasi)
        $klasifikasi_per_data = [];
        $total_klasifikasi = [
            'Sangat Puas' => 0,
            'Puas' => 0,
            'Kurang Puas' => 0,
            'Tidak Puas' => 0,
        ];

        foreach ($data_kepuasan as $data) {
            $newData = [
                'konsumen' => $data->konsumen,
                'jenis_kelamin' => $data->jenis_kelamin,
                'pelayanan' => $data->pelayanan,
                'kualitas_produk' => $data->kualitas_produk,
                'harga' => $data->harga,
                'kenyamanan_bertransaksi' => $data->kenyamanan_bertransaksi,
            ];

            $hasil = [];
            foreach ($kategori as $label) {
                // Gunakan 0 sebagai nilai default jika data tidak ada untuk menghindari error
                $prior = $probabilitas[$label]['count'] > 0 ? $probabilitas[$label]['count'] / $total_responden : 0;

                // Menggunakan Laplace smoothing (+1 pada pembilang dan +4 pada penyebut) untuk menghindari probabilitas 0
                $denominator = $probabilitas[$label]['count'] > 0 ? $probabilitas[$label]['count'] + 4 : 4;
                $prob_pelayanan = (isset($probabilitas[$label]['pelayanan'][$newData['pelayanan']]) ? $probabilitas[$label]['pelayanan'][$newData['pelayanan']] + 1 : 1) / $denominator;
                $prob_produk = (isset($probabilitas[$label]['kualitas_produk'][$newData['kualitas_produk']]) ? $probabilitas[$label]['kualitas_produk'][$newData['kualitas_produk']] + 1 : 1) / $denominator;
                $prob_harga = (isset($probabilitas[$label]['harga'][$newData['harga']]) ? $probabilitas[$label]['harga'][$newData['harga']] + 1 : 1) / $denominator;
                $prob_kenyamanan = (isset($probabilitas[$label]['kenyamanan_bertransaksi'][$newData['kenyamanan_bertransaksi']]) ? $probabilitas[$label]['kenyamanan_bertransaksi'][$newData['kenyamanan_bertransaksi']] + 1 : 1) / $denominator;

                $posterior = $prior * $prob_pelayanan * $prob_produk * $prob_harga * $prob_kenyamanan;
                $hasil[$label] = $posterior;
            }

            $klasifikasi_naive_bayes = 'Tidak Diketahui';
            if (!empty($hasil)) {
                $hasil_tertinggi = array_keys($hasil, max($hasil));
                $klasifikasi_naive_bayes = reset($hasil_tertinggi);
            }

            // Simpan hasil klasifikasi per data untuk tabel yang dipaginasi
            // Periksa apakah data saat ini ada di halaman yang dipaginasi
            if ($paginated_data->contains('id', $data->id)) {
                $klasifikasi_per_data[] = [
                    'id_konsumen' => $data->id, // Menggunakan ID sebagai pengenal konsumen
                    'konsumen' => $data->konsumen,
                    'jenis_kelamin' => $data->jenis_kelamin,
                    'pelayanan' => $data->pelayanan,
                    'kualitas_produk' => $data->kualitas_produk,
                    'harga' => $data->harga,
                    'kenyamanan_bertransaksi' => $data->kenyamanan_bertransaksi,
                    'klasifikasi_naive_bayes' => $klasifikasi_naive_bayes,
                ];
            }

            // Hitung total klasifikasi keseluruhan data
            if (isset($total_klasifikasi[$klasifikasi_naive_bayes])) {
                $total_klasifikasi[$klasifikasi_naive_bayes]++;
            }
        }
        
        // Hitung total untuk setiap kolom dalam rekapitulasi
        $rekapitulasi_total = [
            'Sangat Puas' => $rekapitulasi['pelayanan']['Sangat Puas'] + $rekapitulasi['kualitas_produk']['Sangat Puas'] + $rekapitulasi['harga']['Sangat Puas'] + $rekapitulasi['kenyamanan_bertransaksi']['Sangat Puas'],
            'Puas' => $rekapitulasi['pelayanan']['Puas'] + $rekapitulasi['kualitas_produk']['Puas'] + $rekapitulasi['harga']['Puas'] + $rekapitulasi['kenyamanan_bertransaksi']['Puas'],
            'Kurang Puas' => $rekapitulasi['pelayanan']['Kurang Puas'] + $rekapitulasi['kualitas_produk']['Kurang Puas'] + $rekapitulasi['harga']['Kurang Puas'] + $rekapitulasi['kenyamanan_bertransaksi']['Kurang Puas'],
            'Tidak Puas' => $rekapitulasi['pelayanan']['Tidak Puas'] + $rekapitulasi['kualitas_produk']['Tidak Puas'] + $rekapitulasi['harga']['Tidak Puas'] + $rekapitulasi['kenyamanan_bertransaksi']['Tidak Puas'],
        ];

        // Tampilkan halaman dengan data hasil perhitungan, klasifikasi per data, dan rekapitulasi
        return view('perhitungan', compact('klasifikasi_per_data', 'paginated_data', 'total_klasifikasi', 'rekapitulasi', 'rekapitulasi_total'));
    }
}
