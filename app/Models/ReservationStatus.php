<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('reservation_statuses')]
#[Fillable(['name'])]
class ReservationStatus extends Model
{
    // Model Relationships
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}