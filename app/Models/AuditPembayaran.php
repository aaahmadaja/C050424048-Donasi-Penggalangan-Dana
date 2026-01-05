<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditPembayaran extends Model
{
    protected $table = 'audit_pembayarans';

    protected $fillable = [
        'pembayaran_id',
        'user_id',
        'status_lama',
        'status_baru',
        'jumlah_pembayaran',
        'waktu_perubahan',
    ];
}
