<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RiskAssessment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class RiskAssessmentController extends Controller
{
    /**
     * Display a listing of risk assessments.
     */
    public function index(Request $request): JsonResponse
    {
        $query = RiskAssessment::with(['risk.asset', 'assessedBy']);

        // Filter by risk
        if ($request->has('risk_id')) {
            $query->where('risk_id', $request->risk_id);
        }

        // Filter by assessed by
        if ($request->has('assessed_by')) {
            $query->where('assessed_by', $request->assessed_by);
        }

        // Filter by risk level
        if ($request->has('risk_level')) {
            $query->where('risk_level', $request->risk_level);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->where('assessment_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('assessment_date', '<=', $request->date_to);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('notes', 'like', "%{$search}%")
                  ->orWhere('recommendations', 'like', "%{$search}%")
                  ->orWhereHas('risk', function ($riskQuery) use ($search) {
                      $riskQuery->where('title', 'like', "%{$search}%");
                  });
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'assessment_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Paginate
        $perPage = $request->get('per_page', 15);
        $assessments = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $assessments,
            'message' => 'Risk assessments retrieved successfully'
        ]);
    }

    /**
     * Store a newly created risk assessment.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'risk_id' => 'required|exists:risks,id',
            'assessed_by' => 'required|exists:users,id',
            'assessment_date' => 'required|date',
            'probability' => 'required|integer|min:1|max:100',
            'impact' => ['required', Rule::in(['low', 'moderate', 'high', 'critical'])],
            'risk_level' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'mitigation_effectiveness' => 'nullable|integer|min:1|max:100',
            'residual_risk' => 'nullable|integer|min:1|max:100',
            'recommendations' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $assessment = RiskAssessment::create($validated);
        $assessment->load(['risk.asset', 'assessedBy']);

        return response()->json([
            'success' => true,
            'data' => $assessment,
            'message' => 'Risk assessment created successfully'
        ], 201);
    }

    /**
     * Display the specified risk assessment.
     */
    public function show(RiskAssessment $riskAssessment): JsonResponse
    {
        $riskAssessment->load(['risk.asset', 'assessedBy']);

        return response()->json([
            'success' => true,
            'data' => $riskAssessment,
            'message' => 'Risk assessment retrieved successfully'
        ]);
    }

    /**
     * Update the specified risk assessment.
     */
    public function update(Request $request, RiskAssessment $riskAssessment): JsonResponse
    {
        $validated = $request->validate([
            'risk_id' => 'sometimes|required|exists:risks,id',
            'assessed_by' => 'sometimes|required|exists:users,id',
            'assessment_date' => 'sometimes|required|date',
            'probability' => 'sometimes|required|integer|min:1|max:100',
            'impact' => ['sometimes', 'required', Rule::in(['low', 'moderate', 'high', 'critical'])],
            'risk_level' => ['sometimes', 'required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'mitigation_effectiveness' => 'nullable|integer|min:1|max:100',
            'residual_risk' => 'nullable|integer|min:1|max:100',
            'recommendations' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $riskAssessment->update($validated);
        $riskAssessment->load(['risk.asset', 'assessedBy']);

        return response()->json([
            'success' => true,
            'data' => $riskAssessment,
            'message' => 'Risk assessment updated successfully'
        ]);
    }

    /**
     * Remove the specified risk assessment.
     */
    public function destroy(RiskAssessment $riskAssessment): JsonResponse
    {
        $riskAssessment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Risk assessment deleted successfully'
        ]);
    }

    /**
     * Get risk assessment statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_assessments' => RiskAssessment::count(),
            'recent_assessments' => RiskAssessment::recent(30)->count(),
            'risk_level_distribution' => RiskAssessment::selectRaw('risk_level, COUNT(*) as count')
                ->groupBy('risk_level')
                ->get(),
            'impact_distribution' => RiskAssessment::selectRaw('impact, COUNT(*) as count')
                ->groupBy('impact')
                ->get(),
            'average_probability' => RiskAssessment::avg('probability'),
            'average_mitigation_effectiveness' => RiskAssessment::avg('mitigation_effectiveness'),
            'average_residual_risk' => RiskAssessment::avg('residual_risk')
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Risk assessment statistics retrieved successfully'
        ]);
    }

    /**
     * Get assessments by risk.
     */
    public function byRisk(Request $request): JsonResponse
    {
        $riskId = $request->route('risk_id');
        
        $assessments = RiskAssessment::where('risk_id', $riskId)
            ->with(['assessedBy'])
            ->orderBy('assessment_date', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $assessments,
            'message' => 'Risk assessments for risk retrieved successfully'
        ]);
    }

    /**
     * Get recent assessments.
     */
    public function recent(Request $request): JsonResponse
    {
        $days = $request->get('days', 30);
        
        $assessments = RiskAssessment::recent($days)
            ->with(['risk.asset', 'assessedBy'])
            ->orderBy('assessment_date', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $assessments,
            'message' => 'Recent risk assessments retrieved successfully'
        ]);
    }
}
