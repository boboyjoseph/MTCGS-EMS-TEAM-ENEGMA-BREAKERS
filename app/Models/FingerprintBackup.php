<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FingerprintBackup extends Model
{
    protected $fillable = [
        'profile_type',
        'profile_id',
        'user_id',
        'branch_id',
        'employee_number',
        'first_name',
        'last_name',
        'fingerprint_template',
        'is_fingerprint_registered',
        'action',
        'reason',
        'backed_up_by',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'is_fingerprint_registered' => 'boolean',
    ];

    public function backedUpBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'backed_up_by');
    }
}
