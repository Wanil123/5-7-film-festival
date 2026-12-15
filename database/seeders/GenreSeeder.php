<?php

namespace Database\Seeders;

use App\Models\Genre;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
            'image' => 'poorthings.jpg',
            'date' => Carbon::create('2024', '11', '18'),
            'color' => 'jaune'
        ]);

        Genre::factory()->create([
            'title' => 'Drame',
            'image' => 'thebrutalist.jpg',
            'date' => Carbon::create('2024', '11', '19'),
            'color' => 'rose'
        ]);

        Genre::factory()->create([
            'title' => 'Action',
            'image' => 'deadpoolwolverine.jpg',
            'date' => Carbon::create('2024', '11', '20'),
            'color' => 'rouge'
        ]);

        Genre::factory()->create([
            'title' => 'Sci-Fi',
            'image' => 'dunepart2.jpg',
            'date' => Carbon::create('2024', '11', '21'),
            'color' => 'bleu'
        ]);

        Genre::factory()->create([
            'title' => 'Horreur',
            'image' => 'hereditary.JPG',
            'date' => Carbon::create('2024', '11', '22'),
            'color' => 'vert'
        ]);
    }
}
