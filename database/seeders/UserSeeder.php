<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Package;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Comptes de démo. Le mot de passe est en clair ici :
     * le cast "hashed" du modèle User s'occupe de le hasher.
     * Les valeurs viennent de .env (DEMO_ADMIN_* et DEMO_CLIENT_*).
     */
    public function run(): void
    {
        User::factory(10)->create();

        $adminRole = Role::where('title', 'admin')->value('id');
        $clientRole = Role::where('title', 'client')->value('id');

        User::factory()->create([
            'firstname' => 'Alex',
            'lastname' => 'Admin',
            'email' => env('DEMO_ADMIN_EMAIL', 'admin@labest.test'),
            'password' => env('DEMO_ADMIN_PASSWORD', 'password'),
            'role_id' => $adminRole,
        ]);

        $client = User::factory()->create([
            'firstname' => 'Camille',
            'lastname' => 'Martin',
            'email' => env('DEMO_CLIENT_EMAIL', 'client@labest.test'),
            'password' => env('DEMO_CLIENT_PASSWORD', 'password'),
            'role_id' => $clientRole,
        ]);

        $package = Package::where('title', 'Ciné-Évasion')->first();
        $genre = Genre::query()->first();

        if ($package && $genre) {
            $reservation = new Reservation;
            $reservation->user_id = $client->id;
            $reservation->package_id = $package->id;
            $reservation->save();
            $reservation->genres()->attach($genre->id);
        }
    }
}
