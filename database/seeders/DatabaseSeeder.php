<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan seeder gudang, produk, dan user
        $this->call([
            GudangSeeder::class,
            ProdukSeeder::class,
            UserSeeder::class,
        ]);

        // User bos (admin)
        User::updateOrCreate([
            'email' => 'admin@admin.com',
        ], [
            'name' => 'Admin Bos',
            'password' => Hash::make('password'),
            'role' => 'bos',
            'gudang_id' => null,
        ]);

        // User karyawan
        \App\Models\User::updateOrCreate([
            'email' => 'user@user.com',
        ], [
            'name' => 'User Karyawan',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'gudang_id' => 1,
        ]);
    }
}
