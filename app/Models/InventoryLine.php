<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryLine extends Model
{
    protected $fillable = [
        'inventory_sheet_id',
        'inventory_item_id',
        'inventory_number_snapshot',
        'item_name_snapshot',
        'accounting_room_snapshot',
        'actual_room_id',
        'presence_status',
        'inspection_status',
        'condition',
        'version',
        'inspected_by',
        'inspected_at',
    ];

    protected $casts = [
        'version' => 'integer',
        'inspected_at' => 'datetime',
    ];

    public function inventorySheet(): BelongsTo
    {
        return $this->belongsTo(InventorySheet::class);
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }

    public function actualRoom(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'actual_room_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }

    public function discrepancies(): HasMany
    {
        return $this->hasMany(Discrepancy::class);
    }
}
