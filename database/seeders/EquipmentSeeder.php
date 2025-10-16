<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipment;
use App\Models\EquipmentCategory;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tools = [
            ['Twist Drill Ø 2 – Ø 9,6', 'Twist Drill'],
            ['Twist Drill Ø 9,7 – Ø 14', 'Twist Drill'],
            ['Twist Drill Ø 14.5 – Ø 22', 'Twist Drill'],
            ['Twist Drill Ø 23 – Ø 35', 'Twist Drill'],
            ['Twist Drill Ø 35 – Ø 45', 'Twist Drill'],
            ['Pahat Bubut Insert', 'Cutting Tools'],
            ['Obeng - / +', 'General Tools'],
            ['Kunci Inggris', 'General Tools'],
            ['Kunci Pipa', 'General Tools'],
            ['Tang', 'General Tools'],
            ['Vice Grip', 'General Tools'],
            ['Kunci Shock', 'General Tools'],
            ['Colant Tester', 'Maintenance Tools'],
            ['Tools Maintenance', 'Maintenance Tools'],
            ['TIP Insert', 'Cutting Tools'],
            ['Twist Drill Abor', 'Twist Drill'],
            ['Plug Gauge', 'Gauge'],
            ['Ring Thread Gauge', 'Gauge'],
            ['Plug Thread Gauge', 'Gauge'],
            ['Outside Micrometer 50-75', 'Micrometer'],
            ['Outside Micrometer 25-50', 'Micrometer'],
            ['Vernier Caliper 0-150', 'Caliper'],
            ['Vernier Caliper 0-200/0-300', 'Caliper'],
            ['Depth Caliper 0-150', 'Caliper'],
            ['Inside Micrometer', 'Micrometer'],
            ['Wide Micrometer', 'Micrometer'],
            ['Depth Micrometer', 'Micrometer'],
            ['Micrometer Modul', 'Micrometer'],
            ['Outside Micrometer 75-101', 'Micrometer'],
            ['Outside Dial Indicator', 'Measuring Tools'],
            ['Inside Dial Indicator', 'Measuring Tools'],
            ['Bore Gauge', 'Gauge'],
            ['Outside Micrometer 0-150 / 0-300', 'Micrometer'],
            ['Reamer Ø 3 - Ø 42 H7', 'Cutting Tools'],
            ['Hand Tap - Hand Sney', 'Cutting Tools'],
            ['Administrasi', 'Administrative'],
            ['Magnetic Stand', 'Tool Holder'],
            ['V Block', 'Tool Holder'],
            ['Clamping', 'Tool Holder'],
            ['Masker', 'Protective Equipment'],
            ['Kaca mata', 'Protective Equipment'],
            ['Boring Head', 'Cutting Tools'],
            ['Caiser', 'Others'],
            ['Dial Stand', 'Tool Holder'],
            ['Micro Stand', 'Tool Holder'],
            ['Shell Endmill\'R/F Ø 50 - Ø 40', 'Cutting Tools'],
            ['Bevel Proctektor', 'Measuring Tools'],
            ['Modul Cutter', 'Cutting Tools'],
            ['Disk Cutter', 'Cutting Tools'],
            ['Roll Meter', 'Measuring Tools'],
            ['Sentrofik', 'Others'],
            ['Spring Driver', 'General Tools'],
            ['Majun', 'Others'],
            ['Radius Gauge', 'Gauge'],
            ['Pitch Gauge', 'Gauge'],
            ['Squarline', 'Others'],
            ['Hair Line', 'Others'],
            ['Angle Gauge 60° - 35°', 'Gauge'],
            ['Bevel Transfer', 'Others'],
            ['Persediaan Tool Produksi', 'Tool Stock'],
            ['Stock Pahat Carbide Iso 6 25x25', 'Tool Stock'],
            ['Abrasive', 'Others'],
            ['Hand Saw', 'General Tools'],
            ['C Drill', 'Twist Drill'],
            ['CD', 'Others'],
            ['Countersink', 'Cutting Tools'],
            ['Center Tap', 'Cutting Tools'],
            ['Center Punch', 'General Tools'],
            ['Scriber', 'General Tools'],
            ['Holding', 'Tool Holder'],
            ['Knurling', 'Cutting Tools'],
            ['Single lip', 'Cutting Tools'],
            ['Handle Tap', 'Cutting Tools'],
            ['Handle Sney', 'Cutting Tools'],
            ['Hand Grinding', 'Maintenance Tools'],
            ['Kabel Roll', 'Others'],
            ['Stock Pahat Boring', 'Tool Stock'],
            ['Hand Tap Spesial', 'Cutting Tools'],
            ['Reser', 'Others'],
            ['Oil Stone', 'Maintenance Tools'],
            ['Hand Scrtup', 'Others'],
            ['Batu Diamond', 'Others'],
            ['Kunci Pas', 'General Tools'],
            ['Kunci Ring', 'General Tools'],
            ['Half Smooth File', 'General Tools'],
            ['Smooth File', 'General Tools'],
            ['Bastar File', 'General Tools'],
            ['Role File', 'General Tools'],
            ['Barang Afrikan Tools', 'Others'],
        ];

        foreach ($tools as $index => [$name, $categoryName]) {
            $categoryId = EquipmentCategory::where('name', $categoryName)->first()?->id;

            Equipment::create([
                'id' => 'EQ' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'name' => $name,
                'description' => fake()->sentence(),
                'category_id' => $categoryId,
                'location_id' => 1,
                'quantity_total' => 1,
                'quantity_available' => 1,
                'image_url' => '',
                'status' => fake()->randomElement(['active', 'maintenance', 'inactive']),
            ]);
        }
    }
}