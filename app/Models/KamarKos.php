<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KamarKos extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional, default = kamar_kos)
     */
    protected $table = 'kamar_kos';

    /**
     * Kolom yang bisa diisi mass-assignment
     */
    protected $fillable = [
        'no_kos',
        'lantai',
        'harga',
        'status',     // available / booked / maintenance
        'tipe_id',    // foreign key ke tipe_kosan
    ];

    /**
     * Relasi ke TipeKosan
     */
    public function tipe()
    {
        return $this->belongsTo(TipeKosan::class, 'tipe_id');
    }

    /**
     * Relasi ke Booking
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'kamar_id');
    }

    /**
     * Relasi ke Fasilitas (Many-to-Many)
     */
    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'kamar_fasilitas', 'kamar_id', 'fasilitas_id');
    }
}
