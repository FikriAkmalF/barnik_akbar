@extends('layout.navbar')

@section('content')
    <div class="container d-flex justify-content-center mt-5">
        <div class="card shadow-lg p-4" style="width: 100%; max-width: 600px;">
            <div class="card-body">
                <h5 class="card-title text-center mb-4">Edit Data Kepuasan Konsumen</h5>

                <form action="{{ route('data.update', $data_kepuasan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="konsumen" class="form-label">Nama Konsumen</label>
                        <input type="text" class="form-control" id="konsumen" name="konsumen" value="{{ old('konsumen', $data_kepuasan->konsumen) }}" required>
                        @error('konsumen')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="L" {{ old('jenis_kelamin', $data_kepuasan->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $data_kepuasan->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="pelayanan" class="form-label">Kelas Pelayanan</label>
                        <input type="number" class="form-control" id="pelayanan" name="pelayanan" value="{{ old('pelayanan', $data_kepuasan->pelayanan) }}" min="1" max="4" required>
                        @error('pelayanan')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kualitas_produk" class="form-label">Kualitas Produk</label>
                        <input type="number" class="form-control" id="kualitas_produk" name="kualitas_produk" value="{{ old('kualitas_produk', $data_kepuasan->kualitas_produk) }}" min="1" max="4" required>
                        @error('kualitas_produk')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="harga" name="harga" value="{{ old('harga', $data_kepuasan->harga) }}" min="1" max="4" required>
                        @error('harga')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kenyamanan_bertransaksi" class="form-label">Kenyamanan Bertransaksi</label>
                        <input type="number" class="form-control" id="kenyamanan_bertransaksi" name="kenyamanan_bertransaksi" value="{{ old('kenyamanan_bertransaksi', $data_kepuasan->kenyamanan_bertransaksi) }}" min="1" max="4" required>
                        @error('kenyamanan_bertransaksi')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('list_data') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection