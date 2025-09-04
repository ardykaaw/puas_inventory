<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Gudang;
use App\Models\StokGudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminProdukController extends Controller
{
    public function index()
    {
        // Get all products with category and stock info
        $produks = Produk::with(['kategori', 'stokGudangs.gudang'])
            ->withCount(['stokGudangs as total_stok' => function($query) {
                $query->select(\DB::raw('SUM(jumlah)'));
            }])
            ->get();

        // Get products without pricing
        $produksTanpaHarga = $produks->whereNull('harga_modal')->whereNull('harga_jual');
        
        // Get categories and warehouses for forms
        $kategoris = Kategori::all();
        $gudangs = Gudang::all();

        return view('dashboard.admin.produk', compact(
            'produks', 
            'produksTanpaHarga', 
            'kategoris', 
            'gudangs'
        ));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'kemasan' => 'nullable|string|max:255',
            'isi_per_kemasan' => 'nullable|string|max:20',
            'satuan' => 'nullable|string|max:255',
            'harga_modal' => 'nullable|numeric|min:0',
            'harga_jual' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $produk = Produk::create([
                'nama' => $request->nama,
                'kategori_id' => $request->kategori_id,
                'kemasan' => $request->kemasan,
                'isi_per_kemasan' => $request->isi_per_kemasan,
                'satuan' => $request->satuan,
                'harga_modal' => $request->harga_modal,
                'harga_jual' => $request->harga_jual,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan',
                'data' => $produk->load('kategori')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan produk: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'kemasan' => 'nullable|string|max:255',
            'isi_per_kemasan' => 'nullable|string|max:20',
            'satuan' => 'nullable|string|max:255',
            'harga_modal' => 'nullable|numeric|min:0',
            'harga_jual' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $produk = Produk::findOrFail($id);
            $produk->update([
                'nama' => $request->nama,
                'kategori_id' => $request->kategori_id,
                'kemasan' => $request->kemasan,
                'isi_per_kemasan' => $request->isi_per_kemasan,
                'satuan' => $request->satuan,
                'harga_modal' => $request->harga_modal,
                'harga_jual' => $request->harga_jual,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil diupdate',
                'data' => $produk->load('kategori')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate produk: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $produk = Produk::findOrFail($id);
            
            // Check if product has stock or transactions
            if ($produk->stokGudangs()->count() > 0 || 
                $produk->produkMasuks()->count() > 0 || 
                $produk->produkKeluars()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak dapat dihapus karena masih memiliki stok atau transaksi'
                ], 400);
            }

            $produk->delete();

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus produk: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $produk = Produk::with(['kategori', 'stokGudangs.gudang'])->findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $produk
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data produk: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getData(Request $request)
    {
        try {
            $query = Produk::with(['kategori', 'stokGudangs.gudang']);

            // Filter by gudang
            if ($request->filled('gudang')) {
                $query->whereHas('stokGudangs', function($q) use ($request) {
                    $q->where('gudang_id', $request->gudang);
                });
            }

            // Filter by kategori
            if ($request->filled('kategori')) {
                $query->where('kategori_id', $request->kategori);
            }

            // Filter by status harga
            if ($request->filled('status_harga')) {
                if ($request->status_harga === 'lengkap') {
                    $query->whereNotNull('harga_modal')->whereNotNull('harga_jual');
                } elseif ($request->status_harga === 'belum_lengkap') {
                    $query->where(function($q) {
                        $q->whereNull('harga_modal')->orWhereNull('harga_jual');
                    });
                }
            }

            // Search by nama
            if ($request->filled('search')) {
                $query->where('nama', 'like', '%' . $request->search . '%');
            }

            $produks = $query->get();

            return response()->json([
                'success' => true,
                'produks' => $produks
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data produk: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateHarga(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'harga_modal' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Validate that harga_jual > harga_modal
        if ($request->harga_jual <= $request->harga_modal) {
            return response()->json([
                'success' => false,
                'message' => 'Harga jual harus lebih besar dari harga modal'
            ], 422);
        }

        try {
            $produk = Produk::findOrFail($id);
            $produk->update([
                'harga_modal' => $request->harga_modal,
                'harga_jual' => $request->harga_jual,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Harga produk berhasil diupdate',
                'data' => $produk
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate harga produk: ' . $e->getMessage()
            ], 500);
        }
    }
}
