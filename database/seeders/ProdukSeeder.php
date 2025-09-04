<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\StokGudang;
use App\Models\ProdukMasuk;
use App\Models\ProdukKeluar;
use Carbon\Carbon;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat kategori
        $kategoris = [
            'Makanan',
            'Minuman',
            'Elektronik',
            'Pakaian',
            'Kesehatan',
        ];

        foreach ($kategoris as $nama) {
            Kategori::firstOrCreate(['nama' => $nama]);
        }

        // Buat produk
        $produks = [
            [
                'nama' => 'Nasi Goreng Instan',
                'kategori_id' => 1,
                'kemasan' => 'Pouch',
                'isi_per_kemasan' => '1 bungkus',
                'satuan' => 100,
            ],
            [
                'nama' => 'Air Mineral',
                'kategori_id' => 2,
                'kemasan' => 'Botol',
                'isi_per_kemasan' => '600ml',
                'satuan' => 200,
            ],
            [
                'nama' => 'Laptop Asus',
                'kategori_id' => 3,
                'kemasan' => 'Box',
                'isi_per_kemasan' => '1 unit',
                'satuan' => 50,
            ],
            [
                'nama' => 'Kaos Polos',
                'kategori_id' => 4,
                'kemasan' => 'Plastik',
                'isi_per_kemasan' => '1 pcs',
                'satuan' => 150,
            ],
            [
                'nama' => 'Vitamin C',
                'kategori_id' => 5,
                'kemasan' => 'Botol',
                'isi_per_kemasan' => '30 tablet',
                'satuan' => 80,
            ],
        ];

        foreach ($produks as $produk) {
            $newProduk = Produk::create($produk);
            
            // Buat stok di setiap gudang
            for ($gudangId = 1; $gudangId <= 5; $gudangId++) {
                $jumlah = rand(10, 100);
                
                StokGudang::create([
                    'gudang_id' => $gudangId,
                    'produk_id' => $newProduk->id,
                    'jumlah' => $jumlah,
                ]);

                // Buat beberapa produk masuk
                for ($i = 0; $i < rand(2, 5); $i++) {
                    ProdukMasuk::create([
                        'produk_id' => $newProduk->id,
                        'gudang_id' => $gudangId,
                        'jumlah' => rand(20, 50),
                        'tanggal_masuk' => Carbon::now()->subDays(rand(1, 30)),
                    ]);
                }

                // Buat beberapa produk keluar
                for ($i = 0; $i < rand(1, 3); $i++) {
                    ProdukKeluar::create([
                        'produk_id' => $newProduk->id,
                        'gudang_id' => $gudangId,
                        'jumlah' => rand(5, 20),
                        'tanggal_keluar' => Carbon::now()->subDays(rand(1, 30)),
                    ]);
                }
            }
        }
    }
}
