<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman_user extends Model
{
    protected $table = 'peminjaman_users';
    protected $fillable = [
        'id_user',
        'id_alat',
        'nama_peminjam',
        'nama_alat',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembalikan',
        'barcode'
    ];
}
