<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisplayItem extends Model
{
    public const MAX_HIGHLIGHTED_ITEMS = 3;

    protected $table = 'display_items';
    protected $fillable = [
        'user_id',
        'key',
        'label',
        'enabled',
        'order',
        'is_highlighted',
    ];
    protected $casts = [
        'enabled' => 'boolean',
        'is_highlighted' => 'boolean',
    ];
}
