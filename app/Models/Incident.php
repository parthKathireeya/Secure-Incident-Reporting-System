<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\IncidentStatus;
use App\Enums\IncidentPriority;
use App\Enums\IncidentCategory;

class Incident extends Model
{
    protected $fillable = [
        'user_id', 'assigned_to', 'title', 'description',
        'category', 'priority', 'status', 'evidence_path',
        'incident_date', 'resolved_at',
    ];

    protected $casts = [
        'incident_date' => 'date',
        'resolved_at'   => 'datetime',
        'status'        => IncidentStatus::class,
        'priority'      => IncidentPriority::class,
        'category'      => IncidentCategory::class,
    ];

    public function reporter(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function notifications(): HasMany { return $this->hasMany(Notification::class); }
    public function assignments(): HasMany { return $this->hasMany(IncidentAssignment::class); }
}
