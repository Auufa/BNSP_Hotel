<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanans';

    protected $fillable = [
        'Nama_Pemesanan',
        'Jenis_Kelamin',
        'Nomor_Identitas',
        'Tipe_Kamar',
        'Harga',
        'Tanggal_Pesan',
        'Durasi_Menginap',
        'Termasuk_Breakfeast',
        'Total_Bayar',
        'Discount',
    ];

    protected $casts = [
        'Tanggal_Pesan' => 'date',
    ];
}
