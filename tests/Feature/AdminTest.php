<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    public function test_un_admin_ajoute_un_film_avec_une_image(): void
    {
        Storage::fake('public');

        $admin = $this->utilisateur('admin');
        $genre = $this->genre();

        $this->actingAs($admin)
            ->post(route('movie.store'), $this->film($genre->id, UploadedFile::fake()->image('affiche.jpg')))
            ->assertRedirect(route('admin.movies'));

        $this->assertDatabaseHas('movies', ['title' => 'Affiche test']);
        Storage::disk('public')->assertExists(
            str_replace('/storage/', '', Movie::first()->image)
        );
    }

    public function test_un_fichier_qui_n_est_pas_une_image_est_refuse(): void
    {
        Storage::fake('public');

        $admin = $this->utilisateur('admin');
        $genre = $this->genre();
        $fichier = UploadedFile::fake()->create('script.php', 20, 'application/x-php');

        $this->actingAs($admin)
            ->post(route('movie.store'), $this->film($genre->id, $fichier))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('movies', 0);
    }

    public function test_un_client_ne_cree_pas_de_film(): void
    {
        $client = $this->utilisateur('client');

        $this->actingAs($client)
            ->get(route('movie.create'))
            ->assertRedirect(route('index'));
    }

    public function test_un_admin_ne_se_supprime_pas(): void
    {
        $admin = $this->utilisateur('admin');

        $this->actingAs($admin)
            ->from(route('admin.users'))
            ->post(route('user.destroy'), ['id' => $admin->id])
            ->assertRedirect(route('admin.users'))
            ->assertSessionHas('erreur');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    private function genre(): Genre
    {
        return Genre::factory()->create([
            'title' => 'Horreur',
            'image' => 'hereditary.webp',
            'date' => '2027-11-21',
            'color' => 'vert',
        ]);
    }

    private function film(int $genreId, UploadedFile $image): array
    {
        return [
            'title' => 'Affiche test',
            'schedule' => '20:00',
            'release' => '2024-03-20',
            'description' => 'Un film de test.',
            'image' => $image,
            'director' => 'Quelqu\'un',
            'trailer_url' => 'https://www.youtube.com/watch?v=V6wWKNij_1M',
            'length' => 100,
            'country' => 'Canada',
            'language' => 'Français',
            'subtitle' => 'n/a',
            'genre_id' => $genreId,
        ];
    }
}
