<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['order_id', 'position', 'weight', 'profile'])]
class Part extends Model
{
    protected function casts(): array
    {
        return ['weight' => 'float'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function partQuantities(): HasMany
    {
        return $this->hasMany(PartQuantity::class, 'part_id');
    }

    public function fabricationRecords(): HasMany
    {
        return $this->hasMany(FabricationRecord::class, 'part_id');
    }
}
