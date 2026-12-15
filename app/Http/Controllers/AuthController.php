<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Affiche la page de connexion

     */
    public function connect()
    {
        return view('auth.connexion');
    }

    /**
     * Traite la connexion d'un utilisateur
     *
     * @param Request $request
     */
    public function authenticate(Request $request)
    {

        // Validation
        $validates = $request->validate([
            "email" => "required|email",
            "password" => "required|min:8"
        ], [
            "email.required" => "Le courriel est obligatoire",
            "email.email" => "Le courriel doit avoir un format valide",
            "password.required" => "Le mot de passe est requis",
            "password.min" => "Le mot de passe doit avoir un minimum de :min lettres ou chiffres"
        ]);

        if (! Auth::attempt($validates)) {
            return back()
                ->with('erreur', 'Les informations fournies sont invalides. Réessayez.');
        }

        $request->session()->regenerate();
        return redirect()
            ->route(Auth::user()->role_id === 2 ? 'admin.users' : 'client');

    }

    /**
     * Affiche la page d'inscription
     */
    public function register()
    {
        return view('auth.registering');
    }

    /**
     * Traite l'ajout d'un compte client
     *
     * @param Request $request
     */
    public function store(Request $request)
    {

        // Validation
        $validates = $request->validate([
            "firstname" => "required|max:255",
            "lastname" => "required|max:255",
            "email" => "required|unique:users,email|email",
            "password" => "required|min:8",
            "confirm_password" => "required|same:password"
        ], [
            "firstname.required" => "Le prénom est requis",
            "firstname.max" => "Le prénom doit avoir un maximum de :max caractères",
            "lastname.required" => "Le nom est requis",
            "lastname.max" => "Le nom doit avoir un maximum de :max caractères",
            "email.required" => "Le courriel est requis",
            "email.unique" => "Le courriel fourni existe déjà. Choisissez-en un autre.",
            "email.email" => "Le courriel doit avoir un format valide",
            "password.required" => "Le mot de passe est requis",
            "password.min" => "Le mot de passe doit avoir une longueur de :min caractères",
            "confirm_password.required" => "La confirmation du mot de passe est requise",
            "confirm_password.same" => "Le mot de passe n'a pu être confirmé"
        ]);

        $user = new User();
        $user->firstname = $validates["firstname"];
        $user->lastname = $validates["lastname"];
        $user->email = $validates["email"];
        $user->password = Hash::make($validates["password"]);
        $user->role_id = 1;

        $user->save();

        Auth::login($user);

        return redirect()
            ->route('client');
    }

    /**
     * Traite la déconnexion d'un compte
     *
     * @param Request $request
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('connexion');
    }
}
