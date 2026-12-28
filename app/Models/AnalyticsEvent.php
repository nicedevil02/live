<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'scope',
        'event_name',
        'path',
        'label',
        'visitor_hash',
        'user_id',
        'event_date',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}
