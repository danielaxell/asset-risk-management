<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
        'value',
        'status',
        'department',
        'location',
        'purchase_date',
        'warranty_expiry',
        'maintenance_schedule',
        'assigned_to',
        'serial_number',
        'model',
        'manufacturer',
        'supplier',
        'notes'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'purchase_date' => 'date',
        'warranty_expiry' => 'date',
        'maintenance_schedule' => 'date',
    ];

    /**
     * Get the risks associated with this asset.
     */
    public function risks(): HasMany
    {
        return $this->hasMany(Risk::class);
    }

    /**
     * Get the maintenance records for this asset.
     */
    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    /**
     * Get the user assigned to this asset.
     */
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Scope for active assets.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for assets by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Get formatted value attribute.
     */
    public function getFormattedValueAttribute()
    {
        return 'Rp ' . number_format($this->value, 0, ',', '.');
    }

    /**
     * Get status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'active' => 'green',
            'maintenance' => 'yellow',
            'inactive' => 'gray',
            'disposed' => 'red',
            default => 'gray'
        };
    }
}
