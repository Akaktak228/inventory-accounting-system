<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'department_id',
        'name',
        'location'
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function inventorySheets(): HasMany
    {
        return $this->hasMany(InventorySheet::class);
    }

    public function actualInventoryLines(): HasMany
    {
        return $this->hasMany(InventoryLines::class, 'actual_room_id');
    }

}
