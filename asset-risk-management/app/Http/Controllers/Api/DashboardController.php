<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Risk;
use App\Models\MaintenanceRecord;
use App\Models\RiskAssessment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics and data.
     */
    public function index(): JsonResponse
    {
        $stats = [
            'assets' => [
                'total' => Asset::count(),
                'active' => Asset::where('status', 'active')->count(),
                'maintenance' => Asset::where('status', 'maintenance')->count(),
                'inactive' => Asset::where('status', 'inactive')->count(),
                'total_value' => Asset::sum('value')
            ],
            'risks' => [
                'total' => Risk::count(),
                'active' => Risk::where('status', 'active')->count(),
                'high_priority' => Risk::highPriority()->count(),
                'critical' => Risk::where('risk_level', 'critical')->count(),
                'total_cost_impact' => Risk::sum('cost_impact')
            ],
            'maintenance' => [
                'scheduled' => MaintenanceRecord::where('status', 'scheduled')->count(),
                'in_progress' => MaintenanceRecord::where('status', 'in_progress')->count(),
                'completed_this_month' => MaintenanceRecord::where('status', 'completed')
                    ->whereMonth('maintenance_date', now()->month)
                    ->count(),
                'upcoming' => MaintenanceRecord::upcoming()->count()
            ],
            'compliance' => [
                'total_assessments' => RiskAssessment::count(),
                'recent_assessments' => RiskAssessment::recent(30)->count(),
                'overdue_reviews' => Risk::where('next_review_date', '<', now())->count()
            ]
        ];

        // Recent activities
        $recentActivities = $this->getRecentActivities();

        // Asset categories distribution
        $assetCategories = Asset::selectRaw('category, COUNT(*) as count, SUM(value) as total_value')
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->get();

        // Risk level distribution
        $riskLevels = Risk::selectRaw('risk_level, COUNT(*) as count')
            ->groupBy('risk_level')
            ->get();

        // Recent assets
        $recentAssets = Asset::with(['assignedUser'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent risks
        $recentRisks = Risk::with(['asset', 'assignedUser'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Upcoming maintenance
        $upcomingMaintenance = MaintenanceRecord::with(['asset', 'performedBy'])
            ->where('status', 'scheduled')
            ->where('maintenance_date', '>=', now())
            ->orderBy('maintenance_date', 'asc')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'recent_activities' => $recentActivities,
                'asset_categories' => $assetCategories,
                'risk_levels' => $riskLevels,
                'recent_assets' => $recentAssets,
                'recent_risks' => $recentRisks,
                'upcoming_maintenance' => $upcomingMaintenance
            ],
            'message' => 'Dashboard data retrieved successfully'
        ]);
    }

    /**
     * Get recent activities across the system.
     */
    private function getRecentActivities(): array
    {
        $activities = [];

        // Recent asset activities
        $recentAssets = Asset::orderBy('updated_at', 'desc')->limit(3)->get();
        foreach ($recentAssets as $asset) {
            $activities[] = [
                'type' => 'asset',
                'action' => 'updated',
                'description' => "Asset '{$asset->name}' was updated",
                'timestamp' => $asset->updated_at,
                'icon' => 'package',
                'color' => 'blue'
            ];
        }

        // Recent risk activities
        $recentRisks = Risk::orderBy('updated_at', 'desc')->limit(3)->get();
        foreach ($recentRisks as $risk) {
            $activities[] = [
                'type' => 'risk',
                'action' => 'updated',
                'description' => "Risk '{$risk->title}' was updated",
                'timestamp' => $risk->updated_at,
                'icon' => 'shield',
                'color' => 'red'
            ];
        }

        // Recent maintenance activities
        $recentMaintenance = MaintenanceRecord::orderBy('updated_at', 'desc')->limit(3)->get();
        foreach ($recentMaintenance as $maintenance) {
            $activities[] = [
                'type' => 'maintenance',
                'action' => 'completed',
                'description' => "Maintenance for '{$maintenance->asset->name}' was completed",
                'timestamp' => $maintenance->updated_at,
                'icon' => 'wrench',
                'color' => 'green'
            ];
        }

        // Sort by timestamp and limit to 10
        usort($activities, function ($a, $b) {
            return $b['timestamp'] <=> $a['timestamp'];
        });

        return array_slice($activities, 0, 10);
    }

    /**
     * Get asset performance metrics.
     */
    public function assetPerformance(): JsonResponse
    {
        $performance = [
            'value_trend' => Asset::selectRaw('DATE(created_at) as date, SUM(value) as total_value')
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'category_performance' => Asset::selectRaw('category, COUNT(*) as count, AVG(value) as avg_value, SUM(value) as total_value')
                ->groupBy('category')
                ->get(),
            'status_distribution' => Asset::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $performance,
            'message' => 'Asset performance data retrieved successfully'
        ]);
    }

    /**
     * Get risk analysis data.
     */
    public function riskAnalysis(): JsonResponse
    {
        $analysis = [
            'risk_trend' => Risk::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'impact_analysis' => Risk::selectRaw('impact, COUNT(*) as count, AVG(probability) as avg_probability')
                ->groupBy('impact')
                ->get(),
            'mitigation_status' => Risk::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
            'cost_impact_analysis' => Risk::selectRaw('risk_level, SUM(cost_impact) as total_cost, AVG(cost_impact) as avg_cost')
                ->groupBy('risk_level')
                ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $analysis,
            'message' => 'Risk analysis data retrieved successfully'
        ]);
    }
}
