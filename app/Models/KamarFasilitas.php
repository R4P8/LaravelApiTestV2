<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KamarFasilitas extends Model
{
    use HasFactory;

    /**
     * Nama tabel pivot
     */
    protected $table = 'kamar_fasilitas';

    /**
     * Kolom yang bisa diisi mass-assignment
     */
    protected $fillable = [
        'kamar_id',
        'fasilitas_id',
    ];

    /**
     * Relasi ke KamarKos
     */
    public function kamar()
    {
        return $this->belongsTo(KamarKos::class, 'kamar_id');
    }

    /**
     * Relasi ke Fasilitas
     */
    public function fasilitas()
    {
        return $this->belongsTo(Fasilitas::class, 'fasilitas_id');
    }
}
