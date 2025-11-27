<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Foto extends Model
{
    use HasFactory, SoftDeletes; // Jika Anda menggunakan SoftDeletes

    protected $table = 'fotos'; // Pastikan nama tabel benar

    protected $fillable = [
        'judul_foto',
        'deskripsi_foto',
        'kategori_id', // Pastikan kolom ini ada di tabel 'fotos'
        'file_foto',   // Kolom untuk menyimpan nama file
        'status',      // Status foto (Aktif/Nonaktif)
        'petugas_id',  // ID petugas yang mengupload
    ];

    /**
     * Relasi ke model Kategori.
     */
    public function kategori()
    {
        // Asumsi relasi One-to-One atau Many-to-One
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Relasi ke model Petugas (jika diperlukan)
     */
    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'petugas_id');
    }

    public function likes()
    {
        return $this->hasMany(Like::class, 'foto_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'foto_id');
    }
}