<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KamarKos;


class KamarKosController extends Controller
{
    /**
     * Daftar semua kamar kos
     * Bisa diakses semua user
     */
    
    public function index(Request $request)
    {
        $query = KamarKos::with(['tipe', 'fasilitas']);

        // Filter status kamar (optional ?status=available)
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tipe kosan (optional ?tipe_id=1)
        if ($request->has('tipe_id')) {
            $query->where('tipe_id', $request->tipe_id);
        }

        $kamar = $query->get();

        return response()->json($kamar);
    }

    /**
     * Detail kamar kos tertentu
     */
    public function show($id)
    {
        $kamar = KamarKos::with(['tipe', 'fasilitas', 'bookings'])->findOrFail($id);

        return response()->json($kamar);
    }

    /**
     * Tambah kamar kos baru (admin only)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_kos'   => 'required|string|unique:kamar_kos,no_kos',
            'lantai'   => 'required|integer',
            'harga'    => 'required|numeric|min:0',
            'status'   => 'required|in:available,booked,maintenance',
            'tipe_id'  => 'required|exists:tipe_kosan,id',
            'fasilitas'=> 'array|nullable', // id fasilitas
        ]);

        $kamar = KamarKos::create($validated);

        if (!empty($validated['fasilitas'])) {
            $kamar->fasilitas()->sync($validated['fasilitas']);
        }

        return response()->json([
            'message' => 'Kamar kos berhasil ditambahkan',
            'data'    => $kamar->load('tipe', 'fasilitas')
        ], 201);
    }

    /**
     * Update kamar kos (admin only)
     */
    public function update(Request $request, $id)
    {
        $kamar = KamarKos::findOrFail($id);

        $validated = $request->validate([
            'no_kos'   => 'sometimes|string|unique:kamar_kos,no_kos,' . $kamar->id,
            'lantai'   => 'sometimes|integer',
            'harga'    => 'sometimes|numeric|min:0',
            'status'   => 'sometimes|in:available,booked,maintenance',
            'tipe_id'  => 'sometimes|exists:tipe_kosan,id',
            'fasilitas'=> 'array|nullable',
        ]);

        $kamar->update($validated);

        if (isset($validated['fasilitas'])) {
            $kamar->fasilitas()->sync($validated['fasilitas']);
        }

        return response()->json([
            'message' => 'Kamar kos berhasil diupdate',
            'data'    => $kamar->load('tipe', 'fasilitas')
        ]);
    }

    /**
     * Hapus kamar kos (admin only)
     */
    public function destroy($id)
    {
        $kamar = KamarKos::findOrFail($id);
        $kamar->delete();

        return response()->json(['message' => 'Kamar kos berhasil dihapus']);
    }
}
