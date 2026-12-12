<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CalendarEvent extends Model
{
    protected $fillable = [
        'title',
        'description',
        'event_date',
        'start_time',
        'end_time',
        'event_type',
        'created_by',
        'branch_id',
        'approval_status',
        'approved_by',
        'approved_at'
    ];

    protected $casts = [
        'event_date' => 'date',
        'approved_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function branches(): BelongsToMany
    {
        return $this->belongsToMany(Branch::class, 'calendar_event_branch')
            ->withTimestamps();
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeActivities($query)
    {
        return $query->where('event_type', 'activity');
    }

    public function scopeHolidays($query)
    {
        return $query->where('event_type', 'holiday');
    }

    public function scopeSuspensions($query)
    {
        return $query->where('event_type', 'suspension');
    }

    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
    }

    public function scopeForBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeVisibleToBranch($query, ?int $branchId)
    {
        return $query->where(function ($visibility) use ($branchId) {
            $visibility->where(function ($global) {
                $global->whereNull('branch_id')->whereDoesntHave('branches');
            });

            if ($branchId !== null) {
                $visibility->orWhere('branch_id', $branchId)
                    ->orWhereHas('branches', fn ($branches) => $branches->whereKey($branchId));
            }
        });
    }

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', now()->toDateString());
    }
}
