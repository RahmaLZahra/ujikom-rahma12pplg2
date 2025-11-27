<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';
    protected $fillable = ['judul'];

    public $timestamps = false;

    // Relasi dengan tabel foto
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'kategori_id');
    }

    // Accessor untuk nama_kategori (alias untuk judul)
    public function getNamaKategoriAttribute()
    {
        return $this->judul;
    }
}
