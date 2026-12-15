<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    /**
     * Relation plusieurs-à-plusieurs avec le modèle User
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'reservations');
    }

    /**
     * Relation un-à-plusieurs avec le modèle Reservation
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
