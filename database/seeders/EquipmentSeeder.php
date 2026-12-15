<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $komputer = Category::firstOrCreate(
            ['name' => 'Komputer'],
            ['description' => 'Perangkat komputasi laboratorium']
        );

        $jaringan = Category::firstOrCreate(
            ['name' => 'Jaringan'],
            ['description' => 'Perangkat komunikasi dan jaringan']
        );

        $elektronik = Category::firstOrCreate(
            ['name' => 'Elektronik'],
            ['description' => 'Perangkat pendukung dan alat ukur']
        );

        $items = [
            [$komputer->id, 'LAB-001', 'Laptop Praktikum 01', 'Lenovo', 'baik'],
            [$komputer->id, 'LAB-002', 'Laptop Praktikum 02', 'Lenovo', 'baik'],
            [$komputer->id, 'LAB-003', 'PC Workstation 01', 'Dell', 'baik'],
            [$komputer->id, 'LAB-004', 'PC Workstation 02', 'Dell', 'perlu servis'],
            [$komputer->id, 'LAB-005', 'Monitor IPS 24 Inch', 'LG', 'baik'],
            [$jaringan->id, 'LAB-006', 'Router Mikrotik RB951', 'MikroTik', 'baik'],
            [$jaringan->id, 'LAB-007', 'Router Wireless AC', 'TP-Link', 'baik'],
            [$jaringan->id, 'LAB-008', 'Switch 24 Port Managed', 'Cisco', 'baik'],
            [$jaringan->id, 'LAB-009', 'Access Point Indoor', 'Ubiquiti', 'perlu servis'],
            [$jaringan->id, 'LAB-010', 'LAN Cable Tester', 'Fluke', 'baik'],
            [$elektronik->id, 'LAB-011', 'Proyektor Ruang Lab A', 'Epson', 'baik'],
            [$elektronik->id, 'LAB-012', 'UPS 1200VA', 'APC', 'perlu servis'],
            [$elektronik->id, 'LAB-013', 'Multimeter Digital', 'Sanwa', 'baik'],
            [$elektronik->id, 'LAB-014', 'Oscilloscope 100MHz', 'Rigol', 'rusak'],
            [$elektronik->id, 'LAB-015', 'Power Supply DC Lab', 'GW Instek', 'baik'],
        ];

        foreach ($items as [$categoryId, $code, $name, $brand, $condition]) {
            Equipment::updateOrCreate(
                ['code' => $code],
                [
                    'category_id' => $categoryId,
                    'name' => $name,
                    'brand' => $brand,
                    'condition' => $condition,
                ]
            );
        }
    }
}
