<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asset;
use App\Models\User;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Map departments to emails created in AdminUserSeeder
        $departments = [
            'Dinas Kesehatan' => 'opd.kesehatan@pemkot.local',
            'Dinas Pendidikan' => 'opd.pendidikan@pemkot.local',
            'Dinas Sosial' => 'opd.sosial@pemkot.local',
            'Dinas Perhubungan' => 'opd.perhubungan@pemkot.local',
        ];

        // Sample assets data
        $assets = [
            [
                'name' => 'Server Database Utama',
                'description' => 'Server database utama untuk sistem operasional perusahaan',
                'category' => 'IT Infrastructure',
                'value' => 45000000,
                'status' => 'active',
                'location' => 'Data Center - Lantai 2',
                'purchase_date' => '2023-01-15',
                'warranty_expiry' => '2026-01-15',
                'maintenance_schedule' => '2024-12-15',
                'assigned_to' => optional(User::where('email', $departments['Dinas Kesehatan'])->first())->id,
                'department' => 'Dinas Kesehatan',
                'serial_number' => 'SRV-DB-001',
                'model' => 'Dell PowerEdge R750',
                'manufacturer' => 'Dell Technologies',
                'supplier' => 'PT Teknologi Indonesia',
                'notes' => 'Server dengan konfigurasi high availability'
            ],
            [
                'name' => 'Kendaraan Operasional 001',
                'description' => 'Kendaraan untuk operasional harian perusahaan',
                'category' => 'Transportation',
                'value' => 120000000,
                'status' => 'active',
                'location' => 'Garage - Area A',
                'purchase_date' => '2022-06-20',
                'warranty_expiry' => '2025-06-20',
                'maintenance_schedule' => '2024-11-20',
                'assigned_to' => optional(User::where('email', $departments['Dinas Perhubungan'])->first())->id,
                'department' => 'Dinas Perhubungan',
                'serial_number' => 'VEH-001',
                'model' => 'Toyota Avanza',
                'manufacturer' => 'Toyota',
                'supplier' => 'PT Astra Toyota',
                'notes' => 'Kendaraan dengan kondisi baik'
            ],
            [
                'name' => 'Mesin Produksi Alpha',
                'description' => 'Mesin produksi utama untuk line produksi 1',
                'category' => 'Manufacturing',
                'value' => 85000000,
                'status' => 'active',
                'location' => 'Pabrik - Line 1',
                'purchase_date' => '2021-03-10',
                'warranty_expiry' => '2024-03-10',
                'maintenance_schedule' => '2024-10-10',
                'assigned_to' => optional(User::where('email', $departments['Dinas Pendidikan'])->first())->id,
                'department' => 'Dinas Pendidikan',
                'serial_number' => 'MCH-ALPHA-001',
                'model' => 'Production Line Alpha',
                'manufacturer' => 'Industrial Solutions',
                'supplier' => 'PT Mesin Industri',
                'notes' => 'Mesin dengan performa tinggi'
            ],
            [
                'name' => 'AC Central Office',
                'description' => 'Sistem pendingin udara untuk kantor pusat',
                'category' => 'HVAC',
                'value' => 25000000,
                'status' => 'active',
                'location' => 'Office - Lantai 1',
                'purchase_date' => '2023-05-12',
                'warranty_expiry' => '2026-05-12',
                'maintenance_schedule' => '2024-11-12',
                'assigned_to' => optional(User::where('email', $departments['Dinas Sosial'])->first())->id,
                'department' => 'Dinas Sosial',
                'serial_number' => 'AC-CENTRAL-001',
                'model' => 'Central AC System',
                'manufacturer' => 'Carrier',
                'supplier' => 'PT HVAC Solutions',
                'notes' => 'Sistem pendingin dengan efisiensi tinggi'
            ],
            [
                'name' => 'Generator Backup',
                'description' => 'Generator listrik cadangan untuk emergency',
                'category' => 'Power Systems',
                'value' => 65000000,
                'status' => 'maintenance',
                'location' => 'Basement - Room B3',
                'purchase_date' => '2020-11-08',
                'warranty_expiry' => '2023-11-08',
                'maintenance_schedule' => '2024-12-08',
                'assigned_to' => optional(User::where('email', $departments['Dinas Perhubungan'])->first())->id,
                'department' => 'Dinas Perhubungan',
                'serial_number' => 'GEN-BACKUP-001',
                'model' => 'Backup Generator 50KVA',
                'manufacturer' => 'Cummins',
                'supplier' => 'PT Power Solutions',
                'notes' => 'Generator dalam masa maintenance rutin'
            ]
        ];

        foreach ($assets as $assetData) {
            Asset::create($assetData);
        }
    }
}
