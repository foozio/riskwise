<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Risk extends Model
{
    protected $fillable = [
        'tenant_id',
        'user_id',
        'title',
        'description',
        'category',
        'likelihood',
        'impact',
        'status',
        'treatment_option',
        'treatment_plan',
        'review_date',
    ];

    protected $casts = [
        'review_date' => 'date',
    ];

    /**
     * Get the tenant that owns this risk.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the user that created this risk.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all compliance mappings for this risk.
     */
    public function complianceMappings(): HasMany
    {
        return $this->hasMany(RiskComplianceMapping::class);
    }

    /**
     * Get all compliance requirements linked to this risk.
     */
    public function complianceRequirements()
    {
        return $this->belongsToMany(ComplianceRequirement::class, 'risk_compliance_mappings');
    }

    /**
     * Get all control mappings for this risk.
     */
    public function controlMappings(): HasMany
    {
        return $this->hasMany(RiskControlMapping::class);
    }

    /**
     * Get all ISO controls linked to this risk.
     */
    public function isoControls()
    {
        return $this->belongsToMany(IsoControl::class, 'risk_control_mappings');
    }

    /**
     * Get all action items for this risk.
     */
    public function actionItems()
    {
        return $this->morphMany(ActionItem::class, 'actionable');
    }

    /**
     * Calculate the risk score.
     */
    public function getScoreAttribute(): int
    {
        return $this->likelihood * $this->impact;
    }

    /**
     * Get the risk level based on score.
     */
    public function getRiskLevelAttribute(): string
    {
        $score = $this->score;
        
        if ($score >= 16) {
            return 'critical';
        } elseif ($score >= 9) {
            return 'high';
        } elseif ($score >= 4) {
            return 'medium';
        } else {
            return 'low';
        }
    }
}