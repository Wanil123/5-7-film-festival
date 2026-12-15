<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Package;
use App\Models\Reservation;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    public function test_un_client_ne_supprime_pas_la_reservation_d_un_autre(): void
    {
        $moi = $this->utilisateur('client');
        $autre = $this->utilisateur('client');
        $reservation = $this->reservationPour($autre);

        $this->actingAs($moi)
            ->post(route('reservation.destroy'), ['id' => $reservation->id])
            ->assertForbidden();

        $this->assertDatabaseHas('reservations', ['id' => $reservation->id]);
    }

    public function test_un_client_supprime_sa_reservation(): void
    {
        $moi = $this->utilisateur('client');
        $reservation = $this->reservationPour($moi);

        $this->actingAs($moi)
            ->from(route('client'))
            ->post(route('reservation.destroy'), ['id' => $reservation->id])
            ->assertRedirect(route('client'));

        $this->assertDatabaseMissing('reservations', ['id' => $reservation->id]);
    }

    public function test_un_invite_ne_reserve_pas(): void
    {
        $this->post(route('reservation.reserve'), ['package_id' => 1])
            ->assertRedirect(route('connexion'));
    }

    public function test_un_client_reserve_une_journee(): void
    {
        $client = $this->utilisateur('client');
        $genre = Genre::factory()->create([
            'title' => 'Horreur',
            'image' => 'hereditary.webp',
            'date' => '2027-11-21',
            'color' => 'vert',
        ]);
        $package = Package::factory()->create([
            'title' => 'Ciné-Évasion',
            'price' => 85,
            'description' => 'Une journée',
            'opening' => 10,
            'ending' => 23,
            'note' => 'Note',
            'image' => 'package_1.webp',
        ]);

        $this->actingAs($client)
            ->post(route('reservation.reserve'), [
                'package_id' => $package->id,
                'genre_id' => $genre->id,
            ])
            ->assertRedirect(route('packages.index'));

        $this->assertDatabaseHas('reservations', [
            'user_id' => $client->id,
            'package_id' => $package->id,
        ]);
    }

    private function reservationPour($user): Reservation
    {
        $package = Package::factory()->create([
            'title' => 'Solo '.$user->id,
            'price' => 85,
            'description' => 'Une journée',
            'opening' => 10,
            'ending' => 23,
            'note' => 'Note',
            'image' => 'package_1.webp',
        ]);

        $reservation = new Reservation;
        $reservation->user_id = $user->id;
        $reservation->package_id = $package->id;
        $reservation->save();

        return $reservation;
    }
}
