<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskComplianceMapping extends Model
{
    protected $fillable = [
        'risk_id',
        'requirement_id',
        'justification',
    ];

    /**
     * Get the risk for this mapping.
     */
    public function risk(): BelongsTo
    {
        return $this->belongsTo(Risk::class);
    }

    /**
     * Get the requirement for this mapping.
     */
    public function requirement(): BelongsTo
    {
        return $this->belongsTo(ComplianceRequirement::class);
    }
}