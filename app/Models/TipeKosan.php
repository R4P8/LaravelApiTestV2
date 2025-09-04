<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipeKosan extends Model
{
    use HasFactory;

    /**
     * Nama tabel (default: tipe_kosans → kalau migrasi pakai nama "tipe_kosan" kita set manual)
     */
    protected $table = 'tipe_kosan';

    /**
     * Kolom yang bisa diisi mass-assignment
     */
    protected $fillable = [
        'nama_tipe',
        'deskripsi',
    ];

    /**
     * Relasi ke KamarKos
     */
    public function kamarKos()
    {
        return $this->hasMany(KamarKos::class, 'tipe_id');
    }
}
