<?php

namespace App\Http\Controllers;

use App\Models\Programmation;
use App\Models\Genre;
use App\Models\News;
use App\Models\Package;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    /**
     * Affiche la page d'accueil du site.
     */
    public function index()
    {
        return view('index', [
            'genres' => Genre::all(),
            'packages' => Package::all(),
            'news' => News::orderBy('date', 'desc')->limit(3)->get(),
        ]);
    }

    /**
     * Affiche la page du festival avec toutes les programmations.
     *
     */
    public function festival()
    {
        return view('festival.index');
    }
}
