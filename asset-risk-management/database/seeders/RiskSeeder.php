<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Risk;
use App\Models\Asset;
use App\Models\User;

class RiskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Example mapping per dinas
        $deptUsers = [
            'Dinas Kesehatan' => User::where('department', 'Dinas Kesehatan')->first(),
            'Dinas Pendidikan' => User::where('department', 'Dinas Pendidikan')->first(),
            'Dinas Sosial' => User::where('department', 'Dinas Sosial')->first(),
            'Dinas Perhubungan' => User::where('department', 'Dinas Perhubungan')->first(),
        ];
        $asset = Asset::first();

        // Sample risks data
        $risks = [
            [
                'asset_id' => $asset ? $asset->id : null,
                'title' => 'Keamanan Siber',
                'description' => 'Potensi serangan malware dan phishing pada sistem IT perusahaan',
                'category' => 'Technology',
                'probability' => 75,
                'impact' => 'critical',
                'risk_level' => 'high',
                'mitigation_plan' => 'Implementasi firewall, antivirus, dan training keamanan siber',
                'contingency_plan' => 'Backup data dan disaster recovery plan',
                'assigned_to' => optional($deptUsers['Dinas Kesehatan'])->id,
                'department' => 'Dinas Kesehatan',
                'status' => 'active',
                'assessed_date' => '2024-08-30',
                'next_review_date' => '2024-09-15',
                'cost_impact' => 50000000,
                'time_impact' => 7,
                'priority' => 'high',
                'notes' => 'Risiko yang memerlukan perhatian segera'
            ],
            [
                'asset_id' => $asset ? $asset->id : null,
                'title' => 'Kegagalan Peralatan',
                'description' => 'Kemungkinan kerusakan mesin produksi utama yang dapat menghentikan operasi',
                'category' => 'Operational',
                'probability' => 45,
                'impact' => 'moderate',
                'risk_level' => 'medium',
                'mitigation_plan' => 'Maintenance preventif dan monitoring kondisi mesin',
                'contingency_plan' => 'Backup equipment dan spare parts',
                'assigned_to' => optional($deptUsers['Dinas Pendidikan'])->id,
                'department' => 'Dinas Pendidikan',
                'status' => 'active',
                'assessed_date' => '2024-08-28',
                'next_review_date' => '2024-10-01',
                'cost_impact' => 25000000,
                'time_impact' => 3,
                'priority' => 'medium',
                'notes' => 'Risiko operasional yang dapat dikelola'
            ],
            [
                'asset_id' => null,
                'title' => 'Bencana Alam',
                'description' => 'Risiko gempa bumi dan banjir terhadap fasilitas perusahaan',
                'category' => 'Environmental',
                'probability' => 15,
                'impact' => 'high',
                'risk_level' => 'low',
                'mitigation_plan' => 'Asuransi properti dan rencana evakuasi',
                'contingency_plan' => 'Relokasi sementara dan business continuity plan',
                'assigned_to' => optional($deptUsers['Dinas Sosial'])->id,
                'department' => 'Dinas Sosial',
                'status' => 'active',
                'assessed_date' => '2024-08-20',
                'next_review_date' => '2024-12-31',
                'cost_impact' => 100000000,
                'time_impact' => 30,
                'priority' => 'low',
                'notes' => 'Risiko dengan probabilitas rendah tapi dampak tinggi'
            ],
            [
                'asset_id' => null,
                'title' => 'Fluktuasi Mata Uang',
                'description' => 'Dampak perubahan nilai tukar terhadap investasi dan operasi',
                'category' => 'Financial',
                'probability' => 60,
                'impact' => 'moderate',
                'risk_level' => 'medium',
                'mitigation_plan' => 'Hedging dan diversifikasi mata uang',
                'contingency_plan' => 'Adjustment pricing dan cost control',
                'assigned_to' => optional($deptUsers['Dinas Perhubungan'])->id,
                'department' => 'Dinas Perhubungan',
                'status' => 'active',
                'assessed_date' => '2024-08-25',
                'next_review_date' => '2024-09-30',
                'cost_impact' => 30000000,
                'time_impact' => 14,
                'priority' => 'medium',
                'notes' => 'Risiko finansial yang perlu monitoring berkala'
            ],
            [
                'asset_id' => null,
                'title' => 'Kehilangan Karyawan Kunci',
                'description' => 'Risiko turnover pada posisi strategis dan kritis',
                'category' => 'Human Resources',
                'probability' => 35,
                'impact' => 'high',
                'risk_level' => 'medium',
                'mitigation_plan' => 'Retention program dan knowledge transfer',
                'contingency_plan' => 'Succession planning dan recruitment',
                'assigned_to' => optional($deptUsers['Dinas Sosial'])->id,
                'department' => 'Dinas Sosial',
                'status' => 'active',
                'assessed_date' => '2024-08-22',
                'next_review_date' => '2024-09-10',
                'cost_impact' => 40000000,
                'time_impact' => 21,
                'priority' => 'high',
                'notes' => 'Risiko SDM yang memerlukan strategi khusus'
            ]
        ];

        foreach ($risks as $riskData) {
            Risk::create($riskData);
        }
    }
}
