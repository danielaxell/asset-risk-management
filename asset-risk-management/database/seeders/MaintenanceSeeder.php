<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MaintenanceRecord;
use App\Models\Asset;
use App\Models\User;

class MaintenanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first user and assets
        $user = User::first();
        $assets = Asset::take(3)->get();

        if ($assets->isEmpty()) {
            return;
        }

        // Sample maintenance records
        $maintenanceRecords = [
            [
                'asset_id' => $assets[0]->id,
                'maintenance_type' => 'preventive',
                'description' => 'Maintenance rutin server database - update software dan backup data',
                'performed_by' => $user ? $user->id : null,
                'maintenance_date' => '2024-08-15',
                'next_maintenance_date' => '2024-11-15',
                'cost' => 2500000,
                'status' => 'completed',
                'notes' => 'Maintenance berjalan lancar, semua sistem normal',
                'attachments' => ['maintenance_report_001.pdf', 'backup_log.txt']
            ],
            [
                'asset_id' => $assets[1]->id,
                'maintenance_type' => 'corrective',
                'description' => 'Perbaikan sistem pendingin kendaraan operasional',
                'performed_by' => $user ? $user->id : null,
                'maintenance_date' => '2024-08-20',
                'next_maintenance_date' => '2024-11-20',
                'cost' => 1500000,
                'status' => 'completed',
                'notes' => 'AC kendaraan sudah diperbaiki dan berfungsi normal',
                'attachments' => ['repair_invoice.pdf']
            ],
            [
                'asset_id' => $assets[2]->id,
                'maintenance_type' => 'preventive',
                'description' => 'Maintenance mesin produksi - penggantian filter dan kalibrasi',
                'performed_by' => $user ? $user->id : null,
                'maintenance_date' => '2024-08-25',
                'next_maintenance_date' => '2024-11-25',
                'cost' => 3500000,
                'status' => 'completed',
                'notes' => 'Mesin dalam kondisi optimal setelah maintenance',
                'attachments' => ['calibration_report.pdf', 'filter_replacement.pdf']
            ],
            [
                'asset_id' => $assets[0]->id,
                'maintenance_type' => 'predictive',
                'description' => 'Monitoring performa server dan analisis log',
                'performed_by' => $user ? $user->id : null,
                'maintenance_date' => '2024-09-01',
                'next_maintenance_date' => '2024-12-01',
                'cost' => 800000,
                'status' => 'scheduled',
                'notes' => 'Jadwal monitoring performa server',
                'attachments' => []
            ],
            [
                'asset_id' => $assets[1]->id,
                'maintenance_type' => 'emergency',
                'description' => 'Perbaikan darurat rem kendaraan',
                'performed_by' => $user ? $user->id : null,
                'maintenance_date' => '2024-08-30',
                'next_maintenance_date' => '2024-11-30',
                'cost' => 2000000,
                'status' => 'completed',
                'notes' => 'Perbaikan emergency selesai, kendaraan aman digunakan',
                'attachments' => ['emergency_repair_report.pdf']
            ]
        ];

        foreach ($maintenanceRecords as $maintenanceData) {
            MaintenanceRecord::create($maintenanceData);
        }
    }
}
