<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Videotron extends Model
{
    protected $fillable = [
        'name',
        'video_url',
        'running_text',
        'mode',
        'status',
        'is_active',
        'playlist_order',
        'start_at',
        'end_at',
        'last_ping',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'last_ping' => 'datetime',
    ];
}
