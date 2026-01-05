<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $primaryKey = 'pembayaran_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'id_donasi',
        'metode_pembayaran',
        'status_pembayaran',
        'jumlah_pembayaran',
        'tanggal_pembayaran',
    ];

    public function donasi()
    {
        return $this->belongsTo(
            Donasi::class,
            'id_donasi',
            'id_donasi'
        );
    }

    public static function canCreate(): bool
    {
        return auth()->user()->isAdmin();
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->isAdmin();
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->isAdmin();
    }

    public static function booted()
    {
        static::updating(function ($pembayaran) {
            if ($pembayaran->getOriginal('status_pembayaran') === 'berhasil') {
                throw new \Exception('Pembayaran berhasil, tidak dapat diubah.');
            }
        });

        static::deleting(function ($pembayaran) {
            if ($pembayaran->status_pembayaran === 'berhasil') {
                throw new \Exception('Pembayaran berhasil, tidak dapat dihapus.');
            }
        });
    }
}

