<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Package::factory()->create([
            'title' => 'Ciné-Évasion',
            'price' => '85',
            'description' => "Ayez l'accès à la programmation du genre de votre choix et explorez pendant une journée complète les différents films à l'affiche!",
            'opening' => '10',
            'ending' => '23',
            'note' => 'Frais supplémentaires de 10$ afin de participer au 5 à 7 du 5 : 7',
            'image' => 'package_1.webp',
        ]);

        Package::factory()->create([
            'title' => 'Duo-Cinéphile',
            'price' => '160',
            'description' => "Deux jours, deux fois plus de plaisir! Avec ce forfait, venez explorer deux genres de votre choix et ses différents films à l'affiche!",
            'opening' => '10',
            'ending' => '23',
            'note' => 'Frais supplémentaires de 10$ afin de participer au 5 à 7 du 5 : 7',
            'image' => 'package_2.webp',
        ]);

        Package::factory()->create([
            'title' => '5:7 VIP',
            'price' => '425',
            'description' => "Grâce à ce forfait, ayez accès à l'ensemble de ce que le festival a à vous offrir. Avec un accès aux 5 à 7, profitez au maximum de l'événement.",
            'opening' => '10',
            'ending' => '23',
            'note' => 'Accès aux 5 à 7 du 5 : 7 !',
            'image' => 'package_3.webp',
        ]);
    }
}
