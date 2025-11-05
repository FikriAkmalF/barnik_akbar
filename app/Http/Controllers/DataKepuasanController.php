<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataKepuasan;

class DataKepuasanController extends Controller
{
    public function index()
    {
        // Ambil data dari tabel 'data_kepuasan' dan paginasi 10 data per halaman
        $data_kepuasan = DataKepuasan::paginate(10);
        
        // Kirim data ke tampilan
        return view('list_data', ['data_kepuasan' => $data_kepuasan]);
    }

        public function create()
    {
        return view('tambah_data');
    }

    /**
     * Menyimpan data kepuasan pelanggan ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi data yang masuk
        $request->validate([
            'konsumen' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'pelayanan' => 'required|integer|between:1,4',
            'kualitas_produk' => 'required|integer|between:1,4',
            'harga' => 'required|integer|between:1,4',
            'kenyamanan_bertransaksi' => 'required|integer|between:1,4',
        ]);

        // Simpan data ke database
        DataKepuasan::create($request->all());

        return redirect()->back()->with('success', 'Data kepuasan pelanggan berhasil disimpan!');
    }


    // Method untuk menghapus data berdasarkan ID
    public function destroy($id)
    {
        $data = DataKepuasan::findOrFail($id);
        $data->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }


        /**
     * Menampilkan form untuk mengedit data kepuasan.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit($id)
    {
        $data_kepuasan = DataKepuasan::findOrFail($id);
        // Mengembalikan data sebagai respons JSON
        return response()->json($data_kepuasan);
    }

    /**
     * Memperbarui data kepuasan yang ada di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // Validasi data yang masuk
        $request->validate([
            'konsumen' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'pelayanan' => 'required|integer|between:1,4',
            'kualitas_produk' => 'required|integer|between:1,4',
            'harga' => 'required|integer|between:1,4',
            'kenyamanan_bertransaksi' => 'required|integer|between:1,4',
        ]);

        // Temukan data yang akan diperbarui
        $data = DataKepuasan::findOrFail($id);
        
        // Perbarui data
        $data->update($request->all());

        // Redirect ke halaman list_data dan kirim session 'success'
        // Kita ubah pesan ini sesuai permintaan notifikasi kustom.
        return redirect()->route('list_data')->with('success', 'Data Berhasil Diubah!');
    }
}