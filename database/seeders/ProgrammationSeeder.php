<?php

namespace Database\Seeders;

use App\Models\Programmation;
use Illuminate\Database\Seeder;

class ProgrammationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Programmation::factory(20)->create();
    }
}
