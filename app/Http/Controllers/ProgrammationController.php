<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class ProgrammationController extends Controller
{
    /**
     * Affiche la liste des films
     */
    public function index()
    {
        $json = file_get_contents(database_path('data/films.json'));
        $data = json_decode($json, true);
        $movies = [];
        foreach ($data as $genreData) {
            foreach ($genreData['films'] as $film) {
                $movies[] = $film;
            }
        }
        $genres = Genre::all();

        return view('programmation.index', [
            'movies' => $movies,
            'genres' => $genres,
            'filteredGenre' => null,
        ]);
    }
    /**
     * Filtre les films par genre
     */
    public function filterByGenre($title)
    {
        $json = file_get_contents(database_path('data/films.json'));
        $data = json_decode($json, true);
        $filteredGenre = null;
        $movies = [];
        foreach ($data as $genreData) {
            if ($genreData['genre'] === $title) {
                $filteredGenre = $genreData['genre'];
                $movies = $genreData['films'];
                break;
            }
        }
        $genres = Genre::all();
        return view('programmation.index', [
            'movies' => $movies,
            'genres' => $genres,
            'filteredGenre' => $filteredGenre,
        ]);
    }
    /**
     * Affiche les détails d'un film et des films similaires
     */
    public function show($title)
    {
        $json = file_get_contents(base_path('database/data/films.json'));
        $data = json_decode($json, true);
        if (!$data) {
            return back()->withErrors('Unable to load film data.');
        }
        $movie = null;
        $currentGenre = null;
        foreach ($data as $genreData) {
            foreach ($genreData['films'] as $film) {
                if (urldecode($film['title']) === urldecode($title)) {
                    $movie = $film;
                    $currentGenre = $genreData['genre'];
                    break 2;
                }
            }
        }
        $similarMovies = [];
        foreach ($data as $genreData) {
            if ($genreData['genre'] === $currentGenre) {
                foreach ($genreData['films'] as $film) {
                    if ($film['title'] !== $title) {
                        $similarMovies[] = $film;
                    }
                }
                break;
            }
        }
        return view('programmation.show', [
            'movie' => $movie,
            'currentGenre' => $currentGenre,
            'genres' => Genre::all(),
            'similarMovies' => $similarMovies,
        ]);
    }
}
