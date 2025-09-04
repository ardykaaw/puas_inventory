<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use App\Models\ProdukMasuk;
use App\Models\ProdukKeluar;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTransaksiController extends Controller
{
    public function index(Request $request)
    {
        $gudangId = $request->get('gudang_id');
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        $jenis = $request->get('jenis', 'semua'); // semua, masuk, keluar

        // Query untuk produk masuk
        $queryMasuk = ProdukMasuk::with(['produk', 'gudang'])
            ->when($gudangId, function($query) use ($gudangId) {
                return $query->where('gudang_id', $gudangId);
            })
            ->when($bulan, function($query) use ($bulan) {
                return $query->whereMonth('tanggal_masuk', $bulan);
            })
            ->when($tahun, function($query) use ($tahun) {
                return $query->whereYear('tanggal_masuk', $tahun);
            });

        // Query untuk produk keluar
        $queryKeluar = ProdukKeluar::with(['produk', 'gudang'])
            ->when($gudangId, function($query) use ($gudangId) {
                return $query->where('gudang_id', $gudangId);
            })
            ->when($bulan, function($query) use ($bulan) {
                return $query->whereMonth('tanggal_keluar', $bulan);
            })
            ->when($tahun, function($query) use ($tahun) {
                return $query->whereYear('tanggal_keluar', $tahun);
            });

        // Ambil data berdasarkan jenis yang dipilih
        if ($jenis === 'masuk') {
            $produkMasuks = $queryMasuk->orderBy('tanggal_masuk', 'desc')->get();
            $produkKeluars = collect();
        } elseif ($jenis === 'keluar') {
            $produkMasuks = collect();
            $produkKeluars = $queryKeluar->orderBy('tanggal_keluar', 'desc')->get();
        } else {
            $produkMasuks = $queryMasuk->orderBy('tanggal_masuk', 'desc')->get();
            $produkKeluars = $queryKeluar->orderBy('tanggal_keluar', 'desc')->get();
        }

        // Statistik
        $totalMasuk = $produkMasuks->sum('jumlah');
        $totalKeluar = $produkKeluars->sum('jumlah');
        $selisih = $totalMasuk - $totalKeluar;

        // Data untuk chart
        $chartData = $this->getChartData($gudangId, $tahun);

        $gudangs = Gudang::all();

        return view('dashboard.admin.transaksi', compact(
            'produkMasuks',
            'produkKeluars',
            'gudangs',
            'gudangId',
            'bulan',
            'tahun',
            'jenis',
            'totalMasuk',
            'totalKeluar',
            'selisih',
            'chartData'
        ));
    }

    private function getChartData($gudangId, $tahun)
    {
        $query = DB::table('produk_masuks')
            ->selectRaw('MONTH(tanggal_masuk) as bulan, SUM(jumlah) as total_masuk')
            ->whereYear('tanggal_masuk', $tahun)
            ->when($gudangId, function($query) use ($gudangId) {
                return $query->where('gudang_id', $gudangId);
            })
            ->groupBy('bulan')
            ->orderBy('bulan');

        $masukData = $query->get();

        $queryKeluar = DB::table('produk_keluars')
            ->selectRaw('MONTH(tanggal_keluar) as bulan, SUM(jumlah) as total_keluar')
            ->whereYear('tanggal_keluar', $tahun)
            ->when($gudangId, function($query) use ($gudangId) {
                return $query->where('gudang_id', $gudangId);
            })
            ->groupBy('bulan')
            ->orderBy('bulan');

        $keluarData = $queryKeluar->get();

        $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $masuk = $masukData->where('bulan', $i)->first();
            $keluar = $keluarData->where('bulan', $i)->first();
            
            $chartData[] = [
                'bulan' => $bulanLabels[$i - 1],
                'masuk' => $masuk ? $masuk->total_masuk : 0,
                'keluar' => $keluar ? $keluar->total_keluar : 0
            ];
        }

        return $chartData;
    }
}
