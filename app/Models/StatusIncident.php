<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusIncident extends Model
{
    protected $fillable = ['site_id', 'state_code', 'severity', 'status', 'summary', 'started_at', 'monitoring_started_at', 'monitoring_until', 'resolved_at', 'acknowledged_at', 'acknowledged_by_id', 'public_suppressed_at', 'public_suppressed_by_id', 'public_suppression_reason'];

    protected $casts = ['started_at' => 'datetime', 'monitoring_started_at' => 'datetime', 'monitoring_until' => 'datetime', 'resolved_at' => 'datetime', 'acknowledged_at' => 'datetime', 'public_suppressed_at' => 'datetime'];

    public function acknowledgedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by_id');
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function publicSuppressedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'public_suppressed_by_id');
    }

    public function outages(): HasMany
    {
        return $this->hasMany(Outage::class);
    }

    public function updates(): HasMany
    {
        return $this->hasMany(StatusIncidentUpdate::class);
    }
}
