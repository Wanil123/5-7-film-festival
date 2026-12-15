<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    /**
     * Affiche la liste de User
     */
    public function index()
    {
        return view('admin.membres.index', [
            "users" => User::all()
        ]);
    }

    /**
     * Affiche un utilisateur spécifique
     *
     * @param int $id
     */
    public function show($id)
    {
        return view('admin.membres.show', [
            "reservations" => Reservation::where('user_id', '=', $id)->get(),
        ]);
    }

    /**
     * Affiche le formulaire de création de membre
     */
    public function create()
    {
        return view('admin.membres.create', [
            "roles" => Role::all()
        ]);
    }

    /**
     * Traite l'ajout d'un membre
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
            "confirm_password" => "required|same:password",
            "role_id" => "required"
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
            "confirm_password.same" => "Le mot de passe n'a pu être confirmé",
            "role_id.required" => "Le rôle est requis"
        ]);

        $user = new User();
        $user->firstname = $validates["firstname"];
        $user->lastname = $validates["lastname"];
        $user->email = $validates["email"];
        $user->password = Hash::make($validates["password"]);
        $user->role_id = $validates["role_id"];

        $user->save();

        return redirect()
            ->route('admin.users')
            ->with('succes', "Le membre a été ajouté!");
    }

    /**
     * Affiche le formulaire de modification de membre
     */
    public function edit($id)
    {
        return view('admin.membres.edit', [
            "roles" => Role::all(),
            "user" => User::findOrFail($id)
        ]);
    }

    /**
     * Traite la modification d'un membre spécifique
     *
     * @param Request $request
     */
    public function update(Request $request)
    {
        $validates = $request->validate([
            "id" => "required",
            "firstname" => "required|max:255",
            "lastname" => "required|max:255",
            "password" => "required|min:8",
            "confirm_password" => "required|same:password",
            "role_id" => "required"
        ], [
            "id" => "Le membre n'existe pas",
            "firstname.required" => "Le prénom est requis",
            "firstname.max" => "Le prénom doit avoir un maximum de :max caractères",
            "lastname.required" => "Le nom est requis",
            "lastname.max" => "Le nom doit avoir un maximum de :max caractères",
            "password.required" => "Le mot de passe est requis",
            "password.min" => "Le mot de passe doit avoir une longueur de :min caractères",
            "confirm_password.required" => "La confirmation du mot de passe est requise",
            "confirm_password.same" => "Le mot de passe n'a pu être confirmé",
            "role_id.required" => "Le rôle est requis"
        ]);

        $user = User::findOrFail($validates['id']);
        $user->firstname = $validates["firstname"];
        $user->lastname = $validates["lastname"];
        $user->password = Hash::make($validates["password"]);
        $user->role_id = $validates["role_id"];

        $user->save();

        return redirect()
            ->route('admin.users')
            ->with('succes', "Le membre a été modifié avec succès!");
    }

    /**
     * Traite la suppression d'un membre
     *
     * @param Request $request
     */
    public function destroy(Request $request)
    {
        $user = User::findOrFail($request->id);

        User::destroy($user->id);

        return redirect()
            ->route('admin.users')
            ->with('succes', 'Le membre a été supprimé!');
    }
}
