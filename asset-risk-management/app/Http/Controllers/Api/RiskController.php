<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Risk;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class RiskController extends Controller
{
    /**
     * Display a listing of risks.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Risk::with(['asset', 'assignedUser', 'assessments']);

        // Scope by department for dinas and verifikator
        $user = $request->user();
        if ($user && !$user->isAdmin() && !$user->isAuditor()) {
            $query->where('department', $user->department);
        }

        // Filter by risk level
        if ($request->has('risk_level')) {
            $query->where('risk_level', $request->risk_level);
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

        // Filter by asset
        if ($request->has('asset_id')) {
            $query->where('asset_id', $request->asset_id);
        }

        // Filter by priority
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        // Search by title or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Paginate
        $perPage = $request->get('per_page', 15);
        $risks = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $risks,
            'message' => 'Risks retrieved successfully'
        ]);
    }

    /**
     * Store a newly created risk.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:255',
            'probability' => 'required|integer|min:1|max:100',
            'impact' => ['required', Rule::in(['low', 'moderate', 'high', 'critical'])],
            'risk_level' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'mitigation_plan' => 'nullable|string',
            'contingency_plan' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => ['required', Rule::in(['active', 'mitigated', 'closed', 'monitoring'])],
            'assessed_date' => 'required|date',
            'next_review_date' => 'nullable|date|after:assessed_date',
            'cost_impact' => 'nullable|numeric|min:0',
            'time_impact' => 'nullable|integer|min:0',
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'notes' => 'nullable|string'
        ]);

        // Force department for dinas users
        if ($user && !$user->isAdmin() && !$user->isAuditor()) {
            $validated['department'] = $user->department;
        }
        $risk = Risk::create($validated);
        $risk->load(['asset', 'assignedUser']);

        return response()->json([
            'success' => true,
            'data' => $risk,
            'message' => 'Risk created successfully'
        ], 201);
    }

    /**
     * Display the specified risk.
     */
    public function show(Request $request, Risk $risk): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isAdmin() && !$user->isAuditor() && $risk->department !== $user->department) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }
        $risk->load(['asset', 'assignedUser', 'assessments.assessedBy']);

        return response()->json([
            'success' => true,
            'data' => $risk,
            'message' => 'Risk retrieved successfully'
        ]);
    }

    /**
     * Update the specified risk.
     */
    public function update(Request $request, Risk $risk): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isAdmin() && !$user->isAuditor() && $risk->department !== $user->department) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }
        $validated = $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'sometimes|required|string|max:255',
            'probability' => 'sometimes|required|integer|min:1|max:100',
            'impact' => ['sometimes', 'required', Rule::in(['low', 'moderate', 'high', 'critical'])],
            'risk_level' => ['sometimes', 'required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'mitigation_plan' => 'nullable|string',
            'contingency_plan' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => ['sometimes', 'required', Rule::in(['active', 'mitigated', 'closed', 'monitoring'])],
            'assessed_date' => 'sometimes|required|date',
            'next_review_date' => 'nullable|date|after:assessed_date',
            'cost_impact' => 'nullable|numeric|min:0',
            'time_impact' => 'nullable|integer|min:0',
            'priority' => ['sometimes', 'required', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'notes' => 'nullable|string'
        ]);

        if ($user && !$user->isAdmin() && !$user->isAuditor()) {
            $validated['department'] = $risk->department;
        }
        $risk->update($validated);
        $risk->load(['asset', 'assignedUser']);

        return response()->json([
            'success' => true,
            'data' => $risk,
            'message' => 'Risk updated successfully'
        ]);
    }

    /**
     * Remove the specified risk.
     */
    public function destroy(Request $request, Risk $risk): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isAdmin() && !$user->isAuditor() && $risk->department !== $user->department) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }
        $risk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Risk deleted successfully'
        ]);
    }

    /**
     * Get risk statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_risks' => Risk::count(),
            'active_risks' => Risk::where('status', 'active')->count(),
            'mitigated_risks' => Risk::where('status', 'mitigated')->count(),
            'closed_risks' => Risk::where('status', 'closed')->count(),
            'high_priority_risks' => Risk::highPriority()->count(),
            'risk_level_distribution' => Risk::selectRaw('risk_level, COUNT(*) as count')
                ->groupBy('risk_level')
                ->get(),
            'status_distribution' => Risk::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
            'category_distribution' => Risk::selectRaw('category, COUNT(*) as count')
                ->groupBy('category')
                ->get(),
            'total_cost_impact' => Risk::sum('cost_impact')
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Risk statistics retrieved successfully'
        ]);
    }

    /**
     * Get high priority risks.
     */
    public function highPriority(): JsonResponse
    {
        $risks = Risk::highPriority()
            ->with(['asset', 'assignedUser'])
            ->orderBy('priority', 'desc')
            ->orderBy('risk_level', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $risks,
            'message' => 'High priority risks retrieved successfully'
        ]);
    }

    /**
     * Get risks by asset.
     */
    public function byAsset(Request $request): JsonResponse
    {
        $assetId = $request->route('asset_id');
        
        $risks = Risk::where('asset_id', $assetId)
            ->with(['assignedUser', 'assessments'])
            ->orderBy('risk_level', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $risks,
            'message' => 'Risks for asset retrieved successfully'
        ]);
    }
}
