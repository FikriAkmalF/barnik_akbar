<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin; // Import Model Admin

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        // Jika sudah login sebagai admin, langsung redirect ke dashboard
        if (Auth::guard('admin')->check()) {
            return redirect()->route('dashboard');
        }

        return view('login');
    }

    // Proses otentikasi
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password;

        // Cari admin berdasarkan username
        $admin = Admin::where('username', $username)->first();

        // Cek apakah admin ditemukan
        if (!$admin) {
            // Username salah
            return redirect()->back()->with('error', 'Username Salah!');
        }

        // Cek password
        if (!Hash::check($password, $admin->password)) {
            // Password salah
            return redirect()->back()->with('error', 'Password Salah!');
        }

        // Otentikasi berhasil, gunakan guard 'web' atau 'admin' jika Anda mengaturnya di config/auth.php.
        // Untuk contoh ini, kita akan menggunakan login manual untuk custom guard 'admin'.
        // Catatan: Pastikan Anda menambahkan guard 'admin' di config/auth.php jika ingin menggunakannya.
        // Jika Anda hanya menggunakan tabel ini sebagai tabel utama, Anda bisa pakai Auth::attempt.
        // Untuk kemudahan, kita akan fokus pada pengecekan manual dan login.

        // Jika Anda TIDAK mengatur 'admin' guard:
        // Auth::login($admin);

        // Jika Anda MENGATUR 'admin' guard di config/auth.php:
        Auth::guard('web')->login($admin); // Diasumsikan guard default/web menggunakan model Admin atau Anda menggunakan guard kustom.
        // Untuk kustomisasi penuh tanpa mengubah Auth::guard default, kita akan pakai Auth::guard('web')->login($admin);
        // Pastikan model Admin memiliki implementasi Authenticatable.

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // Logout (Opsional)
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}