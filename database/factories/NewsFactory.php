<?php

namespace Database\Factories;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\News>
 */
class NewsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $images = [
            'actu1.webp',
            'actu2.webp',
            'actu3.webp',
            'actu4.webp',
            'actu5.webp',
            'actu6.webp',
        ];

        return [
            'title' => $this->getRealNewsTitle(),
            'text' => $this->getRealNewsText(),
            'date' => Carbon::now(),
            'image' => $this->faker->randomElement($images),
        ];
    }

    private function getRealNewsTitle(): string
    {
        $titles = [
            "L'impact d'A24 sur le cinéma indépendant américain",
            'La science-fiction en pleine expansion : Dune 2 promet des surprises',
            "Les festivals de films en 2024 : à quoi s'attendre",
            'Marvel Studios face à la concurrence de DC en 2024',
            "Le cinéma français à l'international : un retour en force",
            'Festival de Cannes 2024 : les grands noms du cinéma attendus',
        ];

        return $this->faker->randomElement($titles);
    }

    private function getRealNewsText(): string
    {
        $texts = [

            "Depuis son apparition, A24 s'est rapidement imposée comme un acteur majeur du cinéma indépendant. Le studio est devenu célèbre pour ses productions uniques et audacieuses, qui rompent avec les conventions hollywoodiennes. Des films comme *Moonlight*, *Lady Bird* et *Uncut Gems* ont montré l'engagement d'A24 à soutenir des réalisateurs visionnaires. En 2024, A24 prévoit de continuer sur cette lancée avec une série de nouvelles productions ambitieuses, confirmant son statut de leader du cinéma indépendant à l'international. Des projets de collaboration avec des réalisateurs en herbe sont également à l'ordre du jour, offrant des opportunités aux talents émergents.",

            "Le film *Dune* de Denis Villeneuve, sorti en 2021, a été un immense succès, attirant l'attention pour son ambition visuelle et son scénario captivant. En 2024, la suite, *Dune 2*, promet d'élever encore la barre avec des scènes de bataille épiques, des effets visuels révolutionnaires et une narration encore plus riche. Ce deuxième volet poursuit l'histoire de Paul Atréides alors qu'il prend conscience de son destin sur la planète Arrakis. Les spectateurs peuvent s'attendre à des rebondissements intenses et à des performances d'acteurs encore plus impressionnantes, avec un casting renforcé par de nouveaux talents.",

            "L'année 2024 s'annonce exceptionnelle pour les festivals de films. Sundance, Cannes, Venise, et Toronto attireront une fois de plus les plus grandes stars du cinéma. Avec de nombreuses premières mondiales prévues, ces festivals offriront une vitrine de choix pour les films les plus attendus de l'année. En plus des habitués des tapis rouges, de nombreux films indépendants tenteront de capter l'attention du public et des critiques. Parmi les films en compétition, on trouve des œuvres qui traitent de thématiques comme le changement climatique, l'égalité des genres et les conflits sociaux, confirmant que le cinéma reste un moyen puissant de réflexion sur le monde actuel.",

            "Depuis plus d'une décennie, Marvel Studios domine le box-office mondial avec son univers cinématographique interconnecté. En 2024, la rivalité entre Marvel et DC Comics se renforce avec la sortie de nouvelles productions majeures. Marvel mise sur des films comme *Black Panther: Wakanda Forever* et *Doctor Strange* pour captiver les fans de super-héros. De son côté, DC continue de se concentrer sur des histoires plus sombres, avec la suite très attendue de *Joker* et le prochain volet de *The Batman*. La compétition entre ces deux géants du divertissement promet d'être féroce et passionnante pour les amateurs de super-héros.",

            "Le cinéma français vit un véritable renouveau à l'international. Avec des films qui abordent des sujets contemporains tout en préservant une esthétique singulière, le cinéma français revient sur le devant de la scène. Des réalisateurs comme Céline Sciamma (*Portrait de la jeune fille en feu*) et Ladj Ly (*Les Misérables*) portent fièrement les couleurs de la France dans les plus grands festivals mondiaux. En 2024, plusieurs films français sont pressentis pour être en compétition à Cannes, à Berlin et à Venise. Cette résurgence montre que le cinéma français, tout en respectant ses traditions, sait aussi s’adapter aux nouveaux défis contemporains.",

            "Le Festival de Cannes, l'un des événements les plus prestigieux du cinéma, célébrera en 2024 sa nouvelle édition avec une programmation encore plus diversifiée. Des réalisateurs de renom, des stars internationales et des nouveaux talents se réuniront sur la Croisette pour célébrer le meilleur du cinéma mondial. La compétition sera féroce pour décrocher la Palme d'Or, avec des films venant de tous les continents. Le festival de cette année mettra également en lumière le cinéma d'Asie et d'Afrique, donnant ainsi une plateforme à des voix souvent sous-représentées. Les festivaliers peuvent s'attendre à une édition spectaculaire, riche en découvertes et en surprises.",
        ];

        return $this->faker->randomElement($texts);
    }
}
