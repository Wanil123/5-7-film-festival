<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'schedule',
        'release',
        'description',
        'image',
        'director',
        'trailer_url',
        'length',
        'country',
        'language',
        'subtitle',
        'genre_id',
    ];

    /**
     * Relation plusieurs-à-un avec le modèle Genre
     */
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    /**
     * Relation plusieurs-à-plusieurs avec le modèle Subgenre
     */
    public function subgenres()
    {
        return $this->belongsToMany(Subgenre::class);
    }

    // ???
    // protected $casts = [
    //     'release' => 'date',
    // ];
}
