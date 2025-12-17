<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin Account
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'alamat' => 'Admin Office',
            'ponsel' => '08123456789',
            'avatar' => 'mukaganteng.jpg'
        ]);

        // Create Test Pelanggan Account
        User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.com',
            'password' => Hash::make('customer123'),
            'role' => 'pelanggan',
            'alamat' => 'Test Address',
            'ponsel' => '08987654321',
            'avatar' => 'mukaganteng.jpg'
        ]);

        echo "✅ Admin created: admin@admin.com / admin123\n";
        echo "✅ Customer created: customer@test.com / customer123\n";
    }
}
