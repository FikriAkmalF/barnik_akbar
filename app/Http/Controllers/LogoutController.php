<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Menangani proses logout pengguna.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        // Menghapus sesi otentikasi
        Auth::logout();

        // Membatalkan (invalidate) dan meregenerasi sesi
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Mengalihkan pengguna ke route 'login' (yang harus mengarah ke view login.blade.php)
        return redirect('/login');
    }
}