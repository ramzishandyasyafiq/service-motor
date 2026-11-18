<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DataServiceController extends Controller
{
    // Menampilkan semua data service
    public function index()
    {
        $dataService = DataService::with([
            'daftarService.pelanggan',
            'daftarService.kendaraan'
        ])->get();

        return response()->json([
            'success' => true,
            'message' => 'Data service berhasil ditampilkan',
            'data' => $dataService
        ], 200);
    }

    // Menambahkan data service
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'daftar_service_id' => 'required|exists:daftar_services,id',
            'estimasi_service' => 'required|numeric|min:0',
            'nama_mekanik' => 'required|string|max:255',
            'sparepart_pengganti' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $daftarService = \App\Models\DaftarService::find(
            $request->daftar_service_id
        );

        $dataService = DataService::create([
            'daftar_service_id' => $request->daftar_service_id,
            'keluhan' => $daftarService->keluhan_kendaraan,
            'estimasi_service' => $request->estimasi_service,
            'nama_mekanik' => $request->nama_mekanik,
            'sparepart_pengganti' => $request->sparepart_pengganti,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data service berhasil ditambahkan',
            'data' => $dataService->load([
                'daftarService.pelanggan',
                'daftarService.kendaraan'
            ])
        ], 201);
    }

    // Menampilkan detail data service
    public function show(string $id)
    {
        $dataService = DataService::with([
            'daftarService.pelanggan',
            'daftarService.kendaraan'
        ])->find($id);

        if (!$dataService) {
            return response()->json([
                'success' => false,
                'message' => 'Data service tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data service berhasil ditampilkan',
            'data' => $dataService
        ], 200);
    }

    // Mengubah data service
    public function update(Request $request, string $id)
    {
        $dataService = DataService::find($id);

        if (!$dataService) {
            return response()->json([
                'success' => false,
                'message' => 'Data service tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'daftar_service_id' => 'sometimes|required|exists:daftar_services,id',
            'estimasi_service' => 'sometimes|required|numeric|min:0',
            'nama_mekanik' => 'sometimes|required|string|max:255',
            'sparepart_pengganti' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only([
            'daftar_service_id',
            'estimasi_service',
            'nama_mekanik',
            'sparepart_pengganti',
        ]);

        if ($request->filled('daftar_service_id')) {
            $daftarService = \App\Models\DaftarService::find(
                $request->daftar_service_id
            );

            $data['keluhan'] = $daftarService->keluhan_kendaraan;
        }

        $dataService->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Data service berhasil diperbarui',
            'data' => $dataService->load([
                'daftarService.pelanggan',
                'daftarService.kendaraan'
            ])
        ], 200);
    }

    // Menghapus data service
    public function destroy(string $id)
    {
        $dataService = DataService::find($id);

        if (!$dataService) {
            return response()->json([
                'success' => false,
                'message' => 'Data service tidak ditemukan'
            ], 404);
        }

        if ($dataService->pembayaranService()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Data service tidak dapat dihapus karena sudah memiliki pembayaran'
            ], 409);
        }

        $dataService->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data service berhasil dihapus'
        ], 200);
    }
}
