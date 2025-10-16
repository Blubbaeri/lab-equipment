<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EquipmentLocation;

class EquipmentLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EquipmentLocation::insert([
            [
                'name' => 'Lokasi A',
                'description' => 'Ruangan penyimpanan utama',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lokasi B',
                'description' => 'Gudang cadangan peralatan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lokasi C',
                'description' => 'Ruangan laboratorium praktikum',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}