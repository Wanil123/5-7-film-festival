<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subgenre extends Model
{
    use HasFactory;

    /**
     * Relation plusieurs-à-plusieurs avec le modèle Movie
     */
    public function movies()
    {
        return $this->belongsToMany(Movie::class);
    }
}
