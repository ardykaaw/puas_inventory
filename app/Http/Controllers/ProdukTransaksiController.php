<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdukMasuk;
use App\Models\ProdukKeluar;
use App\Models\Produk;
use App\Models\Gudang;
use Illuminate\Support\Facades\Auth;

class ProdukTransaksiController extends Controller
{
    public function index()
    {
        $produkMasuks = ProdukMasuk::with(['produk', 'gudang'])->orderByDesc('tanggal_masuk')->limit(20)->get();
        $produkKeluars = ProdukKeluar::with(['produk', 'gudang'])->orderByDesc('tanggal_keluar')->limit(20)->get();
        $produks = Produk::all();
        $gudangs = Gudang::all();
        $kategoris = \App\Models\Kategori::all();
        return view('dashboard.produk', compact('produkMasuks', 'produkKeluars', 'produks', 'gudangs', 'kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'kategori_id' => 'required|exists:kategoris,id',
            'isi_per_kemasan' => 'required|string|max:20',
            'satuan' => 'required|integer|min:1',
            'stok_awal' => 'required|integer|min:0',
        ]);
        // Simpan produk
        $produk = \App\Models\Produk::create([
            'nama' => $validated['nama'],
            'kategori_id' => $validated['kategori_id'],
            'isi_per_kemasan' => $validated['isi_per_kemasan'],
            'satuan' => $validated['satuan'],
        ]);
        // Simpan stok awal ke stok_gudangs
        \App\Models\StokGudang::create([
            'produk_id' => $produk->id,
            'gudang_id' => Auth::user()->gudang_id,
            'jumlah' => $validated['stok_awal'],
        ]);
        // Simpan transaksi produk masuk (agar muncul di tab Produk Masuk)
        \App\Models\ProdukMasuk::create([
            'produk_id' => $produk->id,
            'gudang_id' => Auth::user()->gudang_id,
            'jumlah' => $validated['stok_awal'],
            'tanggal_masuk' => now(),
        ]);
        return redirect()->route('dashboard.produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function storeKategori(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|unique:kategoris,nama',
        ]);
        \App\Models\Kategori::create($validated);
        return redirect()->route('dashboard.produk')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function storeProdukKeluar(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
        ]);
        \App\Models\ProdukKeluar::create([
            'produk_id' => $validated['produk_id'],
            'gudang_id' => Auth::user()->gudang_id,
            'jumlah' => $validated['jumlah'],
            'tanggal_keluar' => $validated['tanggal_keluar'],
        ]);
        return redirect()->route('dashboard.produk')->with('success', 'Produk keluar berhasil ditambahkan!');
    }

    // Master Produk
    public function produkIndex() {
        $produks = \App\Models\Produk::with('kategori')->get();
        $kategoris = \App\Models\Kategori::all();
        return view('dashboard.produk', compact('produks', 'kategoris'));
    }
    public function produkStore(Request $request) {
        $validated = $request->validate([
            'nama' => 'required|string',
            'kategori_id' => 'required|exists:kategoris,id',
            'isi_per_kemasan' => 'required|string|max:20',
            'satuan' => 'required|integer|min:1',
        ]);
        \App\Models\Produk::create($validated);
        return redirect()->route('dashboard.produk')->with('success', 'Produk berhasil ditambahkan!');
    }
    // Produk Masuk
    public function produkMasukIndex(Request $request) {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        $produkMasuks = \App\Models\ProdukMasuk::with(['produk', 'gudang'])
            ->whereMonth('tanggal_masuk', $bulan)
            ->whereYear('tanggal_masuk', $tahun)
            ->orderByDesc('tanggal_masuk')->get();
        $produks = \App\Models\Produk::all();
        return view('dashboard.produk_masuk', compact('produkMasuks', 'produks', 'bulan', 'tahun'));
    }
    public function produkMasukStore(Request $request) {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
        ]);
        \App\Models\ProdukMasuk::create([
            'produk_id' => $validated['produk_id'],
            'gudang_id' => Auth::user()->gudang_id,
            'jumlah' => $validated['jumlah'],
            'tanggal_masuk' => $validated['tanggal_masuk'],
        ]);
        // Update stok
        $stok = \App\Models\StokGudang::firstOrCreate([
            'produk_id' => $validated['produk_id'],
            'gudang_id' => Auth::user()->gudang_id,
        ]);
        $stok->jumlah += $validated['jumlah'];
        $stok->save();
        return redirect()->route('dashboard.produk', ['tab' => 'produk-masuk'])->with('success', 'Produk masuk berhasil ditambahkan!');
    }
    // Produk Keluar
    public function produkKeluarIndex(Request $request) {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        $produkKeluars = \App\Models\ProdukKeluar::with(['produk', 'gudang'])
            ->whereMonth('tanggal_keluar', $bulan)
            ->whereYear('tanggal_keluar', $tahun)
            ->orderByDesc('tanggal_keluar')->get();
        $produks = \App\Models\Produk::all();
        return view('dashboard.produk_keluar', compact('produkKeluars', 'produks', 'bulan', 'tahun'));
    }
    public function produkKeluarStore(Request $request) {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
        ]);
        
        // Cek apakah produk memiliki harga jual
        $produk = \App\Models\Produk::findOrFail($validated['produk_id']);
        if (!$produk->harga_jual) {
            return redirect()->back()->with('error', 'Produk yang dipilih belum memiliki harga jual! Hubungi admin untuk menetapkan harga.');
        }
        
        // Cek stok cukup
        $stok = \App\Models\StokGudang::where('produk_id', $validated['produk_id'])
            ->where('gudang_id', Auth::user()->gudang_id)->first();
        if (!$stok || $stok->jumlah < $validated['jumlah']) {
            return redirect()->back()->with('error', 'Stok tidak cukup!');
        }
        
        \App\Models\ProdukKeluar::create([
            'produk_id' => $validated['produk_id'],
            'gudang_id' => Auth::user()->gudang_id,
            'jumlah' => $validated['jumlah'],
            'tanggal_keluar' => $validated['tanggal_keluar'],
        ]);
        
        // Update stok
        $stok->jumlah -= $validated['jumlah'];
        $stok->save();
        
        return redirect()->route('dashboard.produk', ['tab' => 'produk-keluar'])->with('success', 'Produk keluar berhasil ditambahkan!');
    }

    public function produkTab(Request $request) {
        $user = Auth::user();
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        $filterKategori = $request->get('kategori');
        $tab = $request->get('tab', 'produk-master');
        
        // Filter data berdasarkan gudang user
        $gudangId = $user->gudang_id;
        
        if ($gudangId) {
            // Filter produk berdasarkan stok di gudang user
            $produks = \App\Models\Produk::with(['kategori', 'stokGudangs' => function($query) use ($gudangId) {
                $query->where('gudang_id', $gudangId);
            }])
            ->whereHas('stokGudangs', function($query) use ($gudangId) {
                $query->where('gudang_id', $gudangId);
            })
            ->when($filterKategori, function($q) use ($filterKategori) {
                $q->where('kategori_id', $filterKategori);
            })->get();
            
            // Filter produk masuk berdasarkan gudang user
            $produkMasuks = \App\Models\ProdukMasuk::with(['produk', 'gudang'])
                ->where('gudang_id', $gudangId)
                ->whereMonth('tanggal_masuk', $bulan)
                ->whereYear('tanggal_masuk', $tahun)
                ->orderByDesc('tanggal_masuk')->get();
                
            // Filter produk keluar berdasarkan gudang user
            $produkKeluars = \App\Models\ProdukKeluar::with(['produk', 'gudang'])
                ->where('gudang_id', $gudangId)
                ->whereMonth('tanggal_keluar', $bulan)
                ->whereYear('tanggal_keluar', $tahun)
                ->orderByDesc('tanggal_keluar')->get();
        } else {
            // Jika user tidak memiliki gudang, tampilkan data kosong
            $produks = collect();
            $produkMasuks = collect();
            $produkKeluars = collect();
        }
        
        $kategoris = \App\Models\Kategori::all();
        $nama_gudang = $user->gudang->nama ?? 'Gudang';
        
        return view('dashboard.produk', compact(
            'produks', 'produkMasuks', 'produkKeluars', 'kategoris', 
            'bulan', 'tahun', 'filterKategori', 'tab', 'nama_gudang'
        ));
    }
}
