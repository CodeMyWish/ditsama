<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideotronRequest extends Model
{
    protected $fillable = [
        'name',
        'mode',
        'running_text',
        'running_text_2',
        'running_text_3',
        'name_2',
        'name_3',
        'video_url',
        'video_url_2',
        'video_url_3',
        'start_at',
        'end_at',
        'status',
        'rejection_reason',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'start_at'    => 'datetime',
        'end_at'      => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isPending(): bool { return $this->status === 'pending'; }
    public function isApproved(): bool { return $this->status === 'approved'; }
    public function isRejected(): bool { return $this->status === 'rejected'; }
    public function isSingle(): bool { return $this->mode === 'single'; }
    public function isPlaylist(): bool { return $this->mode === 'playlist'; }
}
