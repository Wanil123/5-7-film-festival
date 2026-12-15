<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /**
     * Affiche la liste des actualités.
     */
    public function index()
    {
        return view('news.index', [
            'news' => News::all(),
        ]);
    }

    /**
     * Affiche une actualité spécifique.
     */
    public function show($id)
    {
        return view('news.show', [
            'newsItem' => News::findOrFail($id),
        ]);
    }

    /**
     * Affiche la liste des actualités dans la page admin
     */
    public function indexAdmin()
    {
        return view('admin.actualites.index', [
            'news' => News::all()
        ]);
    }

    /**
     * Affiche le formulaire de création d'un article
     */
    public function create()
    {
        return view('admin.actualites.create');
    }

    /**
     * Traite la création d'un article
     *
     * @param Request $request
     */
    public function store(Request $request)
    {
        // Validation
        $validates = $request->validate([
            "title" => "required|max:255",
            "text" => "required",
            "date" => "required",
            "image" => "required"
        ], [
            "title.required" => "Le titre est obligatoire",
            "title.max" => "Le titre ne peut dépasser un maximum de :max lettres ou chiffres",
            "text.required" => "Le texte est obligatoire",
            "date.required" => "La date est obligatoire",
            "image.required" => "L'image est obligatoire"
        ]);

        $article = new News();
        $article->title = $validates["title"];
        $article->text = $validates["text"];
        $article->date = $validates["date"];

        Storage::putFile('public/uploads', $request->image);
        $article->image = "/storage/uploads/" . $request->image->hashName();

        $article->save();

        return redirect()
            ->route('admin.news')
            ->with('succes', "L'article a été créé avec succès!");
    }

    /**
     * Affiche le formulaire de modification d'un article spécifique
     *
     * @param int $id
     */
    public function edit($id)
    {
        return view('admin.actualites.edit', [
            "article" => News::findOrFail($id)
        ]);
    }

    /**
     * Traite la modification d'un article spécifique
     *
     * @param Request $request
     */
    public function update(Request $request)
    {
        // Validation
        $validates = $request->validate([
            "id" => "required",
            "title" => "required|max:255",
            "text" => "required",
            "date" => "required",
            "image" => "required"
        ], [
            "id" => "L'article n'existe pas",
            "title.required" => "Le titre est obligatoire",
            "title.max" => "Le titre ne peut dépasser un maximum de :max lettres ou chiffres",
            "text.required" => "Le texte est obligatoire",
            "date.required" => "La date est obligatoire",
            "image.required" => "L'image est obligatoire"
        ]);

        $article = News::findOrFail($validates["id"]);
        $article->title = $validates["title"];
        $article->text = $validates["text"];
        $article->date = $validates["date"];

        Storage::putFile('public/uploads', $request->image);
        $article->image = "/storage/uploads/" . $request->image->hashName();

        $article->save();

        return redirect()
            ->route('admin.news')
            ->with('succes', "L'article a été modifié avec succès!");
    }

    /**
     * Traite la suppression d'un article
     *
     * @param Request $request
     */
    public function destroy(Request $request)
    {
        $article = News::findOrFail($request->id);

        News::destroy($article->id);

        return redirect()
            ->route('admin.news')
            ->with('succes', "L'article a été supprimé!");
    }
}
