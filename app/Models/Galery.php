<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Foto;

class Galery extends Model
{
    use HasFactory;

    protected $table = 'galeries'; // Pastikan nama tabel sesuai dengan yang ada di database
    protected $fillable = ['post_id', 'position', 'status'];

    public $timestamps = false;

    /**
     * Get all of the fotos for the Galery
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'gallery_id');
    }
}
