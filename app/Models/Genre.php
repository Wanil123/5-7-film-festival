<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    /**
     * Relation plusieurs-à-plusieurs avec le modèle Reservation.
     * Un genre peut être associé à plusieurs réservations.
     */
    public function reservations()
    {
        return $this->belongsToMany(Reservation::class);
    }

    /**
     * Relation un-à-plusieurs avec le modèle Programmation.
     * Un genre peut avoir plusieurs programmations.
     */
    public function programmations()
    {
        return $this->hasMany(Programmation::class);
    }

    /**
     * Relation un-à-plusieurs avec le modèle Movie.
     * Un genre peut contenir plusieurs films.
     */
    public function movies()
    {
        return $this->hasMany(Movie::class);
    }

    /**
     * Accesseur pour formater la date.
     * Usage dans une vue Blade : $genre->formatted_date
     *
     * @return string Date formatée en français.
     */
    public function getFormattedDateAttribute()
    {
        return Carbon::parse($this->date)->translatedFormat('d F Y');
    }
}
