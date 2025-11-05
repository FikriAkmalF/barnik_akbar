<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('img/barnik_akbar.jpg') }}">
    <title>Barnik Akbar</title>
</head>

<body>
    @extends('layout.navbar')

    @section('content')
        <!-- Kontainer untuk notifikasi SweetAlert -->
        @if (session('success'))
            <script>
                Swal.fire({
                    title: "Berhasil!",
                    text: "{{ session('success') }}",
                    icon: "success",
                    draggable: true
                });
            </script>
        @endif


        <!-- Kontainer baru untuk teks (full-width) -->
        {{-- <div class="container-fluid mt-2">
            <h5>Berikut adalah Data Kepuasan dari Responden</h5>
        </div> --}}


        <!-- Kontainer terpisah untuk tabel (centered) -->
        <div class="container card shadow-sm mt-2 p-4 bg-light">
            <div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content shadow-lg border-0">
                        <div class="modal-header text-dark" style="background-color: #f2e9e1; border-bottom: 1px solid #dee2e6;>
                            <h5 class="modal-title" id="editDataModalLabel">Edit Data Kepuasan Konsumen</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light p-4">
                            {{-- Form akan diisi action-nya oleh JavaScript/AJAX --}}
                            <form id="editForm" method="POST">
                                @csrf
                                @method('PUT')

                                {{-- ID Data yang akan diedit (Hidden Input) --}}
                                <input type="hidden" name="id" id="edit-id">

                                <div class="mb-3">
                                    <label for="edit-konsumen" class="form-label">Nama Konsumen</label>
                                    <input type="text" class="form-control" id="edit-konsumen" name="konsumen" required>
                                </div>

                                <div class="mb-3">
                                    <label for="edit-jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                    <select class="form-select" id="edit-jenis_kelamin" name="jenis_kelamin" required>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>

                                {{-- Nilai Kepuasan --}}
                                <div class="mb-3">
                                    <label for="edit-pelayanan" class="form-label">Kelas Pelayanan</label>
                                    <input type="number" class="form-control" id="edit-pelayanan" name="pelayanan"
                                        min="1" max="4" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit-kualitas_produk" class="form-label">Kualitas Produk</label>
                                    <input type="number" class="form-control" id="edit-kualitas_produk"
                                        name="kualitas_produk" min="1" max="4" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit-harga" class="form-label">Harga</label>
                                    <input type="number" class="form-control" id="edit-harga" name="harga" min="1"
                                        max="4" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit-kenyamanan_bertransaksi" class="form-label">Kenyamanan
                                        Bertransaksi</label>
                                    <input type="number" class="form-control" id="edit-kenyamanan_bertransaksi"
                                        name="kenyamanan_bertransaksi" min="1" max="4" required>
                                </div>

                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                    <button type="button" class="btn btn-outline-secondary"
                                        data-bs-dismiss="modal">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <h5 class="card-title">Berikut adalah Data Kepuasan dari Responden</h5>
            <div class="table-responsive">
                <table class="table table-striped table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>NO</th>
                            <th>Nama Konsumen</th>
                            <th>Jenis Kelamin</th>
                            <th>Kelas Pelayanan</th>
                            <th>Kualitas Produk</th>
                            <th>Harga</th>
                            <th>Kenyamanan Bertransaksi</th>
                            <th>Aksi</th> <!-- Kolom Aksi baru -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data_kepuasan as $data)
                            <tr>
                                <td>{{ $data->id }}</td>
                                <td>{{ $data->konsumen }}</td>
                                <td>{{ $data->jenis_kelamin }}</td>
                                <td>{{ $data->kelas_pelayanan }}</td>
                                <td>{{ $data->kualitas_produk }}</td>
                                <td>{{ $data->harga }}</td>
                                <td>{{ $data->kenyamanan_bertransaksi }}</td>
                                <td>
                                    <button type="button" class="btn btn-primary btn-sm edit-btn"
                                        data-id="{{ $data->id }}" data-bs-toggle="modal"
                                        data-bs-target="#editDataModal">
                                        Edit
                                    </button>

                                    <button type="button" class="btn btn-danger btn-sm delete-btn"
                                        data-id="{{ $data->id }}">
                                        Hapus
                                    </button>
                                    <form id="delete-form-{{ $data->id }}"
                                        action="{{ route('data.destroy', $data->id) }}" method="POST"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $data_kepuasan->links('pagination::bootstrap-5') }}
            </div>

        </div>
    @endsection

    @section('content')
        @if (session('success'))
            <script>
                // Pastikan Anda telah memuat library SweetAlert2 di layout.navbar
                Swal.fire({
                    title: "{{ session('success') }}",
                    icon: "success",
                    draggable: true
                });
            </script>
        @endif

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Tangkap semua tombol dengan kelas .delete-btn
                const deleteButtons = document.querySelectorAll('.delete-btn');

                deleteButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const dataId = this.getAttribute('data-id');
                        const formId = `delete-form-${dataId}`;

                        Swal.fire({
                            title: "Apa kamu yakin?",
                            text: "Data akan terhapus permanen!",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            confirmButtonText: "Ya, hapus!",
                            cancelButtonText: "Batalkan"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Kirimkan form DELETE jika pengguna mengonfirmasi
                                document.getElementById(formId).submit();
                            }
                        });
                    });
                });
            });
        </script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // ... (Logika SweetAlert DELETE Anda di sini) ...

                // =========================================================
                // Logika Edit (Modal dan AJAX)
                // =========================================================
                const editButtons = document.querySelectorAll('.edit-btn');
                const editForm = document.getElementById('editForm');

                editButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const dataId = this.getAttribute('data-id');

                        // 1. Tentukan URL untuk UPDATE
                        // Mengarahkan form ke route data.update: /data/{id}
                        const updateUrl = `{{ url('data') }}/${dataId}`;
                        editForm.setAttribute('action', updateUrl);

                        // 2. Fetch data via AJAX (menggunakan route data.edit yang sekarang mengembalikan JSON)
                        fetch(`{{ url('data') }}/${dataId}/edit`)
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Gagal mengambil data.');
                                }
                                return response.json();
                            })
                            .then(data => {
                                // 3. Isi form modal dengan data yang diterima
                                document.getElementById('edit-id').value = data.id;
                                document.getElementById('edit-konsumen').value = data.konsumen;
                                document.getElementById('edit-jenis_kelamin').value = data
                                    .jenis_kelamin;

                                // Isi field kepuasan
                                document.getElementById('edit-pelayanan').value = data.pelayanan;
                                document.getElementById('edit-kualitas_produk').value = data
                                    .kualitas_produk;
                                document.getElementById('edit-harga').value = data.harga;
                                document.getElementById('edit-kenyamanan_bertransaksi').value = data
                                    .kenyamanan_bertransaksi;

                                // Karena kita menggunakan data-bs-toggle="modal", modal akan otomatis muncul.
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                Swal.fire({
                                    title: "Error!",
                                    text: "Gagal memuat data untuk diedit.",
                                    icon: "error"
                                });
                            });
                    });
                });
            });
        </script>
    </body>
    </html>