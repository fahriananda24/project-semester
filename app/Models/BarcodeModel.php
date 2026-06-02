<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeModel extends Model
{
    protected $table ='barcode';
    protected $primaryKey = 'id_barcode';
    protected $fillable = [
        'id_user',
        'nama_peminjam',
        'id_alat',
        'nama_alat',
        'jumlah',
        'barcode'
    ];
}
