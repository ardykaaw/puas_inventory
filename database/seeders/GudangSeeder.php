<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gudang;

class GudangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gudangs = [
            [
                'nama' => 'Gudang Jakarta Pusat',
                'lokasi' => 'Jakarta Pusat, DKI Jakarta',
                'kapasitas' => 1000,
                'deskripsi' => 'Gudang utama untuk distribusi ke seluruh Jakarta dan sekitarnya',
            ],
            [
                'nama' => 'Gudang Surabaya',
                'lokasi' => 'Surabaya, Jawa Timur',
                'kapasitas' => 800,
                'deskripsi' => 'Gudang untuk distribusi ke wilayah Jawa Timur dan Bali',
            ],
            [
                'nama' => 'Gudang Bandung',
                'lokasi' => 'Bandung, Jawa Barat',
                'kapasitas' => 600,
                'deskripsi' => 'Gudang untuk distribusi ke wilayah Jawa Barat',
            ],
            [
                'nama' => 'Gudang Medan',
                'lokasi' => 'Medan, Sumatera Utara',
                'kapasitas' => 500,
                'deskripsi' => 'Gudang untuk distribusi ke wilayah Sumatera',
            ],
            [
                'nama' => 'Gudang Semarang',
                'lokasi' => 'Semarang, Jawa Tengah',
                'kapasitas' => 400,
                'deskripsi' => 'Gudang untuk distribusi ke wilayah Jawa Tengah',
            ],
        ];

        foreach ($gudangs as $gudang) {
            Gudang::create($gudang);
        }
    }
}
