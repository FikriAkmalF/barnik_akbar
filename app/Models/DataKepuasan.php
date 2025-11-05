<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataKepuasan extends Model
{
    use HasFactory;
    protected $table = 'data_kepuasan';

    protected $fillable = [
        'konsumen',
        'jenis_kelamin',
        'pelayanan',
        'kualitas_produk',
        'harga',
        'kenyamanan_bertransaksi'
    ];
}
