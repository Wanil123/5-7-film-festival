<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programmation extends Model
{
    use HasFactory;

    /**
     * Relation plusieurs-à-un avec le modèle Genre.
     */
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}
