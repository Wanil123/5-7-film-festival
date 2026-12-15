<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PackageSeeder::class,
            SubgenreSeeder::class,
            GenreSeeder::class,
            UserSeeder::class,
            ReservationSeeder::class,
            GenreReservationSeeder::class,
            MovieSeeder::class,
            ProgrammationSeeder::class,  // Remplace ActivitySeeder
            NewsSeeder::class,
        ]);
    }
}
