<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskControlMapping extends Model
{
    protected $fillable = [
        'risk_id',
        'control_id',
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
     * Get the control for this mapping.
     */
    public function control(): BelongsTo
    {
        return $this->belongsTo(IsoControl::class);
    }
}