<?php

namespace App\Http\Controllers;

use App\Models\StokGudang;
use App\Models\Gudang;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StokGudangController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $filterGudang = $request->get('gudang_id');
        $filterKategori = $request->get('kategori_id');
        $search = $request->get('search');
        
        // Query untuk stok gudang
        $query = StokGudang::with(['produk.kategori', 'gudang'])
            ->select('stok_gudangs.*', 'produks.nama as nama_produk', 'kategoris.nama as nama_kategori')
            ->join('produks', 'stok_gudangs.produk_id', '=', 'produks.id')
            ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id');
        
        // Filter berdasarkan role user
        if ($user->role === 'karyawan' && $user->gudang_id) {
            // Karyawan hanya lihat stok di gudangnya
            $query->where('stok_gudangs.gudang_id', $user->gudang_id);
        } elseif ($user->role === 'bos' && $filterGudang) {
            // Admin bisa filter berdasarkan gudang
            $query->where('stok_gudangs.gudang_id', $filterGudang);
        }
        
        // Filter berdasarkan kategori
        if ($filterKategori) {
            $query->where('produks.kategori_id', $filterKategori);
        }
        
        // Search berdasarkan nama produk
        if ($search) {
            $query->where('produks.nama', 'like', '%' . $search . '%');
        }
        
        $stokGudangs = $query->orderBy('stok_gudangs.jumlah', 'desc')->get();
        
        // Data untuk filter
        $gudangs = Gudang::all();
        $kategoris = Kategori::all();
        
        // Statistik
        $totalProduk = $stokGudangs->count();
        $totalStok = $stokGudangs->sum('jumlah');
        $lowStock = $stokGudangs->where('jumlah', '<', 10)->count();
        $outOfStock = $stokGudangs->where('jumlah', 0)->count();
        
        // Data untuk chart (jika admin)
        $chartData = null;
        if ($user->role === 'bos') {
            $chartData = $this->getChartData($filterGudang);
        }
        
        return view('dashboard.stok-gudang', compact(
            'stokGudangs',
            'gudangs',
            'kategoris',
            'filterGudang',
            'filterKategori',
            'search',
            'totalProduk',
            'totalStok',
            'lowStock',
            'outOfStock',
            'chartData'
        ));
    }
    
    private function getChartData($gudangId = null)
    {
        $query = StokGudang::with(['produk.kategori', 'gudang'])
            ->select('gudangs.nama as nama_gudang', DB::raw('SUM(stok_gudangs.jumlah) as total_stok'))
            ->join('gudangs', 'stok_gudangs.gudang_id', '=', 'gudangs.id');
            
        if ($gudangId) {
            $query->where('stok_gudangs.gudang_id', $gudangId);
        }
        
        return $query->groupBy('gudangs.id', 'gudangs.nama')
            ->orderBy('total_stok', 'desc')
            ->get();
    }
}
