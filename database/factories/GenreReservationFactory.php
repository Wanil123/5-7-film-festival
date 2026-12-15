<?php

namespace Database\Factories;

use App\Models\Genre;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GenresReservations>
 */
class GenreReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'genre_id' => Genre::query()->inRandomOrder()->value('id'),
            'reservation_id' => Reservation::query()->inRandomOrder()->value('id'),
        ];
    }
}
