<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PembayaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PembayaranServiceController extends Controller
{
    // Menampilkan semua pembayaran
    public function index()
    {
        $pembayaran = PembayaranService::with(
            'dataService.daftarService.pelanggan',
            'dataService.daftarService.kendaraan'
        )->get();

        return response()->json([
            'success' => true,
            'message' => 'Data pembayaran berhasil ditampilkan',
            'data' => $pembayaran
        ], 200);
    }

    // Menambahkan pembayaran
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'data_service_id' => 'required|exists:data_services,id|unique:pembayaran_services,data_service_id',
            'jumlah_biaya' => 'required|numeric|min:0',
            'jenis_pembayaran' => 'nullable|in:Cash/Tunai,Non Tunai',
            'keterangan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $pembayaran = PembayaranService::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil ditambahkan',
            'data' => $pembayaran->load(
                'dataService.daftarService.pelanggan',
                'dataService.daftarService.kendaraan'
            )
        ], 201);
    }

    // Menampilkan detail pembayaran
    public function show(string $id)
    {
        $pembayaran = PembayaranService::with(
            'dataService.daftarService.pelanggan',
            'dataService.daftarService.kendaraan'
        )->find($id);

        if (!$pembayaran) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pembayaran berhasil ditampilkan',
            'data' => $pembayaran
        ], 200);
    }

    // Mengubah pembayaran
    public function update(Request $request, string $id)
    {
        $pembayaran = PembayaranService::find($id);

        if (!$pembayaran) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'data_service_id' => [
                'sometimes',
                'required',
                'exists:data_services,id',
                'unique:pembayaran_services,data_service_id,' . $pembayaran->id
            ],
            'jumlah_biaya' => 'sometimes|required|numeric|min:0',
            'jenis_pembayaran' => 'nullable|in:Cash/Tunai,Non Tunai',
            'keterangan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $pembayaran->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil diperbarui',
            'data' => $pembayaran->load(
                'dataService.daftarService.pelanggan',
                'dataService.daftarService.kendaraan'
            )
        ], 200);
    }

    // Menghapus pembayaran
    public function destroy(string $id)
    {
        $pembayaran = PembayaranService::find($id);

        if (!$pembayaran) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran tidak ditemukan'
            ], 404);
        }

        $pembayaran->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dihapus'
        ], 200);
    }
}
