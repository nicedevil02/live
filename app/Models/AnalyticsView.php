<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsView extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'view_token',
        'scope',
        'path',
        'title',
        'visitor_hash',
        'session_hash',
        'user_id',
        'board_user_id',
        'referrer_host',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'device_type',
        'browser',
        'os',
        'duration_sec',
        'max_scroll_pct',
        'is_bounce',
        'view_date',
        'created_at',
    ];

    protected $casts = [
        'duration_sec'   => 'integer',
        'max_scroll_pct' => 'integer',
        'is_bounce'      => 'boolean',
        'created_at'     => 'datetime',
    ];
}
