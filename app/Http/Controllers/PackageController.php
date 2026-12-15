<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Package;

class PackageController extends Controller
{
    /**
     * Affiche la page de forfaits
     */
    public function index()
    {
        return view('forfaits.index', [
            'packages' => Package::all(),
            'genres' => Genre::all(),
        ]);
    }
}
