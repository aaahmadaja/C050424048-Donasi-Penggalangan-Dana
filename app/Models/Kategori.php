<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';
    protected $primaryKey = 'kategori_id';
    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'deskripsi_kampanye',
        'created_at'
    ];

    public function kampanye()
    {
        return $this->hasMany(Kampanye::class, 'kategori_id');
    }
}
