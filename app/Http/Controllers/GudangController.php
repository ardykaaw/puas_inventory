<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GudangController extends Controller
{
    public function index()
    {
        $gudangs = Gudang::withCount([
            'stokGudangs as produks_count',
            'produkMasuks as transaksi_masuk_count',
            'produkKeluars as transaksi_keluar_count',
            'users as karyawan_count'
        ])->get();
        
        // Hitung statistik tambahan
        foreach ($gudangs as $gudang) {
            // Hitung total stok di gudang ini
            $totalStok = \App\Models\StokGudang::where('gudang_id', $gudang->id)->sum('jumlah');
            $gudang->total_stok = $totalStok;
            
            // Hitung persentase kapasitas
            if ($gudang->kapasitas) {
                $gudang->persentase_kapasitas = min(($gudang->produks_count / $gudang->kapasitas) * 100, 100);
            } else {
                $gudang->persentase_kapasitas = 0;
            }
        }
        
        return view('dashboard.gudang', compact('gudangs'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kapasitas' => 'nullable|integer|min:1',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $gudang = Gudang::create([
                'nama' => $request->nama,
                'lokasi' => $request->lokasi,
                'kapasitas' => $request->kapasitas,
                'deskripsi' => $request->deskripsi,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Gudang berhasil ditambahkan',
                'data' => $gudang
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan gudang: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kapasitas' => 'nullable|integer|min:1',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $gudang = Gudang::findOrFail($id);
            $gudang->update([
                'nama' => $request->nama,
                'lokasi' => $request->lokasi,
                'kapasitas' => $request->kapasitas,
                'deskripsi' => $request->deskripsi,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Gudang berhasil diupdate',
                'data' => $gudang
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate gudang: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $gudang = Gudang::findOrFail($id);
            
            // Cek apakah gudang masih memiliki produk atau user
            if ($gudang->stokGudangs()->count() > 0 || $gudang->users()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gudang tidak dapat dihapus karena masih memiliki produk atau user'
                ], 400);
            }

            $gudang->delete();

            return response()->json([
                'success' => true,
                'message' => 'Gudang berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus gudang: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $gudang = Gudang::with(['stokGudangs.produk', 'users'])->findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $gudang
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data gudang: ' . $e->getMessage()
            ], 500);
        }
    }
}
