<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
    ];

    /**
     * Relation plusieurs-à-plusieurs avec le modèle Genre
     */
    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }

    /**
     * Relation plusieurs-à-un avec le modèle Package
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Relation plusieurs-à-un avec le modèle User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
