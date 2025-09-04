<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User bos (admin)
        User::updateOrCreate([
            'email' => 'admin@admin.com',
        ], [
            'name' => 'Admin Bos',
            'password' => Hash::make('password'),
            'role' => 'bos',
            'gudang_id' => null,
        ]);

        // User karyawan untuk setiap gudang
        $gudangIds = [1, 2, 3, 4, 5];
        $names = ['John Doe', 'Jane Smith', 'Bob Johnson', 'Alice Brown', 'Charlie Wilson'];
        
        for ($i = 0; $i < 5; $i++) {
            User::updateOrCreate([
                'email' => 'user' . ($i + 1) . '@user.com',
            ], [
                'name' => $names[$i],
                'password' => Hash::make('password'),
                'role' => 'karyawan',
                'gudang_id' => $gudangIds[$i],
            ]);
        }
    }
}
