<?php

namespace Database\Seeders;

use App\Models\Genre;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::factory()->create([
            'title' => 'Comédie',
            'image' => 'poorthings.webp',
            'date' => Carbon::create(2027, 11, 17),
            'color' => 'jaune',
        ]);

        Genre::factory()->create([
            'title' => 'Drame',
            'image' => 'thebrutalist.webp',
            'date' => Carbon::create(2027, 11, 18),
            'color' => 'rose',
        ]);

        Genre::factory()->create([
            'title' => 'Action',
            'image' => 'deadpoolwolverine.webp',
            'date' => Carbon::create(2027, 11, 19),
            'color' => 'rouge',
        ]);

        Genre::factory()->create([
            'title' => 'Sci-Fi',
            'image' => 'dunepart2.webp',
            'date' => Carbon::create(2027, 11, 20),
            'color' => 'bleu',
        ]);

        Genre::factory()->create([
            'title' => 'Horreur',
            'image' => 'hereditary.webp',
            'date' => Carbon::create(2027, 11, 21),
            'color' => 'vert',
        ]);
    }
}
