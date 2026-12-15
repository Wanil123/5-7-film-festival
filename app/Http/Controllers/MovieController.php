<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovieRequest;
use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Movie::class);

        return view('admin.films.index', [
            'movies' => Movie::with('genre')->get(),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Movie::class);

        return view('admin.films.create', [
            'genres' => Genre::get(),
        ]);
    }

    public function store(MovieRequest $request)
    {
        $this->authorize('create', Movie::class);

        $data = $request->validated();

        $movie = new Movie;
        $this->remplir($movie, $data);
        $movie->image = $this->stockerImage($request->file('image'));
        $movie->save();

        return redirect()
            ->route('admin.movies')
            ->with('succes', 'Le film a été créé avec succès!');
    }

    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        $this->authorize('update', $movie);

        return view('admin.films.edit', [
            'genres' => Genre::all(),
            'movie' => $movie,
        ]);
    }

    public function update(MovieRequest $request)
    {
        $data = $request->validated();
        $movie = Movie::findOrFail($data['id']);
        $this->authorize('update', $movie);

        $this->remplir($movie, $data);

        if ($request->hasFile('image')) {
            $this->supprimerImage($movie->image);
            $movie->image = $this->stockerImage($request->file('image'));
        }

        $movie->save();

        return redirect()
            ->route('admin.movies')
            ->with('succes', 'Le film a été modifié avec succès!');
    }

    public function destroy(Request $request)
    {
        $movie = Movie::findOrFail($request->integer('id'));
        $this->authorize('delete', $movie);

        $this->supprimerImage($movie->image);
        $movie->delete();

        return redirect()
            ->route('admin.movies')
            ->with('succes', 'Le film a été supprimé!');
    }

    private function remplir(Movie $movie, array $data): void
    {
        $movie->title = $data['title'];
        $movie->schedule = $data['schedule'];
        $movie->release = $data['release'];
        $movie->description = $data['description'];
        $movie->director = $data['director'];
        $movie->trailer_url = $data['trailer_url'];
        $movie->length = $data['length'];
        $movie->country = $data['country'];
        $movie->language = $data['language'];
        $movie->subtitle = $data['subtitle'] ?: 'n/a';
        $movie->genre_id = $data['genre_id'];
    }

    private function stockerImage($fichier): string
    {
        return '/storage/'.$fichier->store('uploads', 'public');
    }

    private function supprimerImage(?string $chemin): void
    {
        if (! $chemin || ! str_starts_with($chemin, '/storage/uploads/')) {
            return;
        }

        Storage::disk('public')->delete(substr($chemin, strlen('/storage/')));
    }
}
