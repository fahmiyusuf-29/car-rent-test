<?php

namespace Database\Seeders;

use App\Models\Mobil;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MobilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get admin user (assuming user_id 1 is admin)
        $adminUser = User::where('role', 'admin')->first() ?? User::first();

        if (!$adminUser) {
            $this->command->error('No admin user found! Please create a user first.');
            return;
        }

        // Sample car data with realistic information
        $cars = [
            [
                'nopolisi' => 'B 1234 ABC',
                'merk' => 'Toyota',
                'year' => '2024',
                'model' => 'Camry',
                'trim' => 'XLE',
                'jenis' => 'sedan',
                'body_type' => 'Sedan',
                'engine' => '2.5L 4-Cylinder',
                'transmission' => '8-Speed Automatic',
                'fuel_type' => 'Gasoline',
                'kapasitas' => '5',
                'harga' => '500000',
                'foto' => 'default-camry.jpg',
            ],
            [
                'nopolisi' => 'B 5678 DEF',
                'merk' => 'Honda',
                'year' => '2024',
                'model' => 'CR-V',
                'trim' => 'EX-L',
                'jenis' => 'SUV',
                'body_type' => 'SUV',
                'engine' => '1.5L Turbocharged 4-Cylinder',
                'transmission' => 'CVT Automatic',
                'fuel_type' => 'Gasoline',
                'kapasitas' => '5',
                'harga' => '600000',
                'foto' => 'default-crv.jpg',
            ],
            [
                'nopolisi' => 'B 9012 GHI',
                'merk' => 'Toyota',
                'year' => '2024',
                'model' => 'Avanza',
                'trim' => 'G',
                'jenis' => 'MPV',
                'body_type' => 'MPV',
                'engine' => '1.5L 4-Cylinder',
                'transmission' => '5-Speed Manual',
                'fuel_type' => 'Gasoline',
                'kapasitas' => '7',
                'harga' => '400000',
                'foto' => 'default-avanza.jpg',
            ],
            [
                'nopolisi' => 'B 3456 JKL',
                'merk' => 'Mitsubishi',
                'year' => '2023',
                'model' => 'Pajero Sport',
                'trim' => 'Dakar',
                'jenis' => 'SUV',
                'body_type' => 'SUV',
                'engine' => '2.4L Turbodiesel 4-Cylinder',
                'transmission' => '8-Speed Automatic',
                'fuel_type' => 'Diesel',
                'kapasitas' => '7',
                'harga' => '750000',
                'foto' => 'default-pajero.jpg',
            ],
            [
                'nopolisi' => 'B 7890 MNO',
                'merk' => 'Honda',
                'year' => '2024',
                'model' => 'Civic',
                'trim' => 'Sport',
                'jenis' => 'sedan',
                'body_type' => 'Sedan',
                'engine' => '2.0L 4-Cylinder',
                'transmission' => 'CVT Automatic',
                'fuel_type' => 'Gasoline',
                'kapasitas' => '5',
                'harga' => '450000',
                'foto' => 'default-civic.jpg',
            ],
            [
                'nopolisi' => 'B 2468 PQR',
                'merk' => 'Toyota',
                'year' => '2023',
                'model' => 'Fortuner',
                'trim' => 'VRZ',
                'jenis' => 'SUV',
                'body_type' => 'SUV',
                'engine' => '2.7L 4-Cylinder',
                'transmission' => '6-Speed Automatic',
                'fuel_type' => 'Gasoline',
                'kapasitas' => '7',
                'harga' => '700000',
                'foto' => 'default-fortuner.jpg',
            ],
            [
                'nopolisi' => 'B 1357 STU',
                'merk' => 'Suzuki',
                'year' => '2024',
                'model' => 'Ertiga',
                'trim' => 'GL',
                'jenis' => 'MPV',
                'body_type' => 'MPV',
                'engine' => '1.5L 4-Cylinder',
                'transmission' => '5-Speed Manual',
                'fuel_type' => 'Gasoline',
                'kapasitas' => '7',
                'harga' => '350000',
                'foto' => 'default-ertiga.jpg',
            ],
            [
                'nopolisi' => 'B 9753 VWX',
                'merk' => 'Mazda',
                'year' => '2024',
                'model' => 'CX-5',
                'trim' => 'Touring',
                'jenis' => 'SUV',
                'body_type' => 'SUV',
                'engine' => '2.5L 4-Cylinder',
                'transmission' => '6-Speed Automatic',
                'fuel_type' => 'Gasoline',
                'kapasitas' => '5',
                'harga' => '650000',
                'foto' => 'default-cx5.jpg',
            ],
        ];

        foreach ($cars as $carData) {
            Mobil::create([
                'user_id' => $adminUser->id,
                'nopolisi' => $carData['nopolisi'],
                'merk' => $carData['merk'],
                'year' => $carData['year'],
                'model' => $carData['model'],
                'trim' => $carData['trim'],
                'jenis' => $carData['jenis'],
                'body_type' => $carData['body_type'],
                'engine' => $carData['engine'],
                'transmission' => $carData['transmission'],
                'fuel_type' => $carData['fuel_type'],
                'kapasitas' => $carData['kapasitas'],
                'harga' => $carData['harga'],
                'foto' => $carData['foto'],
            ]);
        }

        $this->command->info('✅ Successfully seeded ' . count($cars) . ' cars!');
    }
}
