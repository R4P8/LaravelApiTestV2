<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional kalau default plural "bookings")
     */
    protected $table = 'booking';

    /**
     * Kolom yang bisa diisi mass-assignment
     */
    protected $fillable = [
        'customer_id',
        'kamar_id',
        'tanggal_booking',
        'status', 
    ];

    /**
     * Relasi ke Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Relasi ke KamarKos
     */
    public function kamar()
    {
        return $this->belongsTo(KamarKos::class, 'kamar_id');
    }

    /**
     * Relasi ke Pembayaran
     */
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'booking_id');
    }
}
