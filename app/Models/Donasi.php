<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    protected $table = 'donasis'; 
    protected $primaryKey = 'id_donasi';
    public $timestamps = false;

    protected $fillable = [
        'kampanye_id',
        'donatur_id',
        'tanggal_donasi',
        'jumlah',
        'pesan',
    ];

    public function kampanye()
    {
        return $this->belongsTo(
            Kampanye::class,
            'kampanye_id',
            'kampanye_id'
        );
    }

    public function donatur()
    {
        return $this->belongsTo(
            Donatur::class,
            'donatur_id',
            'donatur_id'
        );
    }

    public function pembayaran()
    {
        return $this->hasOne(
            Pembayaran::class,
            'id_donasi',
            'id_donasi'
        );
    }
}

