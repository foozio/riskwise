<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComplianceRequirement extends Model
{
    protected $fillable = [
        'framework_id',
        'clause',
        'title',
        'description',
        'frequency',
    ];

    /**
     * Get the framework that owns this requirement.
     */
    public function framework(): BelongsTo
    {
        return $this->belongsTo(ComplianceFramework::class);
    }

    /**
     * Get all risk mappings for this requirement.
     */
    public function riskMappings(): HasMany
    {
        return $this->hasMany(RiskComplianceMapping::class);
    }

    /**
     * Get all risks linked to this requirement.
     */
    public function risks()
    {
        return $this->belongsToMany(Risk::class, 'risk_compliance_mappings');
    }
}