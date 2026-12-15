<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    /**
     * Affiche la liste de films
     */
    public function index(){
        return view('admin.films.index', [
            'movies' => Movie::get()
        ]);
    }

    /**
     * Affiche le formulaire de création de film
     */
    public function create(){
        return view('admin.films.create', [
            'genres' => Genre::get()
        ]);
    }

    /**
     * Traite l'ajout d'un film
     *
     * @param Request $request
     */
    public function store(Request $request){
        // Validation
        $validates = $request->validate([
            "title" => "required|max:255",
            "schedule" => "required",
            "release" => "required",
            "description" => "required",
            "image" => "required",
            "director" => "required|max:255",
            "trailer_url" => "required",
            "length" => "required",
            "country" => "required|max:100",
            "language" => "required|max:100",
            "subtitle" => "max:100",
            "genre_id" => "required",
        ], [
            "title.required" => "Le titre est obligatoire",
            "title.max" => "Le titre ne peut dépasser un maximum de :max lettres ou chiffres",
            "schedule.required" => "L'horaire est obligatoire",
            "release.required" => "La sortie est obligatoire",
            "description.required" => "La description est obligatoire",
            "image.required" => "L'image est obligatoire",
            "director.required" => "Le réalisateur est obligatoire",
            "director.max" => "Le réalisateur ne peut dépasser un maximum de :max lettres ou chiffres",
            "trailer_url.required" => "La bande-annonce est obligatoire",
            "length.required" => "La durée est obligatoire",
            "country.required" => "Le pays est obligatoire",
            "country.max" => "Le pays ne peut dépasser un maximum de :max lettres ou chiffres",
            "language.required" => "La langue est obligatoire",
            "language.max" =>"La langue ne peut dépasser un maximum de :max lettres ou chiffres",
            "subtitle.max" =>"La langue de sous-titrage ne peut dépasser un maximum de :max lettres ou chiffres",
            "genre_id.required" => "Le genre est obligatoire"
        ]);

        $movie = new Movie();
        $movie->title = $validates["title"];
        $movie->schedule = $validates["schedule"];
        $movie->release = $validates["release"];
        $movie->description = $validates["description"];
        $movie->director = $validates["director"];

        Storage::putFile('public/uploads', $request->image);
        $movie->image = "/storage/uploads/" . $request->image->hashName();

        $movie->trailer_url = $validates["trailer_url"];
        $movie->length = $validates["length"];
        $movie->country = $validates["country"];
        $movie->language = $validates["language"];

        if(!$validates["subtitle"]) {
            $validates["subtitle"] = "n/a";
        }
        $movie->subtitle = $validates["subtitle"];

        $movie->genre_id = $validates["genre_id"];

        $movie->save();

        return redirect()
            ->route('admin.movies')
            ->with('succes', "Le film a été créé avec succès!");
    }

    /**
     * Affiche le formulaire de modification d'un film spécifique
     *
     * @param int $id
     */
    public function edit($id){
        return view('admin.films.edit', [
            "genres" => Genre::all(),
            "movie" => Movie::findOrFail($id)
        ]);
    }

    /**
     * Traite la modification d'un film
     *
     * @param Request $request
     */
    public function update(Request $request){
        // Validation
        $validates = $request->validate([
            "id" => "required",
            "title" => "required|max:255",
            "schedule" => "required",
            "release" => "required",
            "description" => "required",
            "image" => "required",
            "director" => "required|max:255",
            "trailer_url" => "required",
            "length" => "required",
            "country" => "required|max:100",
            "language" => "required|max:100",
            "subtitle" => "max:100",
            "genre_id" => "required",
        ], [
            "id" => "Le film n'existe pas",
            "title.required" => "Le titre est obligatoire",
            "title.max" => "Le titre ne peut dépasser un maximum de :max lettres ou chiffres",
            "schedule.required" => "L'horaire est obligatoire",
            "release.required" => "La sortie est obligatoire",
            "description.required" => "La description est obligatoire",
            "image.required" => "L'image est obligatoire",
            "director.required" => "Le réalisateur est obligatoire",
            "director.max" => "Le réalisateur ne peut dépasser un maximum de :max lettres ou chiffres",
            "trailer_url.required" => "La bande-annonce est obligatoire",
            "length.required" => "La durée est obligatoire",
            "country.required" => "Le pays est obligatoire",
            "country.max" => "Le pays ne peut dépasser un maximum de :max lettres ou chiffres",
            "language.required" => "La langue est obligatoire",
            "language.max" =>"La langue ne peut dépasser un maximum de :max lettres ou chiffres",
            "subtitle.max" =>"La langue de sous-titrage ne peut dépasser un maximum de :max lettres ou chiffres",
            "genre_id.required" => "Le genre est obligatoire"
        ]);

        $movie = Movie::findOrFail($validates["id"]);
        $movie->title = $validates["title"];
        $movie->schedule = $validates["schedule"];
        $movie->release = $validates["release"];
        $movie->description = $validates["description"];
        $movie->director = $validates["director"];

        Storage::putFile('public/uploads', $request->image);
        $movie->image = "/storage/uploads/" . $request->image->hashName();

        $movie->trailer_url = $validates["trailer_url"];
        $movie->length = $validates["length"];
        $movie->country = $validates["country"];
        $movie->language = $validates["language"];

        if(!$validates["subtitle"]) {
            $validates["subtitle"] = "n/a";
        }
        $movie->subtitle = $validates["subtitle"];

        $movie->genre_id = $validates["genre_id"];

        $movie->save();

        return redirect()
            ->route('admin.movies')
            ->with('succes', "Le film a été modifié avec succès!");
    }

    /**
     * Traite la suppression d'un film
     *
     * @param Request $request
     */
    public function destroy(Request $request){
        $movie = Movie::findOrFail($request->id);

        Movie::destroy($movie->id);

        return redirect()
            ->route('admin.movies')
            ->with('succes', 'Le film a été supprimé!');
    }
}
