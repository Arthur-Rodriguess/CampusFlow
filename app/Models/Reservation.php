<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['participants', 'purpose', 'starts_at', 'ends_at'])]
#[Table('reservations')]
class Reservation extends Model
{
    // Model Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function space()
    {
        return $this->belongsTo(Space::class);
    }

    public function reservationStatus()
    {
        return $this->belongsTo(ReservationStatus::class);
    }

    public function reservationLogs()
    {
        return $this->hasMany(ReservationLog::class);
    }
}
