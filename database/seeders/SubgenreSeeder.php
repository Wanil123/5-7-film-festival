<?php

namespace Database\Seeders;

use App\Models\Subgenre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubgenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Subgenre::factory(10)->create();
    }
}
