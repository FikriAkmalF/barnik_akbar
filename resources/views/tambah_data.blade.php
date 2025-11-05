<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ancizar+Serif:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('img/barnik_akbar.jpg') }}">
    <title>@yield('title', 'Barnik Akbar')</title>

    <style>
        /* PENTING: Menjamin full-screen (100% tinggi dan lebar viewport) */
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        body {
            font-family: "Ancizar Serif", serif;
            background-image: url('{{ asset('img/bg_form.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-color: transparent !important;
        }

        /* 3. Penyesuaian posisi Button */
        .custom-button-container {
            position: absolute;
            /* Menggunakan absolute untuk posisi bebas */
            bottom: 50px;
            /* Diubah: Lebih dekat ke bawah layar */
            right: 50px;
            /* Diubah: Lebih dekat ke kanan layar */
            z-index: 10;
            /* Pastikan tombol berada di atas elemen lain */
        }

        /* Style untuk tombol bergambar */
        .custom-button-image {
            width: 250px;
            /* Sesuaikan ukuran gambar tombol */
            height: auto;
            cursor: pointer;
            border: none;
            padding: 0;
            background: none;
        }

        /* Style tambahan untuk modal */
        .modal-content {
            border-radius: 10px;
        }

        .modal-title {
            font-family: 'Ancizar Serif', serif;
            font-weight: 700;
        }
    </style>
</head>

<body>

    {{-- 3. Area Penempatan Button pemicu Modal --}}
    <div class="custom-button-container">
        <button type="button" class="custom-button-image" data-bs-toggle="modal" data-bs-target="#surveyModal">
            {{-- Menggunakan gambar button_form.jpg sebagai tombol --}}
            <img src="{{ asset('img/button_form.jpg') }}" class="img-fluid custom-button-image"
                alt="Isi Survei Klik Di Sini">
            {{-- Pastikan path ke 'img/button_form.jpg' sudah benar --}}
        </button>
    </div>

    {{-- 2. Formulir dipindahkan ke dalam Modal Bootstrap --}}
    <div class="modal fade" id="surveyModal" tabindex="-1" aria-labelledby="surveyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="surveyModalLabel">Formulir Survei Kepuasan Pelanggan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Konten Formulir dimulai di sini --}}
                    <form id="surveyForm" action="{{ route('tambah.data.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="konsumen" class="form-label">Nama Konsumen</label>
                            <input type="text" class="form-control @error('konsumen') is-invalid @enderror"
                                id="konsumen" name="konsumen" value="{{ old('konsumen') }}" required>
                            @error('konsumen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki-laki"
                                        value="L" {{ old('jenis_kelamin') == 'L' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="laki-laki">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan"
                                        value="P" {{ old('jenis_kelamin') == 'P' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="perempuan">Perempuan</label>
                                </div>
                            </div>
                            @error('jenis_kelamin')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <div class="mb-4">
                            <h5 class="mb-3">Penilaian Kepuasan:</h5>

                            <label class="form-label">Apakah Anda merasa puas dengan pelayanan karyawan di toko
                                Barnik
                                Akbar?</label>
                            <div class="d-flex flex-wrap mb-3">
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="pelayanan" id="pelayanan_4"
                                        value="4" {{ old('pelayanan') == 4 ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="pelayanan_4">Sangat Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="pelayanan" id="pelayanan_3"
                                        value="3" {{ old('pelayanan') == 3 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="pelayanan_3">Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="pelayanan" id="pelayanan_2"
                                        value="2" {{ old('pelayanan') == 2 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="pelayanan_2">Kurang Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="pelayanan" id="pelayanan_1"
                                        value="1" {{ old('pelayanan') == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="pelayanan_1">Tidak Puas</label>
                                </div>
                            </div>
                            @error('pelayanan')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            <label class="form-label mt-3">Apakah Anda puas dengan kualitas perabot rumah tangga
                                yang dijual di
                                Toko Barnik Akbar?</label>
                            <div class="d-flex flex-wrap mb-3">
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="kualitas_produk"
                                        id="produk_4" value="4"
                                        {{ old('kualitas_produk') == 4 ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="produk_4">Sangat Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="kualitas_produk"
                                        id="produk_3" value="3"
                                        {{ old('kualitas_produk') == 3 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="produk_3">Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="kualitas_produk"
                                        id="produk_2" value="2"
                                        {{ old('kualitas_produk') == 2 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="produk_2">Kurang Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="kualitas_produk"
                                        id="produk_1" value="1"
                                        {{ old('kualitas_produk') == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="produk_1">Tidak Puas</label>
                                </div>
                            </div>
                            @error('kualitas_produk')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            <label class="form-label mt-3">Apakah Anda puas dengan kesesuaian harga perabot di Toko
                                Barnik
                                Akbar dengan kualitas yang ditawarkan?</label>
                            <div class="d-flex flex-wrap mb-3">
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="harga" id="harga_4"
                                        value="4" {{ old('harga') == 4 ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="harga_4">Sangat Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="harga" id="harga_3"
                                        value="3" {{ old('harga') == 3 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="harga_3">Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="harga" id="harga_2"
                                        value="2" {{ old('harga') == 2 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="harga_2">Kurang Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="harga" id="harga_1"
                                        value="1" {{ old('harga') == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="harga_1">Tidak Puas</label>
                                </div>
                            </div>
                            @error('harga')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            <label class="form-label mt-3">Apakah Anda puas dengan kemudahan dan kenyamanan proses
                                transaksi di Toko Barnik Akbar?</label>
                            <div class="d-flex flex-wrap mb-3">
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="kenyamanan_bertransaksi"
                                        id="transaksi_4" value="4"
                                        {{ old('kenyamanan_bertransaksi') == 4 ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="transaksi_4">Sangat Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="kenyamanan_bertransaksi"
                                        id="transaksi_3" value="3"
                                        {{ old('kenyamanan_bertransaksi') == 3 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="transaksi_3">Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="kenyamanan_bertransaksi"
                                        id="transaksi_2" value="2"
                                        {{ old('kenyamanan_bertransaksi') == 2 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="transaksi_2">Kurang Puas</label>
                                </div>
                                <div class="form-check form-check-inline me-3">
                                    <input class="form-check-input" type="radio" name="kenyamanan_bertransaksi"
                                        id="transaksi_1" value="1"
                                        {{ old('kenyamanan_bertransaksi') == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="transaksi_1">Tidak Puas</label>
                                </div>
                            </div>
                            @error('kenyamanan_bertransaksi')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Simpan Data</button>
                        </div>
                    </form>
                    {{-- Konten Formulir berakhir di sini --}}
                </div>
            </div>
        </div>
    </div>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Script untuk memicu Modal jika ada error validasi --}}
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var surveyModal = new bootstrap.Modal(document.getElementById('surveyModal'));
                surveyModal.show();
            });
        </script>
    @endif

    @if (session('success'))
        <script>
            Swal.fire({
                title: "Data Berhasil Disimpan!",
                icon: "success",
                draggable: true
            });
        </script>
    @endif
</body>

</html>
