<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin (Diskominfo)
        User::updateOrCreate(
            ['email' => 'admin@pemkot.local'],
            [
                'name' => 'Administrator Kota',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'department' => 'Diskominfo',
                'position' => 'Administrator',
                'is_active' => true,
            ]
        );

        // Create sample dinas users
        User::updateOrCreate(
            ['email' => 'opd.kesehatan@pemkot.local'],
            [
                'name' => 'Operator Dinas Kesehatan',
                'password' => Hash::make('password123'),
                'role' => 'dinas_user',
                'department' => 'Dinas Kesehatan',
                'position' => 'Operator',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'verifikator.pendidikan@pemkot.local'],
            [
                'name' => 'Verifikator Dinas Pendidikan',
                'password' => Hash::make('password123'),
                'role' => 'dinas_verifikator',
                'department' => 'Dinas Pendidikan',
                'position' => 'Kasi Aset',
                'is_active' => true,
            ]
        );

        // Additional dinas users
        User::updateOrCreate(
            ['email' => 'opd.pendidikan@pemkot.local'],
            [
                'name' => 'Operator Dinas Pendidikan',
                'password' => Hash::make('password123'),
                'role' => 'dinas_user',
                'department' => 'Dinas Pendidikan',
                'position' => 'Operator',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'opd.sosial@pemkot.local'],
            [
                'name' => 'Operator Dinas Sosial',
                'password' => Hash::make('password123'),
                'role' => 'dinas_user',
                'department' => 'Dinas Sosial',
                'position' => 'Operator',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'opd.perhubungan@pemkot.local'],
            [
                'name' => 'Operator Dinas Perhubungan',
                'password' => Hash::make('password123'),
                'role' => 'dinas_user',
                'department' => 'Dinas Perhubungan',
                'position' => 'Operator',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'auditor@pemkot.local'],
            [
                'name' => 'Auditor Internal',
                'password' => Hash::make('password123'),
                'role' => 'auditor',
                'department' => 'Inspektorat',
                'position' => 'Auditor',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'servicedesk@pemkot.local'],
            [
                'name' => 'Service Desk',
                'password' => Hash::make('password123'),
                'role' => 'service_desk',
                'department' => 'Diskominfo',
                'position' => 'Agent',
                'is_active' => true,
            ]
        );
    }
}
