<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DaftarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DaftarServiceController extends Controller
{
    // Menampilkan semua daftar servis
    public function index()
    {
        $daftarService = DaftarService::with([
            'pelanggan',
            'kendaraan'
        ])->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar servis berhasil ditampilkan',
            'data' => $daftarService
        ], 200);
    }

    // Menambahkan daftar servis
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'keluhan_kendaraan' => 'required|string',
            'tanggal_servis' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $daftarService = DaftarService::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Daftar servis berhasil ditambahkan',
            'data' => $daftarService->load(['pelanggan', 'kendaraan'])
        ], 201);
    }

    // Menampilkan detail daftar servis
    public function show(string $id)
    {
        $daftarService = DaftarService::with([
            'pelanggan',
            'kendaraan'
        ])->find($id);

        if (!$daftarService) {
            return response()->json([
                'success' => false,
                'message' => 'Daftar servis tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail daftar servis berhasil ditampilkan',
            'data' => $daftarService
        ], 200);
    }

    // Mengubah daftar servis
    public function update(Request $request, string $id)
    {
        $daftarService = DaftarService::find($id);

        if (!$daftarService) {
            return response()->json([
                'success' => false,
                'message' => 'Daftar servis tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kendaraan_id' => [
                'sometimes', 'required',
                'exists:kendaraans,id'
            ],
            'pelanggan_id' => [
                'sometimes', 'required',
                'exists:pelanggans,id'
            ],
            'keluhan_kendaraan' => 'sometimes|required|string',
            'tanggal_servis' => 'sometimes|required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $daftarService->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Daftar servis berhasil diperbarui',
            'data' => $daftarService->load(['pelanggan', 'kendaraan'])
        ], 200);
    }

    // Menghapus daftar servis
    public function destroy(string $id)
    {
        $daftarService = DaftarService::find($id);

        if (!$daftarService) {
            return response()->json([
                'success' => false,
                'message' => 'Daftar servis tidak ditemukan'
            ], 404);
        }

        if ($daftarService->dataService()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Daftar servis tidak dapat dihapus karena sudah memiliki data service'
            ], 409);
        }

        $daftarService->delete();

        return response()->json([
            'success' => true,
            'message' => 'Daftar servis berhasil dihapus'
        ], 200);
    }
}
