<?php

namespace Database\Factories;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgrammationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->text(),
            'image' => 'images/placeholder.svg',
            'genre_id' => Genre::query()->inRandomOrder()->value('id'),
        ];
    }
}
