<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'maintenance_type',
        'description',
        'performed_by',
        'maintenance_date',
        'next_maintenance_date',
        'cost',
        'status',
        'notes',
        'attachments'
    ];

    protected $casts = [
        'maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
        'cost' => 'decimal:2',
        'attachments' => 'array',
    ];

    /**
     * Get the asset that owns this maintenance record.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /**
     * Get the user who performed the maintenance.
     */
    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    /**
     * Get formatted cost attribute.
     */
    public function getFormattedCostAttribute()
    {
        return $this->cost ? 'Rp ' . number_format($this->cost, 0, ',', '.') : 'N/A';
    }

    /**
     * Get status color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'completed' => 'green',
            'scheduled' => 'blue',
            'in_progress' => 'yellow',
            'cancelled' => 'red',
            default => 'gray'
        };
    }

    /**
     * Scope for completed maintenance.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for upcoming maintenance.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('status', 'scheduled')
                    ->where('maintenance_date', '>=', now());
    }
}
