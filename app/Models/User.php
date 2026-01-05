<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'nama_donatur',
        'email_pengguna',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function isAdmin() : bool
    {
        return $this->role === 'admin';
    }

    public function isOwner() : bool 
    {
        return $this->role === 'owner';
    }

    public function isUser() : boolval
    {
        return $this->role === 'user';
    }

    public function getFilamentName(): string
    {
        return $this->nama_donatur;
    }

    
    public function kampanye()
    {
        return $this->hasMany(Kampanye::class, 'pengguna_id');
    }

    protected static function booted()
    {
        static::creating(function ($user) {
            $user->email_pengguna = $user->email;
            $user->role = $user->role ?? 'admin';
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
