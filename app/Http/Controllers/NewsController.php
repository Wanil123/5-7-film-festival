<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsRequest;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        return view('news.index', [
            'news' => News::orderBy('date', 'desc')->get(),
        ]);
    }

    public function show($id)
    {
        return view('news.show', [
            'newsItem' => News::findOrFail($id),
        ]);
    }

    public function indexAdmin()
    {
        $this->authorize('viewAny', News::class);

        return view('admin.actualites.index', [
            'news' => News::orderBy('date', 'desc')->get(),
        ]);
    }

    public function create()
    {
        $this->authorize('create', News::class);

        return view('admin.actualites.create');
    }

    public function store(NewsRequest $request)
    {
        $this->authorize('create', News::class);

        $data = $request->validated();

        $article = new News;
        $article->title = $data['title'];
        $article->text = $data['text'];
        $article->date = $data['date'];
        $article->image = $this->stockerImage($request->file('image'));
        $article->save();

        return redirect()
            ->route('admin.news')
            ->with('succes', 'L\'article a été créé avec succès!');
    }

    public function edit($id)
    {
        $article = News::findOrFail($id);
        $this->authorize('update', $article);

        return view('admin.actualites.edit', [
            'article' => $article,
        ]);
    }

    public function update(NewsRequest $request)
    {
        $data = $request->validated();
        $article = News::findOrFail($data['id']);
        $this->authorize('update', $article);

        $article->title = $data['title'];
        $article->text = $data['text'];
        $article->date = $data['date'];

        if ($request->hasFile('image')) {
            $this->supprimerImage($article->image);
            $article->image = $this->stockerImage($request->file('image'));
        }

        $article->save();

        return redirect()
            ->route('admin.news')
            ->with('succes', 'L\'article a été modifié avec succès!');
    }

    public function destroy(Request $request)
    {
        $article = News::findOrFail($request->integer('id'));
        $this->authorize('delete', $article);

        $this->supprimerImage($article->image);
        $article->delete();

        return redirect()
            ->route('admin.news')
            ->with('succes', 'L\'article a été supprimé!');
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
