<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @extends('layout.navbar')

    @section('content')
        <div class="container mt-2">
            <!-- Bagian untuk hasil Naive Bayes per data -->
            @if (isset($klasifikasi_per_data) && !empty($klasifikasi_per_data))
                <div class="card shadow-sm mt-2 p-4 bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Hasil Klasifikasi Naive Bayes per Konsumen</h5>
                        <div class="d-flex gap-2">
                            <!-- Tombol baru untuk menampilkan rekapitulasi -->
                            <button class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#rekapitulasiModal">
                                Rekapitulasi Kepuasan Pelanggan
                            </button>
                            <!-- Tombol untuk menampilkan total hasil -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#totalHasilModal">
                                Lihat Total Hasil
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered text-center mt-3">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Konsumen</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Pelayanan</th>
                                    <th>Kualitas Produk</th>
                                    <th>Harga</th>
                                    <th>Kenyamanan Bertransaksi</th>
                                    <th>Klasifikasi Naive Bayes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($klasifikasi_per_data as $data)
                                    <tr>
                                        <td>{{ $data['id_konsumen'] }}</td>
                                        <td>{{ $data['konsumen'] }}</td>
                                        <td>{{ $data['jenis_kelamin'] }}</td>
                                        <td>{{ $data['pelayanan'] }}</td>
                                        <td>{{ $data['kualitas_produk'] }}</td>
                                        <td>{{ $data['harga'] }}</td>
                                        <td>{{ $data['kenyamanan_bertransaksi'] }}</td>
                                        <td><span class="badge {{ $data['klasifikasi_naive_bayes'] === 'Sangat Puas' ? 'bg-success' : ($data['klasifikasi_naive_bayes'] === 'Puas' ? 'bg-primary' : ($data['klasifikasi_naive_bayes'] === 'Kurang Puas' ? 'bg-warning' : 'bg-danger')) }}">{{ $data['klasifikasi_naive_bayes'] }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Tambahkan tautan paginasi di sini -->
                    <div class="d-flex justify-content-center mt-3">
                        {{ $paginated_data->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @else
                <div class="alert alert-danger text-center mt-4" role="alert">
                    Untuk saat ini tidak ada data.
                </div>
            @endif

        </div>

        <!-- Modal untuk Total Hasil -->
        <div class="modal fade" id="totalHasilModal" tabindex="-1" aria-labelledby="totalHasilModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="totalHasilModalLabel">Total Hasil Klasifikasi Naive Bayes</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Sangat Puas</td>
                                    <td><span class="badge bg-success">{{ $total_klasifikasi['Sangat Puas'] ?? 0 }}</span></td>
                                </tr>
                                <tr>
                                    <td>Puas</td>
                                    <td><span class="badge bg-primary">{{ $total_klasifikasi['Puas'] ?? 0 }}</span></td>
                                </tr>
                                <tr>
                                    <td>Kurang Puas</td>
                                    <td><span class="badge bg-warning">{{ $total_klasifikasi['Kurang Puas'] ?? 0 }}</span></td>
                                </tr>
                                <tr>
                                    <td>Tidak Puas</td>
                                    <td><span class="badge bg-danger">{{ $total_klasifikasi['Tidak Puas'] ?? 0 }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal baru untuk Rekapitulasi Kepuasan Pelanggan -->
        <div class="modal fade" id="rekapitulasiModal" tabindex="-1" aria-labelledby="rekapitulasiModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rekapitulasiModalLabel">Rekapitulasi Kepuasan Pelanggan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered table-striped text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kategori</th>
                                    <th>Sangat Puas</th>
                                    <th>Puas</th>
                                    <th>Kurang Puas</th>
                                    <th>Tidak Puas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Pelayanan</td>
                                    <td>{{ $rekapitulasi['pelayanan']['Sangat Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['pelayanan']['Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['pelayanan']['Kurang Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['pelayanan']['Tidak Puas'] ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td>Kualitas Produk</td>
                                    <td>{{ $rekapitulasi['kualitas_produk']['Sangat Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['kualitas_produk']['Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['kualitas_produk']['Kurang Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['kualitas_produk']['Tidak Puas'] ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td>Harga</td>
                                    <td>{{ $rekapitulasi['harga']['Sangat Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['harga']['Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['harga']['Kurang Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['harga']['Tidak Puas'] ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td>Kenyamanan Bertransaksi</td>
                                    <td>{{ $rekapitulasi['kenyamanan_bertransaksi']['Sangat Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['kenyamanan_bertransaksi']['Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['kenyamanan_bertransaksi']['Kurang Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi['kenyamanan_bertransaksi']['Tidak Puas'] ?? 0 }}</td>
                                </tr>
                                <tr class="fw-bold">
                                    <td>Total</td>
                                    <td>{{ $rekapitulasi_total['Sangat Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi_total['Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi_total['Kurang Puas'] ?? 0 }}</td>
                                    <td>{{ $rekapitulasi_total['Tidak Puas'] ?? 0 }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @endsection
</body>
</html>
