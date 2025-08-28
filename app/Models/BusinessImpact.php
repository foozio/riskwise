<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessImpact extends Model
{
    protected $fillable = [
        'tenant_id',
        'process_name',
        'process_description',
        'rto_hours',
        'rpo_hours',
        'financial_impact_per_hour',
        'priority',
        'critical_resources',
        'dependencies',
    ];

    protected $casts = [
        'financial_impact_per_hour' => 'decimal:2',
        'priority' => 'integer',
    ];

    /**
     * Get the tenant that owns this business impact.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the priority label.
     */
    public function getPriorityLabelAttribute(): string
    {
        $priorities = [
            1 => 'Critical',
            2 => 'High',
            3 => 'Medium',
            4 => 'Low',
            5 => 'Very Low',
        ];

        return $priorities[$this->priority] ?? 'Unknown';
    }
}