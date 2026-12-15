<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Affiche la page de réservations d'un utilisateur
     */
    public function index()
    {
        $id = auth()->user()->id;

        return view('client.client', [
            "reservations" => Reservation::where('user_id', '=', $id)->get()
        ]);
    }

    /**
     * Traite la réservation d'un forfait
     *
     * @param Request $request
     */
    public function reserve(Request $request)
    {
        // Package Ciné-Évasion
        if ($request["package_id"] == 1) {

            // Validation
            $validates = $request->validate([
                "package_id" => "required",
                "genre_id" => "required"
            ], [
                "package_id" => "Une erreur est survenue. Prends une pause et reviens plus tard :)",
                "genre_id" => "Une erreur est survenue. Prends une pause et reviens plus tard :)"
            ]);

            $reservation = new Reservation();
            $reservation->user_id = Auth::user()->id;
            $reservation->package_id = $validates["package_id"];

            $reservation->save();
            $reservation->genres()->attach($validates["genre_id"]);

        // Package Duo-Cinéphile
        } else if ($request["package_id"] == 2) {

            // Validation
            $validates = $request->validate([
                "package_id" => "required",
                "first_genre_id" => "required",
                "second_genre_id" => "required"
            ], [
                "package_id" => "Une erreur est survenue. Prends une pause et reviens plus tard :)",
                "first_genre_id" => "Une erreur est survenue. Prends une pause et reviens plus tard :)",
                "second_genre_id" => "Une erreur est survenue. Prends une pause et reviens plus tard :)"
            ]);

            $reservation = new Reservation();
            $reservation->user_id = Auth::user()->id;
            $reservation->package_id = $validates["package_id"];

            $reservation->save();
            $reservation->genres()->attach($validates["first_genre_id"]);
            $reservation->genres()->attach($validates["second_genre_id"]);

        // Package 5:7 VIP
        } else {
            // Validation
            $validates = $request->validate([
                "package_id" => "required",
            ], [
                "package_id" => "Une erreur est survenue. Prends une pause et reviens plus tard :)",
            ]);

            $reservation = new Reservation();
            $reservation->user_id = Auth::user()->id;
            $reservation->package_id = $validates["package_id"];

            $reservation->save();
        }

        // Redirection
        return redirect()
            ->route('packages.index')
            ->with('succes', "Votre forfait a été réservé!");
    }

    public function destroy(Request $request){
        $reservation = Reservation::findOrFail($request->id);

        Reservation::destroy($reservation->id);

        return redirect()
            ->route('client')
            ->with('succes', 'La réservation a été supprimé!');
    }
}
