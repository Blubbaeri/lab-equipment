<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EquipmentCategory;

class EquipmentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Twist Drill',
            'Micrometer',
            'Caliper',
            'Gauge',
            'Maintenance Tools',
            'Cutting Tools',
            'Measuring Tools',
            'General Tools',
            'Tool Holder',
            'Tool Stock',
            'Administrative',
            'Protective Equipment',
            'Others',
        ];

        foreach ($categories as $category) {
            EquipmentCategory::create(['name' => $category]);
        }
    }
}
