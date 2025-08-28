<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Incident extends Model
{
    protected $fillable = [
        'tenant_id',
        'user_id',
        'title',
        'description',
        'category',
        'status',
        'priority',
        'impact',
        'occurred_at',
        'resolved_at',
        'resolution_notes',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    /**
     * Get the tenant that owns this incident.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the user that created this incident.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all action items for this incident.
     */
    public function actionItems(): MorphMany
    {
        return $this->morphMany(ActionItem::class, 'actionable');
    }

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute(): string
    {
        $statuses = [
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
        ];

        return $statuses[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Get the priority label.
     */
    public function getPriorityLabelAttribute(): string
    {
        $priorities = [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            'critical' => 'Critical',
        ];

        return $priorities[$this->priority] ?? ucfirst($this->priority);
    }

    /**
     * Get the impact label.
     */
    public function getImpactLabelAttribute(): string
    {
        $impacts = [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            'critical' => 'Critical',
        ];

        return $impacts[$this->impact] ?? ucfirst($this->impact);
    }
}