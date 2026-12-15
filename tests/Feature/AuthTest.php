<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_un_invite_est_renvoye_vers_la_connexion(): void
    {
        $this->get(route('admin.users'))->assertRedirect(route('connexion'));
        $this->get(route('client'))->assertRedirect(route('connexion'));
    }

    public function test_un_client_peut_se_connecter_et_pas_entrer_dans_l_admin(): void
    {
        $client = $this->utilisateur('client', ['email' => 'camille@example.com']);

        $this->post(route('connexion.authenticate'), [
            'email' => 'camille@example.com',
            'password' => 'password',
        ])->assertRedirect(route('client'));

        $this->assertAuthenticatedAs($client);

        $this->get(route('admin.movies'))->assertRedirect(route('index'));
    }

    public function test_un_admin_arrive_sur_les_membres(): void
    {
        $this->utilisateur('admin', ['email' => 'admin@example.com']);

        $this->post(route('connexion.authenticate'), [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect(route('admin.users'));
    }

    public function test_un_mauvais_mot_de_passe_reste_sur_la_connexion(): void
    {
        $this->utilisateur('client', ['email' => 'camille@example.com']);

        $this->post(route('connexion.authenticate'), [
            'email' => 'camille@example.com',
            'password' => 'pasbonpasbon',
        ])->assertSessionHas('erreur');

        $this->assertGuest();
    }

    public function test_l_inscription_cree_un_client(): void
    {
        $this->utilisateur('client');

        $this->post(route('registering.store'), [
            'firstname' => 'Nora',
            'lastname' => 'Diallo',
            'email' => 'nora@example.com',
            'password' => 'motdepasse',
            'confirm_password' => 'motdepasse',
        ])->assertRedirect(route('client'));

        $user = User::where('email', 'nora@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('client', $user->role->title);
        $this->assertAuthenticatedAs($user);
    }
}
