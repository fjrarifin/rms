<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'domain',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }

    public function roles(): HasMany
    {
        return $this->hasMany(Role::class);
    }

    public function requestTypes(): HasMany
    {
        return $this->hasMany(RequestType::class);
    }

    public function requestPriorities(): HasMany
    {
        return $this->hasMany(RequestPriority::class);
    }

    public function requestStatuses(): HasMany
    {
        return $this->hasMany(RequestStatus::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class);
    }

    public function workflows(): HasMany
    {
        return $this->hasMany(Workflow::class);
    }

    public function approvalTemplates(): HasMany
    {
        return $this->hasMany(ApprovalTemplate::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
