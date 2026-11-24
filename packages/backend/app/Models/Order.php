<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['customer_id', 'name', 'due_date'])]
class Order extends Model
{
    protected function casts(): array
    {
        return ['due_date' => 'datetime'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function structures(): HasMany
    {
        return $this->hasMany(Structure::class, 'order_id');
    }

    public function parts(): HasMany
    {
        return $this->hasMany(Part::class, 'order_id');
    }
}
