<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'capacity', 'location', 'is_active'])]
#[Table('spaces')]
class Space extends Model
{
    protected function casts()
    {
        return [
            'is_active' => 'boolean'
        ];
    }
    // Model Relationships
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}