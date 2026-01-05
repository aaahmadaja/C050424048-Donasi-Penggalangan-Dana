<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donatur extends Model
{
    protected $table = 'donaturs';
    protected $primaryKey = 'donatur_id';
    public $timestamps = true;

    protected $fillable = [
        'nama_donatur',
        'email_pengguna',
        'nomor_telepon',
    ];

    public function donasi()
    {
        return $this->hasMany(Donasi::class, 'donatur_id');
    }
}
