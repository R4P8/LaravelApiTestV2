<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\KamarKos;

class BookingController extends Controller
{
    /**
     * List semua booking milik customer yang sedang login
     */
    public function index()
    {
        $bookings = Booking::with(['kamar', 'pembayaran'])
            ->where('customer_id', Auth::id())
            ->get();

        return response()->json($bookings);
    }

    /**
     * Buat booking baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kamar_id'        => 'required|exists:kamar_kos,id',
            'tanggal_booking' => 'required|date',
        ]);

        // Cek apakah kamar masih tersedia
        $kamar = KamarKos::findOrFail($validated['kamar_id']);
        if ($kamar->status !== 'available') {
            return response()->json([
                'message' => 'Kamar tidak tersedia'
            ], 422);
        }

        $booking = Booking::create([
            'customer_id'     => Auth::id(),
            'kamar_id'        => $validated['kamar_id'],
            'tanggal_booking' => $validated['tanggal_booking'],
            'status'          => 'pending',
        ]);

        // Update status kamar menjadi booked
        $kamar->update(['status' => 'booked']);

        return response()->json([
            'message' => 'Booking berhasil dibuat',
            'data'    => $booking
        ], 201);
    }

    /**
     * Detail booking
     */
    public function show($id)
    {
        $booking = Booking::with(['kamar', 'pembayaran'])
            ->where('customer_id', Auth::id())
            ->findOrFail($id);

        return response()->json($booking);
    }

    /**
     * Batalkan booking
     */
    public function cancel($id)
    {
        $booking = Booking::where('customer_id', Auth::id())->findOrFail($id);

        if ($booking->status === 'cancelled') {
            return response()->json([
                'message' => 'Booking sudah dibatalkan'
            ], 422);
        }

        $booking->update(['status' => 'cancelled']);

        // Kembalikan kamar ke available
        $booking->kamar->update(['status' => 'available']);

        return response()->json([
            'message' => 'Booking berhasil dibatalkan'
        ]);
    }
}
