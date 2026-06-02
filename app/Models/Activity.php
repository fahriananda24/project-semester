<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $table = 'activity';
    protected $fillable = [
        'id_user',
        'nama_user',
        'activity',
        'status',
        'nama_petugas',
        'nama_barang',
        'jumlah'
    ];

}
