<?php

use App\Http\Controllers\DataKepuasanController;
use App\Http\Controllers\GeminiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\PerhitunganController;
// use App\Http\Controllers\TambahController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('home');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->name('dashboard');

// === Rute untuk Data Kepuasan ===

Route::get('/', [DataKepuasanController::class, 'create'])->name('tambah.data.create');

// Route untuk menyimpan data dari formulir
Route::post('/', [DataKepuasanController::class, 'store'])->name('tambah.data.store');

// Route untuk halaman login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// Route untuk Dashboard (halaman yang akan dituju setelah login)
// Tambahkan middleware 'auth' agar hanya yang sudah login yang bisa mengakses
Route::get('/dashboard', function () {
    return view('dashboard'); // Arahkan ke file resources/views/dashboard.blade.php
})->middleware('auth:web')->name('dashboard');

// Rute untuk menghapus data menggunakan metode DELETE
// '{id}' adalah parameter untuk ID data yang akan dihapus
Route::delete('/data/{id}', [DataKepuasanController::class, 'destroy'])->name('data.destroy');

// Rute baru untuk halaman perhitungan
// Rute ini akan memanggil metode 'index' pada PerhitunganController.
Route::get('/perhitungan', [PerhitunganController::class, 'index'])->name('perhitungan');

// ==================================

Route::get('/list-data', [DataKepuasanController::class, 'index'])->name('list_data');

// Rute untuk menampilkan halaman chatbot
Route::get('/chatbot', function () {
    return view('chatbot');
});
    
// Rute untuk mengirim pesan ke AI
Route::post('/chat/send-message', [GeminiController::class, 'sendMessageToGemini'])->name('chatbot.send');
// Route::post('/chat', [GeminiController::class, 'sendMessageToGemini']);

// Rute untuk menampilkan halaman edit data
Route::get('/data/{id}/edit', [DataKepuasanController::class, 'edit'])->name('data.edit');

// Rute untuk memproses pembaruan data menggunakan metode PUT
Route::put('/data/{id}', [DataKepuasanController::class, 'update'])->name('data.update');


// Route untuk Logout
Route::post('logout', [LogoutController::class, 'logout'])
    ->name('logout');