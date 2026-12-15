<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
     */
    public function authenticate(LoginRequest $request)
    {
        $validates = $request->safe()->only(['email', 'password']);

        if (! Auth::attempt($validates)) {
            return back()
                ->with('erreur', 'Les informations fournies sont invalides. Réessayez.');
        }

        $request->session()->regenerate();

        return redirect()
            ->route(Auth::user()->can('admin') ? 'admin.users' : 'client');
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
     */
    public function store(RegisterRequest $request)
    {
        $validates = $request->validated();

        $user = new User;
        $user->firstname = $validates['firstname'];
        $user->lastname = $validates['lastname'];
        $user->email = $validates['email'];
        $user->password = $validates['password'];
        $user->role_id = Role::where('title', 'client')->value('id');
        $user->save();

        Auth::login($user);

        return redirect()->route('client');
    }

    /**
     * Traite la déconnexion d'un compte
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('connexion');
    }
}
