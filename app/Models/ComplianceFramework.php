<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComplianceFramework extends Model
{
    protected $fillable = [
        'tenant_id',
        'name',
        'abbreviation',
        'description',
        'version',
        'effective_date',
        'expiry_date',
        'active',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'expiry_date' => 'date',
        'active' => 'boolean',
    ];

    /**
     * Get the tenant that owns this framework.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get all requirements for this framework.
     */
    public function requirements(): HasMany
    {
        return $this->hasMany(ComplianceRequirement::class, 'framework_id');
    }
}