<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventorySheet extends Model
{
    protected $fillable = [
        'number',
        'department_id',
        'room_id',
        'created_by',
        'status',
        'opened_at',
        'closed_at',
    ];

    protected $casts = [
      'opened_at' => 'datetime',
      'closed_at' => 'datetime',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(InventoryLine::class);
    }
}
