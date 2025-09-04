<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Booking;

class PembayaranController extends Controller
{
    /**
     * List pembayaran milik customer yang login
     */
    public function index()
    {
        $pembayaran = Pembayaran::with('booking.kamar')
            ->whereHas('booking', function ($query) {
                $query->where('customer_id', Auth::id());
            })
            ->get();

        return response()->json($pembayaran);
    }

    /**
     * Membuat pembayaran baru (customer)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id'    => 'required|exists:bookings,id',
            'jumlah_bayar'  => 'required|numeric|min:0',
            'metode_bayar'  => 'required|in:cash,transfer,e-wallet',
            'tanggal_bayar' => 'required|date',
        ]);

        // Pastikan booking milik customer yang sedang login
        $booking = Booking::where('id', $validated['booking_id'])
            ->where('customer_id', Auth::id())
            ->first();

        if (!$booking) {
            return response()->json(['message' => 'Booking tidak ditemukan'], 404);
        }

        // Cek apakah sudah ada pembayaran untuk booking ini
        if ($booking->pembayaran) {
            return response()->json(['message' => 'Booking ini sudah memiliki pembayaran'], 422);
        }

        $pembayaran = Pembayaran::create([
            'booking_id'    => $validated['booking_id'],
            'jumlah_bayar'  => $validated['jumlah_bayar'],
            'metode_bayar'  => $validated['metode_bayar'],
            'tanggal_bayar' => $validated['tanggal_bayar'],
            'status'        => 'pending',
        ]);

        return response()->json([
            'message' => 'Pembayaran berhasil dibuat, menunggu konfirmasi admin',
            'data'    => $pembayaran
        ], 201);
    }

    /**
     * Detail pembayaran
     */
    public function show($id)
    {
        $pembayaran = Pembayaran::with('booking.kamar')
            ->whereHas('booking', function ($query) {
                $query->where('customer_id', Auth::id());
            })
            ->findOrFail($id);

        return response()->json($pembayaran);
    }

    /**
     * Update status pembayaran (untuk admin)
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,sukses,gagal',
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Status pembayaran berhasil diupdate',
            'data'    => $pembayaran
        ]);
    }
}
