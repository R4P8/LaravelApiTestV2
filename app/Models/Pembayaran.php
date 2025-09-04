<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    use HasFactory;

    /**
     * Nama tabel (opsional kalau pakai default plural "pembayarans")
     */
    protected $table = 'pembayaran';

    /**
     * Kolom yang bisa diisi mass-assignment
     */
    protected $fillable = [
        'booking_id',
        'tanggal_bayar',
        'jumlah_bayar',
        'metode_bayar',   // contoh: transfer, cash, e-wallet
        'status',         // contoh: pending, sukses, gagal
    ];

    /**
     * Relasi ke Booking
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
