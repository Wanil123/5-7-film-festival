<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroyReservationRequest;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;

class ReservationController extends Controller
{
    /**
     * Affiche la page de réservations d'un utilisateur
     */
    public function index()
    {
        $id = auth()->user()->id;

        return view('client.client', [
            'reservations' => Reservation::with(['package', 'genres'])
                ->where('user_id', $id)
                ->get(),
        ]);
    }

    /**
     * Traite la réservation d'un forfait
     */
    public function reserve(StoreReservationRequest $request)
    {
        $data = $request->validated();
        $packageId = (int) $data['package_id'];

        $reservation = new Reservation;
        $reservation->user_id = $request->user()->id;
        $reservation->package_id = $packageId;
        $reservation->save();

        if ($packageId === 1) {
            $reservation->genres()->attach($data['genre_id']);
        } elseif ($packageId === 2) {
            $reservation->genres()->attach([
                $data['first_genre_id'],
                $data['second_genre_id'],
            ]);
        }

        return redirect()
            ->route('packages.index')
            ->with('succes', 'Votre forfait a été réservé!');
    }

    public function destroy(DestroyReservationRequest $request)
    {
        $reservation = Reservation::findOrFail($request->validated('id'));

        $this->authorize('delete', $reservation);

        $reservation->delete();

        return back()->with('succes', 'La réservation a été supprimée.');
    }
}
