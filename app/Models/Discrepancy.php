<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Discrepancy extends Model
{
    protected $fillable = [
        'inventory_line_id',
        'type',
        'description',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
      'reviewed_at' => 'datetime',
    ];

    public function inventoryLine(): BelongsTo
    {
        return $this->belongsTo(InventoryLine::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class,'reviewed_by');
    }
}
