<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'domain',
        'database',
        'settings',
        'active',
    ];

    protected $casts = [
        'settings' => 'array',
        'active' => 'boolean',
    ];

    /**
     * Get all users for this tenant.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all risks for this tenant.
     */
    public function risks(): HasMany
    {
        return $this->hasMany(Risk::class);
    }

    /**
     * Get all compliance frameworks for this tenant.
     */
    public function complianceFrameworks(): HasMany
    {
        return $this->hasMany(ComplianceFramework::class);
    }

    /**
     * Get all ISO controls for this tenant.
     */
    public function isoControls(): HasMany
    {
        return $this->hasMany(IsoControl::class);
    }

    /**
     * Get all business impacts for this tenant.
     */
    public function businessImpacts(): HasMany
    {
        return $this->hasMany(BusinessImpact::class);
    }

    /**
     * Get all incidents for this tenant.
     */
    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }

    /**
     * Get all action items for this tenant.
     */
    public function actionItems(): HasMany
    {
        return $this->hasMany(ActionItem::class);
    }

    /**
     * Get all documents for this tenant.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}