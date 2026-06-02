<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Backup extends Model
{
    protected $table = 'backup';
    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembalikan' => 'date'
    ];

    protected $fillable = [
        'nama_alat',
        'id_alat',
        'id_user',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembalikan',
        'keterangan',
        'nama_peminjam'
    ];
}
