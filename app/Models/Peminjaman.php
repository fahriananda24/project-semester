<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembalikan' => 'date'
    ];
    protected $fillable = [
        'nama_peminjam',
        'nama_alat',
        'id_alat',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembalikan',
        'barcode'
    ];
}
