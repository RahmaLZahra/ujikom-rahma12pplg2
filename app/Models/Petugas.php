<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Petugas extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'petugas';

    // Pastikan tipe data ID benar
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'email',
        'username',
        'password',
        'level'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    public function getAuthIdentifierName()
    {
        return 'id';
    }
    
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'petugas_id');
    }
}
