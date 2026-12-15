<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relation plusieurs-à-un avec le modèle Role
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Relation plusieurs-à-plusieurs avec le modèle Package
     */
    public function packages()
    {
        return $this->belongsToMany(Package::class, 'reservations');
    }

    /**
     * Relation un-à-plusieurs avec le modèle Reservation
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
