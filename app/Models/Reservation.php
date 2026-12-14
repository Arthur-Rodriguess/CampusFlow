<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

#[Fillable(['participants', 'purpose', 'starts_at', 'ends_at'])]
#[Table('reservations')]
class Reservation extends Model
{
    #[Override]
    protected function casts()
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'participants' => 'integer'
        ];
    }
    // Model Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function space(): BelongsTo
    {
        return $this->belongsTo(Space::class);
    }

    public function reservationStatus(): BelongsTo
    {
        return $this->belongsTo(ReservationStatus::class);
    }

    public function reservationLogs(): HasMany
    {
        return $this->hasMany(ReservationLog::class);
    }
}
