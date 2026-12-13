<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['participants', 'purpose', 'starts_at', 'ends_at'])]
#[Table('reservations')]
class Reservation extends Model
{
    
}
