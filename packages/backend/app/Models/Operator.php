<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['first_name', 'last_name', 'is_active', 'external_id'])]
class Operator extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function qualifications(): HasMany
    {
        return $this->hasMany(Qualification::class, 'operator_id');
    }

    public function productionRecords(): HasMany
    {
        return $this->hasMany(ProductionRecord::class, 'operator_id');
    }

    public function fabricationRecords(): HasMany
    {
        return $this->hasMany(FabricationRecord::class, 'operator_id');
    }
}
