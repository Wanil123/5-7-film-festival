<?php

namespace App\Http\Controllers;

use App\Models\Genre;

class ProgrammationController extends Controller
{
    /**
     * Affiche la liste des films
     */
    public function index()
    {
        return view('programmation.index', [
            'movies' => $this->films(),
            'genres' => Genre::all(),
            'filteredGenre' => null,
        ]);
    }

    /**
     * Filtre les films par genre
     */
    public function filterByGenre($title)
    {
        $movies = [];
        $filteredGenre = null;

        foreach ($this->donnees() as $genreData) {
            if ($genreData['genre'] === $title) {
                $filteredGenre = $genreData['genre'];
                $movies = $this->avecGenre($genreData);
                break;
            }
        }

        return view('programmation.index', [
            'movies' => $movies,
            'genres' => Genre::all(),
            'filteredGenre' => $filteredGenre,
        ]);
    }

    /**
     * Affiche les détails d'un film et des films similaires
     */
    public function show($title)
    {
        $title = urldecode($title);
        $movie = null;
        $currentGenre = null;
        $similarMovies = [];

        foreach ($this->donnees() as $genreData) {
            foreach ($genreData['films'] as $film) {
                if (urldecode($film['title']) === $title) {
                    $movie = $film;
                    $movie['genre'] = $genreData['genre'];
                    $currentGenre = $genreData['genre'];
                    break 2;
                }
            }
        }

        if (! $movie) {
            abort(404);
        }

        foreach ($this->donnees() as $genreData) {
            if ($genreData['genre'] !== $currentGenre) {
                continue;
            }

            foreach ($genreData['films'] as $film) {
                if ($film['title'] === $title) {
                    continue;
                }

                $film['genre'] = $genreData['genre'];
                $similarMovies[] = $film;
            }
        }

        return view('programmation.show', [
            'movie' => $movie,
            'currentGenre' => $currentGenre,
            'genres' => Genre::all(),
            'similarMovies' => array_slice($similarMovies, 0, 4),
            'embedUrl' => $this->embedYoutube($movie['trailer_url'] ?? null),
        ]);
    }

    private function donnees(): array
    {
        $json = file_get_contents(database_path('data/films.json'));
        $data = json_decode($json, true);

        return is_array($data) ? $data : [];
    }

    private function films(): array
    {
        $movies = [];

        foreach ($this->donnees() as $genreData) {
            foreach ($this->avecGenre($genreData) as $film) {
                $movies[] = $film;
            }
        }

        return $movies;
    }

    private function avecGenre(array $genreData): array
    {
        $films = [];

        foreach ($genreData['films'] as $film) {
            $film['genre'] = $genreData['genre'];
            $films[] = $film;
        }

        return $films;
    }

    /**
     * On n'embarque que les bandes-annonces YouTube.
     */
    private function embedYoutube(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $parts = parse_url($url);
        $host = $parts['host'] ?? '';

        if (! in_array($host, ['www.youtube.com', 'youtube.com', 'youtu.be'], true)) {
            return null;
        }

        if ($host === 'youtu.be') {
            $id = trim($parts['path'] ?? '', '/');

            return $id !== '' ? 'https://www.youtube-nocookie.com/embed/'.$id : null;
        }

        parse_str($parts['query'] ?? '', $query);
        $id = $query['v'] ?? '';

        if (! preg_match('/^[A-Za-z0-9_-]{6,}$/', $id)) {
            return null;
        }

        return 'https://www.youtube-nocookie.com/embed/'.$id;
    }
}
