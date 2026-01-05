<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanDonasi extends Model
{
    protected $table = 'laporan_donasis';

    protected $fillable = [
        'jenis_laporan',
        'periode',
        'total_donasi',
        'total_dana',
        'dibuat_pada',
    ];
}
