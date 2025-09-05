<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of maintenance records.
     */
    public function index(Request $request): JsonResponse
    {
        $query = MaintenanceRecord::with(['asset', 'performedBy']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by maintenance type
        if ($request->has('maintenance_type')) {
            $query->where('maintenance_type', $request->maintenance_type);
        }

        // Filter by asset
        if ($request->has('asset_id')) {
            $query->where('asset_id', $request->asset_id);
        }

        // Filter by performed by
        if ($request->has('performed_by')) {
            $query->where('performed_by', $request->performed_by);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->where('maintenance_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('maintenance_date', '<=', $request->date_to);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhereHas('asset', function ($assetQuery) use ($search) {
                      $assetQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'maintenance_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Paginate
        $perPage = $request->get('per_page', 15);
        $maintenanceRecords = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $maintenanceRecords,
            'message' => 'Maintenance records retrieved successfully'
        ]);
    }

    /**
     * Store a newly created maintenance record.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'maintenance_type' => ['required', Rule::in(['preventive', 'corrective', 'predictive', 'emergency'])],
            'description' => 'required|string',
            'performed_by' => 'nullable|exists:users,id',
            'maintenance_date' => 'required|date',
            'next_maintenance_date' => 'nullable|date|after:maintenance_date',
            'cost' => 'nullable|numeric|min:0',
            'status' => ['required', Rule::in(['scheduled', 'in_progress', 'completed', 'cancelled'])],
            'notes' => 'nullable|string',
            'attachments' => 'nullable|array'
        ]);

        $maintenanceRecord = MaintenanceRecord::create($validated);
        $maintenanceRecord->load(['asset', 'performedBy']);

        return response()->json([
            'success' => true,
            'data' => $maintenanceRecord,
            'message' => 'Maintenance record created successfully'
        ], 201);
    }

    /**
     * Display the specified maintenance record.
     */
    public function show(MaintenanceRecord $maintenanceRecord): JsonResponse
    {
        $maintenanceRecord->load(['asset', 'performedBy']);

        return response()->json([
            'success' => true,
            'data' => $maintenanceRecord,
            'message' => 'Maintenance record retrieved successfully'
        ]);
    }

    /**
     * Update the specified maintenance record.
     */
    public function update(Request $request, MaintenanceRecord $maintenanceRecord): JsonResponse
    {
        $validated = $request->validate([
            'asset_id' => 'sometimes|required|exists:assets,id',
            'maintenance_type' => ['sometimes', 'required', Rule::in(['preventive', 'corrective', 'predictive', 'emergency'])],
            'description' => 'sometimes|required|string',
            'performed_by' => 'nullable|exists:users,id',
            'maintenance_date' => 'sometimes|required|date',
            'next_maintenance_date' => 'nullable|date|after:maintenance_date',
            'cost' => 'nullable|numeric|min:0',
            'status' => ['sometimes', 'required', Rule::in(['scheduled', 'in_progress', 'completed', 'cancelled'])],
            'notes' => 'nullable|string',
            'attachments' => 'nullable|array'
        ]);

        $maintenanceRecord->update($validated);
        $maintenanceRecord->load(['asset', 'performedBy']);

        return response()->json([
            'success' => true,
            'data' => $maintenanceRecord,
            'message' => 'Maintenance record updated successfully'
        ]);
    }

    /**
     * Remove the specified maintenance record.
     */
    public function destroy(MaintenanceRecord $maintenanceRecord): JsonResponse
    {
        $maintenanceRecord->delete();

        return response()->json([
            'success' => true,
            'message' => 'Maintenance record deleted successfully'
        ]);
    }

    /**
     * Get maintenance statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_maintenance' => MaintenanceRecord::count(),
            'scheduled' => MaintenanceRecord::where('status', 'scheduled')->count(),
            'in_progress' => MaintenanceRecord::where('status', 'in_progress')->count(),
            'completed' => MaintenanceRecord::where('status', 'completed')->count(),
            'cancelled' => MaintenanceRecord::where('status', 'cancelled')->count(),
            'upcoming' => MaintenanceRecord::upcoming()->count(),
            'total_cost' => MaintenanceRecord::sum('cost'),
            'type_distribution' => MaintenanceRecord::selectRaw('maintenance_type, COUNT(*) as count')
                ->groupBy('maintenance_type')
                ->get(),
            'status_distribution' => MaintenanceRecord::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Maintenance statistics retrieved successfully'
        ]);
    }

    /**
     * Get upcoming maintenance.
     */
    public function upcoming(): JsonResponse
    {
        $upcoming = MaintenanceRecord::upcoming()
            ->with(['asset', 'performedBy'])
            ->orderBy('maintenance_date', 'asc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $upcoming,
            'message' => 'Upcoming maintenance retrieved successfully'
        ]);
    }

    /**
     * Get maintenance by asset.
     */
    public function byAsset(Request $request): JsonResponse
    {
        $assetId = $request->route('asset_id');
        
        $maintenance = MaintenanceRecord::where('asset_id', $assetId)
            ->with(['performedBy'])
            ->orderBy('maintenance_date', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $maintenance,
            'message' => 'Maintenance records for asset retrieved successfully'
        ]);
    }
}
