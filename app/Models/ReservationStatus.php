<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('reservation_statuses')]
class ReservationStatus extends Model
{
    // Model Relationships
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}