<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryItem extends Model
{
    protected $fillable = [
        'inventory_number',
        'name',
        'description',
        'room_id',
        'condition',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
