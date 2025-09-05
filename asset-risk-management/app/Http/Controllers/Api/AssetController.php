<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    /**
     * Display a listing of assets.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Asset::with(['assignedUser', 'risks']);

        // Scope by department for dinas and verifikator
        $user = $request->user();
        if ($user && !$user->isAdmin() && !$user->isAuditor()) {
            $query->where('department', $user->department);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Filter by assigned user
        if ($request->has('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Search by name or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('serial_number', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Paginate
        $perPage = $request->get('per_page', 15);
        $assets = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $assets,
            'message' => 'Assets retrieved successfully'
        ]);
    }

    /**
     * Store a newly created asset.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:255',
            'value' => 'required|numeric|min:0',
            'status' => ['required', Rule::in(['active', 'maintenance', 'inactive', 'disposed'])],
            'location' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date|after:purchase_date',
            'maintenance_schedule' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number',
            'model' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'supplier' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        // Force department for dinas users
        if ($user && !$user->isAdmin() && !$user->isAuditor()) {
            $validated['department'] = $user->department;
        }

        $asset = Asset::create($validated);
        $asset->load(['assignedUser', 'risks']);

        return response()->json([
            'success' => true,
            'data' => $asset,
            'message' => 'Asset created successfully'
        ], 201);
    }

    /**
     * Display the specified asset.
     */
    public function show(Request $request, Asset $asset): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isAdmin() && !$user->isAuditor() && $asset->department !== $user->department) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }
        $asset->load(['assignedUser', 'risks', 'maintenanceRecords.performedBy']);

        return response()->json([
            'success' => true,
            'data' => $asset,
            'message' => 'Asset retrieved successfully'
        ]);
    }

    /**
     * Update the specified asset.
     */
    public function update(Request $request, Asset $asset): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isAdmin() && !$user->isAuditor() && $asset->department !== $user->department) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'sometimes|required|string|max:255',
            'value' => 'sometimes|required|numeric|min:0',
            'status' => ['sometimes', 'required', Rule::in(['active', 'maintenance', 'inactive', 'disposed'])],
            'location' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date|after:purchase_date',
            'maintenance_schedule' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
            'serial_number' => ['nullable', 'string', 'max:255', Rule::unique('assets', 'serial_number')->ignore($asset->id)],
            'model' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'supplier' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        // Prevent cross-department changes by non-admin
        if ($user && !$user->isAdmin() && !$user->isAuditor()) {
            $validated['department'] = $asset->department;
        }
        $asset->update($validated);
        $asset->load(['assignedUser', 'risks']);

        return response()->json([
            'success' => true,
            'data' => $asset,
            'message' => 'Asset updated successfully'
        ]);
    }

    /**
     * Remove the specified asset.
     */
    public function destroy(Request $request, Asset $asset): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isAdmin() && !$user->isAuditor() && $asset->department !== $user->department) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }
        $asset->delete();

        return response()->json([
            'success' => true,
            'message' => 'Asset deleted successfully'
        ]);
    }

    /**
     * Get asset statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_assets' => Asset::count(),
            'active_assets' => Asset::where('status', 'active')->count(),
            'maintenance_assets' => Asset::where('status', 'maintenance')->count(),
            'inactive_assets' => Asset::where('status', 'inactive')->count(),
            'total_value' => Asset::sum('value'),
            'categories' => Asset::selectRaw('category, COUNT(*) as count, SUM(value) as total_value')
                ->groupBy('category')
                ->get(),
            'status_distribution' => Asset::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Asset statistics retrieved successfully'
        ]);
    }

    /**
     * Get assets by category.
     */
    public function byCategory(Request $request): JsonResponse
    {
        $category = $request->route('category');
        
        $assets = Asset::where('category', $category)
            ->with(['assignedUser', 'risks'])
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $assets,
            'message' => "Assets in category '{$category}' retrieved successfully"
        ]);
    }
}
