<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permintaan extends Model
{
    protected $table = 'permintaan';
    protected $casts = [
        'tanggal_pinjam'=> 'date',
        'tanggal_kembalikan'=>'date'
    ];

    protected $fillable = [
        'nama_alat',
        'id_user',
        'id_alat',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembalikan',
        'keterangan',
        'feedback',
        'barcode',
        'nama_peminjam'
    ];

}
