<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Gudang;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\StokGudang;
use App\Models\ProdukKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function bos()
    {
        // Get real statistics
        $totalProduk = StokGudang::sum('jumlah');
        $totalKategori = Kategori::count();
        $totalGudang = Gudang::count();
        $totalKaryawan = User::where('role', 'karyawan')->count();
        
        // Get low stock products (less than 10 units)
        $lowStockProducts = StokGudang::with(['produk.kategori', 'gudang'])
            ->where('jumlah', '<', 10)
            ->orderBy('jumlah', 'asc')
            ->take(5)
            ->get();
        
        // Get monthly sales data for chart
        $monthlySales = ProdukKeluar::select(
            DB::raw('MONTH(tanggal_keluar) as bulan'),
            DB::raw('SUM(jumlah) as total_unit')
        )
        ->whereYear('tanggal_keluar', date('Y'))
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get()
        ->map(function($item) {
            return [
                'bulan' => date('F', mktime(0, 0, 0, $item->bulan, 1)),
                'unit' => $item->total_unit
            ];
        });
        
        // Get top selling products
        $topProducts = StokGudang::with(['produk.kategori'])
            ->select('produk_id', DB::raw('SUM(jumlah) as total_stok'))
            ->groupBy('produk_id')
            ->orderBy('total_stok', 'desc')
            ->take(5)
            ->get();
        
        return view('dashboard.bos', compact(
            'totalProduk',
            'totalKategori', 
            'totalGudang',
            'totalKaryawan',
            'lowStockProducts',
            'monthlySales',
            'topProducts'
        ));
    }
    
    public function karyawan(Request $request)
    {
        $user = auth()->user();
        $gudang = $user->gudang;
        $gudangId = $user->gudang_id;
        
        // Ambil parameter filter
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        
        // Hitung statistik berdasarkan gudang user
        $totalStok = 0;
        $totalProdukMasuk = 0;
        $totalProdukKeluar = 0;
        
        if ($gudangId) {
            // Statistik berdasarkan gudang user dan periode yang dipilih
            $totalStok = StokGudang::where('gudang_id', $gudangId)->sum('jumlah');
            $totalProdukMasuk = \App\Models\ProdukMasuk::where('gudang_id', $gudangId)
                ->whereMonth('tanggal_masuk', $bulan)
                ->whereYear('tanggal_masuk', $tahun)
                ->sum('jumlah');
            $totalProdukKeluar = ProdukKeluar::where('gudang_id', $gudangId)
                ->whereMonth('tanggal_keluar', $bulan)
                ->whereYear('tanggal_keluar', $tahun)
                ->sum('jumlah');
        }
        
        // Data untuk grafik bulanan (12 bulan terakhir)
        $chartLabels = [];
        $chartDataMasuk = [];
        $chartDataKeluar = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = \Carbon\Carbon::now()->subMonths($i);
            $chartLabels[] = $date->format('M');
            
            if ($gudangId) {
                $masuk = \App\Models\ProdukMasuk::where('gudang_id', $gudangId)
                    ->whereMonth('tanggal_masuk', $date->month)
                    ->whereYear('tanggal_masuk', $date->year)
                    ->sum('jumlah');
                $keluar = ProdukKeluar::where('gudang_id', $gudangId)
                    ->whereMonth('tanggal_keluar', $date->month)
                    ->whereYear('tanggal_keluar', $date->year)
                    ->sum('jumlah');
            } else {
                $masuk = 0;
                $keluar = 0;
            }
            
            $chartDataMasuk[] = $masuk;
            $chartDataKeluar[] = $keluar;
        }
        
        // Data untuk grafik kategori
        $kategoriLabels = [];
        $kategoriSeries = [];
        
        if ($gudangId) {
            $kategoriStats = StokGudang::with(['produk.kategori'])
                ->where('gudang_id', $gudangId)
                ->get()
                ->groupBy('produk.kategori.nama')
                ->map(function($items) {
                    return $items->sum('jumlah');
                });
            
            foreach ($kategoriStats as $nama => $jumlah) {
                if ($nama) {
                    $kategoriLabels[] = $nama;
                    $kategoriSeries[] = $jumlah;
                }
            }
        }
        
        // Get products in user's warehouse
        $products = StokGudang::with(['produk.kategori'])
            ->where('gudang_id', $user->gudang_id)
            ->get();
        
        // Get recent transactions
        $recentTransactions = ProdukKeluar::with(['produk.kategori'])
            ->where('gudang_id', $user->gudang_id)
            ->orderBy('tanggal_keluar', 'desc')
            ->take(5)
            ->get();
        
        return view('dashboard.karyawan', compact(
            'user', 'gudang', 'products', 'recentTransactions',
            'totalStok', 'totalProdukMasuk', 'totalProdukKeluar',
            'chartLabels', 'chartDataMasuk', 'chartDataKeluar',
            'kategoriLabels', 'kategoriSeries', 'bulan', 'tahun'
        ));
    }
}
