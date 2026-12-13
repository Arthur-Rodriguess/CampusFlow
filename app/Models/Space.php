<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'capacity', 'location'])]
#[Table('spaces')]
class Space extends Model
{
    // Model Relationships
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}