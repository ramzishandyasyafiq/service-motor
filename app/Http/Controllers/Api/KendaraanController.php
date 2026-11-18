<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    // Menampilkan semua kendaraan
    public function index()
    {
        $kendaraan = Kendaraan::all();

        return response()->json([
            'success' => true,
            'message' => 'Data kendaraan berhasil ditampilkan',
            'data' => $kendaraan
        ], 200);
    }

    // Menambahkan kendaraan
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_plat' => 'required|string|max:255|unique:kendaraans,no_plat',
            'jenis_kendaraan' => 'required|in:Matic,Manual Transmisi',
            'no_stnk' => 'required|string|max:255|unique:kendaraans,no_stnk',
            'tahun_pembuatan' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'nama_pemilik' => 'required|string|max:255',
            'warna' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $kendaraan = Kendaraan::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil ditambahkan',
            'data' => $kendaraan
        ], 201);
    }

    // Menampilkan detail kendaraan
    public function show(string $id)
    {
        $kendaraan = Kendaraan::find($id);

        if (!$kendaraan) {
            return response()->json([
                'success' => false,
                'message' => 'Kendaraan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kendaraan berhasil ditampilkan',
            'data' => $kendaraan
        ], 200);
    }

    // Mengubah data kendaraan
    public function update(Request $request, string $id)
    {
        $kendaraan = Kendaraan::find($id);

        if (!$kendaraan) {
            return response()->json([
                'success' => false,
                'message' => 'Kendaraan tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'no_plat' => [
                'sometimes', 'required', 'string', 'max:255',
                Rule::unique('kendaraans', 'no_plat')->ignore($kendaraan->id),
            ],
            'jenis_kendaraan' => 'sometimes|required|in:Matic,Manual Transmisi',
            'no_stnk' => [
                'sometimes', 'required', 'string', 'max:255',
                Rule::unique('kendaraans', 'no_stnk')->ignore($kendaraan->id),
            ],
            'tahun_pembuatan' => 'sometimes|required|integer|min:1900|max:' . (date('Y') + 1),
            'nama_pemilik' => 'sometimes|required|string|max:255',
            'warna' => 'sometimes|required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $kendaraan->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil diperbarui',
            'data' => $kendaraan
        ], 200);
    }

    // Menghapus kendaraan
    public function destroy(string $id)
    {
        $kendaraan = Kendaraan::find($id);

        if (!$kendaraan) {
            return response()->json([
                'success' => false,
                'message' => 'Kendaraan tidak ditemukan'
            ], 404);
        }

        $kendaraan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil dihapus'
        ], 200);
    }
}
