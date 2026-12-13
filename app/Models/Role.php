<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description'])]
#[Table('roles')]
class Role extends Model
{
    // Model Relationships
    public function users()
    {
        return $this->hasMany(User::class);
    }
}