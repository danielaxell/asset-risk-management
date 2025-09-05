<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'risk_id',
        'assessed_by',
        'assessment_date',
        'probability',
        'impact',
        'risk_level',
        'mitigation_effectiveness',
        'residual_risk',
        'recommendations',
        'notes'
    ];

    protected $casts = [
        'probability' => 'integer',
        'assessment_date' => 'date',
        'mitigation_effectiveness' => 'integer',
        'residual_risk' => 'integer',
    ];

    /**
     * Get the risk that owns this assessment.
     */
    public function risk(): BelongsTo
    {
        return $this->belongsTo(Risk::class);
    }

    /**
     * Get the user who performed the assessment.
     */
    public function assessedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }

    /**
     * Calculate risk score.
     */
    public function getRiskScoreAttribute()
    {
        $impactScore = match($this->impact) {
            'low' => 1,
            'moderate' => 2,
            'high' => 3,
            'critical' => 4,
            default => 1
        };

        return $this->probability * $impactScore;
    }

    /**
     * Get risk level color.
     */
    public function getRiskLevelColorAttribute()
    {
        return match($this->risk_level) {
            'critical' => 'red',
            'high' => 'orange',
            'medium' => 'yellow',
            'low' => 'green',
            default => 'gray'
        };
    }

    /**
     * Scope for recent assessments.
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('assessment_date', '>=', now()->subDays($days));
    }
}
