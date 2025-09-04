<?php

namespace App\Http\Controllers;

use App\Models\ProdukKeluar;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Gudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', 'semua');
        $tahun = $request->get('tahun', 'semua');
        $kategori = $request->get('kategori', 'semua');
        
        // Get available months and years for filters
        $availableMonths = ProdukKeluar::selectRaw('MONTH(tanggal_keluar) as bulan')
            ->distinct()
            ->pluck('bulan')
            ->map(function($bulan) {
                return [
                    'value' => $bulan,
                    'label' => Carbon::create()->month($bulan)->format('F')
                ];
            });
            
        $availableYears = ProdukKeluar::selectRaw('YEAR(tanggal_keluar) as tahun')
            ->distinct()
            ->pluck('tahun');
            
        $availableCategories = Kategori::pluck('nama', 'id');
        
        // Build query for sales data (tanpa harga karena tidak ada)
        $query = ProdukKeluar::with(['produk.kategori', 'gudang'])
            ->select(
                'produk_keluars.*',
                'produks.nama as nama_produk',
                'kategoris.nama as nama_kategori'
            )
            ->join('produks', 'produk_keluars.produk_id', '=', 'produks.id')
            ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id');
            
        if ($bulan !== 'semua') {
            $query->whereMonth('tanggal_keluar', $bulan);
        }
        
        if ($tahun !== 'semua') {
            $query->whereYear('tanggal_keluar', $tahun);
        }
        
        if ($kategori !== 'semua') {
            $query->where('produks.kategori_id', $kategori);
        }
        
        $salesData = $query->get();
        
        // Calculate summary statistics (tanpa harga, hanya jumlah unit)
        $totalUnit = $salesData->sum('jumlah');
        
        // Karena tidak ada harga, kita buat dummy data untuk demo
        // Dalam implementasi nyata, harga bisa disimpan di tabel terpisah
        $totalPenjualan = $totalUnit * 50000; // Dummy: Rp 50.000 per unit
        $totalModal = $totalUnit * 40000;      // Dummy: Rp 40.000 per unit
        $totalProfit = $totalPenjualan - $totalModal;
        $profitMargin = $totalPenjualan > 0 ? ($totalProfit / $totalPenjualan) * 100 : 0;
        
        // Get monthly data for chart
        $monthlyData = $this->getMonthlyData($bulan, $tahun, $kategori);
        
        // Get category data
        $categoryData = $this->getCategoryData($bulan, $tahun);
        
        return view('dashboard.laporan', compact(
            'bulan', 'tahun', 'kategori',
            'availableMonths', 'availableYears', 'availableCategories',
            'totalPenjualan', 'totalProfit', 'totalUnit', 'profitMargin',
            'monthlyData', 'categoryData'
        ));
    }
    
    private function getMonthlyData($bulan, $tahun, $kategori)
    {
        $query = ProdukKeluar::with(['produk.kategori'])
            ->select(
                DB::raw('MONTH(tanggal_keluar) as bulan'),
                DB::raw('YEAR(tanggal_keluar) as tahun'),
                DB::raw('SUM(jumlah) as total_unit'),
                DB::raw('SUM(jumlah * 50000) as total_penjualan'), // Dummy harga
                DB::raw('SUM(jumlah * 10000) as total_profit')     // Dummy profit
            )
            ->join('produks', 'produk_keluars.produk_id', '=', 'produks.id');
            
        if ($bulan !== 'semua') {
            $query->whereMonth('tanggal_keluar', $bulan);
        }
        
        if ($tahun !== 'semua') {
            $query->whereYear('tanggal_keluar', $tahun);
        }
        
        if ($kategori !== 'semua') {
            $query->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
                  ->where('kategoris.id', $kategori);
        }
        
        return $query->groupBy('bulan', 'tahun')
                    ->orderBy('tahun')
                    ->orderBy('bulan')
                    ->get()
                    ->map(function($item) {
                        return [
                            'bulan' => Carbon::create()->month($item->bulan)->format('M'),
                            'penjualan' => $item->total_penjualan,
                            'profit' => $item->total_profit
                        ];
                    });
    }
    
    private function getCategoryData($bulan, $tahun)
    {
        $query = ProdukKeluar::with(['produk.kategori'])
            ->select(
                'kategoris.nama as kategori',
                DB::raw('SUM(jumlah * 10000) as total_profit') // Dummy profit
            )
            ->join('produks', 'produk_keluars.produk_id', '=', 'produks.id')
            ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id');
            
        if ($bulan !== 'semua') {
            $query->whereMonth('tanggal_keluar', $bulan);
        }
        
        if ($tahun !== 'semua') {
            $query->whereYear('tanggal_keluar', $tahun);
        }
        
        return $query->groupBy('kategoris.id', 'kategoris.nama')
                    ->orderBy('total_profit', 'desc')
                    ->get()
                    ->map(function($item) {
                        return [
                            'kategori' => $item->kategori,
                            'profit' => $item->total_profit
                        ];
                    });
    }
}
