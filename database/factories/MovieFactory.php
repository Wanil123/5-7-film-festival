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
            'Hereditary' => 'hereditary.webp',
            'The Babadook' => 'babadook.webp',
            'It Follows' => 'itfollows.webp',
            'A Quiet Place' => 'aquietplace.webp',
            'The Witch' => 'thewitch.webp',
            'Get Out' => 'getout.webp',
            'Mad Max: Fury Road' => 'madmax.webp',
            'John Wick' => 'johnwick.webp',
            'Fast & Furious 7' => 'fastfurious7.webp',
            'Fast & Furious 8' => 'fastfurious8.webp',
            'Fast & Furious 9' => 'fastfurious9.webp',
            'Die Hard' => 'diehard.webp',
            'Gladiator' => 'gladiator.webp',
            'The Dark Knight' => 'thedarkknight.webp',
            'Terminator 2: Judgment Day' => 'terminator2.webp',
            'Dune' => 'dune.webp',
            'Blade Runner 2049' => 'bladerunner.webp',
            'The Matrix' => 'matrix.webp',
            'Star Wars: Episode IV - A New Hope' => 'starwars.webp',
            'Inception' => 'inception.webp',
            'Interstellar' => 'interstellar.webp',
            'The Godfather' => 'godfather.webp',
            'Schindler\'s List' => 'schindlerslist.webp',
            '12 Years a Slave' => '12yearsaslave.webp',
            'Forrest Gump' => 'forrestgump.webp',
            'Joker' => 'joker.webp',
            'Parasite' => 'parasite.webp',
            'Superbad' => 'superbad.webp',
            'The Hangover' => 'hangover.webp',
            'Anchorman' => 'anchorman.webp',
            'Step Brothers' => 'stepbrothers.webp',
            'Zombieland' => 'zombieland.webp',
            'The Grand Budapest Hotel' => 'grandbudapesthotel.webp',
        ];

        $filmTitle = $this->faker->unique()->randomElement(array_keys($filmImages));

        return [
            'title' => $filmTitle,
            'schedule' => $this->faker->randomElement(['12:00', '14:00', '16:00', '18:00', '20:00', '22:00']),
            'release' => Carbon::create(rand(1990, 2024), rand(1, 12), rand(1, 28)),
            'description' => $this->faker->paragraph(),
            'image' => $filmImages[$filmTitle] ?? 'default.webp',
            'director' => $this->faker->name(),
            'trailer_url' => $this->faker->url(),
            'length' => rand(80, 180),
            'country' => $this->faker->country(),
            'language' => $this->faker->languageCode(),
            'subtitle' => $this->faker->randomElement(['n/a', 'Français', 'Espagnol']),
            'genre_id' => Genre::query()->inRandomOrder()->value('id'),
        ];
    }
}
