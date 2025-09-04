<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TipeKosan;
use Illuminate\Http\Request;
use OpenTelemetry\API\Trace\TracerProviderInterface;
use Psr\Log\LoggerInterface;

class TipeKosanController extends Controller
{

    private $tracer;
    private $logger;

     public function __construct(TracerProviderInterface $tracerProvider, LoggerInterface $logger)
    {
        // Buat tracer khusus controller ini
        $this->tracer = $tracerProvider->getTracer('app.tipe-kosan');
        $this->logger = $logger;
    }

    /**
     * List semua tipe kosan
     */
    public function index()
    {

        $span = $this->tracer->spanBuilder('GET /api/tipe-kosan')->startSpan();
        $scope = $span->activate();
        
        try {
            $tipe = TipeKosan::with('kamarKos')->get();

            $this->logger->info('Ambil list tipe kosan', [
                'count' => $tipe->count()
            ]);

            return response()->json($tipe);
        } catch (\Throwable $e) {
            $this->logger->error('Gagal ambil tipe kosan', ['error' => $e->getMessage()]);
            $span->recordException($e);
            throw $e;
        } finally {
            $span->end();
            $scope->detach();
        }
    }

    /**
     * Detail tipe kosan
     */
    public function show($id)
    {
        $tipe = TipeKosan::with('kamarKos')->findOrFail($id);
        return response()->json($tipe);
    }

    /**
     * Tambah tipe kosan (Admin only)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tipe' => 'required|string|max:100|unique:tipe_kosan,nama_tipe',
            'deskripsi' => 'nullable|string',
        ]);

        $tipe = TipeKosan::create($validated);

        return response()->json([
            'message' => 'Tipe kosan berhasil ditambahkan',
            'data'    => $tipe
        ], 201);
    }

    /**
     * Update tipe kosan (Admin only)
     */
    public function update(Request $request, $id)
    {
        $tipe = TipeKosan::findOrFail($id);

        $validated = $request->validate([
            'nama_tipe' => 'sometimes|string|max:100|unique:tipe_kosan,nama_tipe,' . $tipe->id,
            'deskripsi' => 'nullable|string',
        ]);

        $tipe->update($validated);

        return response()->json([
            'message' => 'Tipe kosan berhasil diupdate',
            'data'    => $tipe
        ]);
    }

    /**
     * Hapus tipe kosan (Admin only)
     */
    public function destroy($id)
    {
        $tipe = TipeKosan::findOrFail($id);
        $tipe->delete();

        return response()->json(['message' => 'Tipe kosan berhasil dihapus']);
    }
}
