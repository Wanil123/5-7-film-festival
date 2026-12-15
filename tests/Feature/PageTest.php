<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageTest extends TestCase
{
    public function test_les_pages_publiques_repondent(): void
    {
        $this->get('/')->assertOk();
        $this->get('/festival')->assertOk();
        $this->get('/forfaits')->assertOk();
        $this->get('/actualites')->assertOk();
        $this->get('/programmation')->assertOk();
        $this->get('/connexion')->assertOk();
        $this->get('/programmation/movies/'.urlencode('Hereditary'))->assertOk();
    }

    public function test_un_film_inconnu_renvoie_404(): void
    {
        $this->get('/programmation/movies/'.urlencode('Film inexistant'))->assertNotFound();
    }

    public function test_les_anciennes_routes_de_programmation_n_existent_plus(): void
    {
        $admin = $this->utilisateur('admin');

        $this->actingAs($admin)->post('/programmation')->assertMethodNotAllowed();
        $this->actingAs($admin)->put('/programmation/1')->assertNotFound();
        $this->actingAs($admin)->delete('/programmation/1')->assertNotFound();
    }

    public function test_le_formulaire_de_contact_valide_le_courriel(): void
    {
        $this->post(route('contact.store'), [
            'fullname' => '',
            'email' => 'pas-un-courriel',
            'message' => '',
        ])->assertSessionHasErrors(['fullname', 'email', 'message']);
    }
}
