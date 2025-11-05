<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable; // Opsional, untuk notifikasi

    protected $table = 'admins'; // Pastikan nama tabelnya 'admins'

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'username',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Jika Anda ingin menggunakan 'username' sebagai field otentikasi, tidak perlu
    // mengubah config/auth.php, tetapi kita akan menanganinya di controller.
}