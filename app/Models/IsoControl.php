<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IsoControl extends Model
{
    protected $fillable = [
        'tenant_id',
        'clause',
        'title',
        'description',
        'control_type',
        'implementation_status',
        'implementation_evidence',
        'implementation_date',
        'review_date',
        'effectiveness_rating',
    ];

    protected $casts = [
        'implementation_date' => 'date',
        'review_date' => 'date',
        'effectiveness_rating' => 'integer',
    ];

    /**
     * Get the tenant that owns this control.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get all risk mappings for this control.
     */
    public function riskMappings(): HasMany
    {
        return $this->hasMany(RiskControlMapping::class);
    }

    /**
     * Get all risks linked to this control.
     */
    public function risks()
    {
        return $this->belongsToMany(Risk::class, 'risk_control_mappings');
    }

    /**
     * Get the implementation status label.
     */
    public function getImplementationStatusLabelAttribute(): string
    {
        $statuses = [
            'planned' => 'Planned',
            'implemented' => 'Implemented',
            'operational' => 'Operational',
            'ineffective' => 'Ineffective',
        ];

        return $statuses[$this->implementation_status] ?? ucfirst($this->implementation_status);
    }

    /**
     * Get the effectiveness rating label.
     */
    public function getEffectivenessRatingLabelAttribute(): string
    {
        if (is_null($this->effectiveness_rating)) {
            return 'Not Rated';
        }

        $ratings = [
            1 => 'Very Poor',
            2 => 'Poor',
            3 => 'Average',
            4 => 'Good',
            5 => 'Excellent',
        ];

        return $ratings[$this->effectiveness_rating] ?? 'Unknown';
    }
}