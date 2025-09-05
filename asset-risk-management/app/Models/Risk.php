<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Risk extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'title',
        'description',
        'category',
        'probability',
        'impact',
        'risk_level',
        'mitigation_plan',
        'contingency_plan',
        'assigned_to',
        'status',
        'department',
        'assessed_date',
        'next_review_date',
        'cost_impact',
        'time_impact',
        'priority',
        'notes'
    ];

    protected $casts = [
        'probability' => 'integer',
        'assessed_date' => 'date',
        'next_review_date' => 'date',
        'cost_impact' => 'decimal:2',
        'time_impact' => 'integer', // in days
    ];

    /**
     * Get the asset that owns this risk.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /**
     * Get the user assigned to this risk.
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the risk assessments for this risk.
     */
    public function assessments(): HasMany
    {
        return $this->hasMany(RiskAssessment::class);
    }

    /**
     * Calculate risk score based on probability and impact.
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
     * Get risk level based on score.
     */
    public function getCalculatedRiskLevelAttribute()
    {
        $score = $this->risk_score;
        
        if ($score >= 12) return 'critical';
        if ($score >= 9) return 'high';
        if ($score >= 6) return 'medium';
        return 'low';
    }

    /**
     * Get formatted cost impact.
     */
    public function getFormattedCostImpactAttribute()
    {
        return $this->cost_impact ? 'Rp ' . number_format($this->cost_impact, 0, ',', '.') : 'N/A';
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
     * Scope for high priority risks.
     */
    public function scopeHighPriority($query)
    {
        return $query->whereIn('risk_level', ['critical', 'high']);
    }

    /**
     * Scope for active risks.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for risks by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
