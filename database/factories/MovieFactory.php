<?php

namespace Database\Factories;

use App\Models\Genre;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $filmImages = [
            'Hereditary' => 'hereditary.jpg',
            'The Babadook' => 'babadook.jpg',
            'It Follows' => 'itfollows.jpg',
            'A Quiet Place' => 'aquietplace.jpg',
            'The Witch' => 'thewitch.jpg',
            'Get Out' => 'getout.jpg',
            'Mad Max: Fury Road' => 'madmax.jpg',
            'John Wick' => 'johnwick.jpg',
            'Fast & Furious 7' => 'fastfurious7.jpg',
            'Fast & Furious 8' => 'fastfurious8.jpg',
            'Fast & Furious 9' => 'fastfurious9.jpg',
            'Die Hard' => 'diehard.jpg',
            'Gladiator' => 'gladiator.jpg',
            'The Dark Knight' => 'thedarkknight.jpg',
            'Terminator 2: Judgment Day' => 'terminator2.jpg',
            'Dune' => 'dune.jpg',
            'Blade Runner 2049' => 'bladerunner.jpg',
            'The Matrix' => 'matrix.jpg',
            'Star Wars: Episode IV - A New Hope' => 'starwars.jpg',
            'Inception' => 'inception.jpg',
            'Interstellar' => 'interstellar.jpg',
            'The Godfather' => 'godfather.jpg',
            'Schindler\'s List' => 'schindlerslist.jpg',
            '12 Years a Slave' => '12yearsaslave.jpg',
            'Forrest Gump' => 'forrestgump.jpg',
            'Joker' => 'joker.jpg',
            'Parasite' => 'parasite.jpg',
            'Superbad' => 'superbad.jpg',
            'The Hangover' => 'hangover.jpg',
            'Anchorman' => 'anchorman.jpg',
            'Step Brothers' => 'stepbrothers.jpg',
            'Zombieland' => 'zombieland.jpg',
            'The Grand Budapest Hotel' => 'grandbudapesthotel.jpg',
        ];

        $filmTitle = $this->faker->unique()->randomElement(array_keys($filmImages));

        return [
            'title' => $filmTitle,
            'schedule' => $this->faker->randomElement(['12:00', '14:00', '16:00', '18:00', '20:00', '22:00']),
            'release' => Carbon::create(rand(1990, 2024), rand(1, 12), rand(1, 28)),
            'description' => $this->faker->paragraph(),
            'image' => $filmImages[$filmTitle] ?? 'default.jpg',
            'director' => $this->faker->name(),
            'trailer_url' => $this->faker->url(),
            'length' => rand(80, 180),
            'country' => $this->faker->country(),
            'language' => $this->faker->languageCode(),
            'subtitle' => $this->faker->randomElement(['n/a', 'Français', 'Espagnol']),
            'genre_id' => Genre::inRandomOrder()->first()->id
        ];
    }
}
