<?php

namespace Database\Factories;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgrammationFactory extends Factory
{
    public function definition(): array
    {
        $genres = ['action', 'comedie', 'drame', 'horreur', 'scifi'];
        $selectedGenre = $this->faker->randomElement($genres);

        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->text(),
            'image' => "images/programmations/{$selectedGenre}.jpg", // Associe l'image en fonction du genre
            'genre_id' => Genre::inRandomOrder()->first()->id,
        ];
    }
}
