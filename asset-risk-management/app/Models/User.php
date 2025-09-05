<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'department',
        'position',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the assets assigned to this user.
     */
    public function assignedAssets()
    {
        return $this->hasMany(Asset::class, 'assigned_to');
    }

    /**
     * Get the risks assigned to this user.
     */
    public function assignedRisks()
    {
        return $this->hasMany(Risk::class, 'assigned_to');
    }

    /**
     * Get the maintenance records performed by this user.
     */
    public function maintenanceRecords()
    {
        return $this->hasMany(MaintenanceRecord::class, 'performed_by');
    }

    /**
     * Get the risk assessments performed by this user.
     */
    public function riskAssessments()
    {
        return $this->hasMany(RiskAssessment::class, 'assessed_by');
    }

    /**
     * Check if user is admin (Diskominfo).
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is dinas (regular operator).
     */
    public function isDinas()
    {
        return $this->role === 'dinas_user';
    }

    /**
     * Check if user is dinas verifikator (approver).
     */
    public function isDinasVerifikator()
    {
        return $this->role === 'dinas_verifikator';
    }

    /**
     * Check if user is auditor.
     */
    public function isAuditor()
    {
        return $this->role === 'auditor';
    }

    /**
     * Check if user is service desk.
     */
    public function isServiceDesk()
    {
        return $this->role === 'service_desk';
    }

    /**
     * Get user's department name.
     */
    public function getDepartmentName()
    {
        return $this->department ?? 'Tidak Diketahui';
    }
}
