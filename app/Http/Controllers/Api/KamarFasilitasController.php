<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KamarFasilitas;
use App\Models\KamarKos;
use App\Models\Fasilitas;
use Illuminate\Http\Request;

class KamarFasilitasController extends Controller
{
    /**
     * List fasilitas pada kamar tertentu
     */
    public function index($kamarId)
    {
        $kamar = KamarKos::with('fasilitas')->findOrFail($kamarId);
        return response()->json($kamar->fasilitas);
    }

    /**
     * Tambahkan fasilitas ke kamar (Admin only)
     */
    public function store(Request $request, $kamarId)
    {
        $validated = $request->validate([
            'fasilitas_id' => 'required|exists:fasilitas,id',
        ]);

        $kamar = KamarKos::findOrFail($kamarId);

        // attach jika belum ada
        if ($kamar->fasilitas()->where('fasilitas_id', $validated['fasilitas_id'])->exists()) {
            return response()->json(['message' => 'Fasilitas sudah ada di kamar ini'], 422);
        }

        $kamar->fasilitas()->attach($validated['fasilitas_id']);

        return response()->json([
            'message' => 'Fasilitas berhasil ditambahkan ke kamar',
            'data'    => $kamar->load('fasilitas')
        ], 201);
    }

    /**
     * Hapus fasilitas dari kamar (Admin only)
     */
    public function destroy($kamarId, $fasilitasId)
    {
        $kamar = KamarKos::findOrFail($kamarId);

        if (!$kamar->fasilitas()->where('fasilitas_id', $fasilitasId)->exists()) {
            return response()->json(['message' => 'Fasilitas tidak ditemukan di kamar ini'], 404);
        }

        $kamar->fasilitas()->detach($fasilitasId);

        return response()->json(['message' => 'Fasilitas berhasil dihapus dari kamar']);
    }
}
