<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kampanye extends Model
{
    use HasFactory;

    protected $table = 'kampanyes';
    protected $primaryKey = 'kampanye_id';
    
    public $timestamps = false;

    protected $fillable = [
        'pengguna_id',
        'kategori_id',
        'judul_kampanye',
        'deskripsi_kampanye',
        'dana_terkumpul',
        'target_dana',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_kampanye',
    ];

    public static function canViewAny(): bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isOwner();
    }

    public static function canCreate(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id', 'id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'kategori_id');
    }

    public function donasi()
    {
        return $this->hasMany(Donasi::class, 'kampanye_id', 'kampanye_id');
    }
}
