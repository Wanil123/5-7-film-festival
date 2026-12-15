<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', User::class);

        return view('admin.membres.index', [
            'users' => User::with('role')->get(),
        ]);
    }

    public function show($id)
    {
        $this->authorize('viewAny', User::class);

        return view('admin.membres.show', [
            'reservations' => Reservation::with(['package', 'genres'])
                ->where('user_id', $id)
                ->get(),
        ]);
    }

    public function create()
    {
        $this->authorize('create', User::class);

        return view('admin.membres.create', [
            'roles' => Role::all(),
        ]);
    }

    public function store(UserRequest $request)
    {
        $this->authorize('create', User::class);

        $data = $request->validated();

        $user = new User;
        $user->firstname = $data['firstname'];
        $user->lastname = $data['lastname'];
        $user->email = $data['email'];
        $user->password = $data['password'];
        $user->role_id = $data['role_id'];
        $user->save();

        return redirect()
            ->route('admin.users')
            ->with('succes', 'Le membre a été ajouté!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->authorize('update', $user);

        return view('admin.membres.edit', [
            'roles' => Role::all(),
            'user' => $user,
        ]);
    }

    public function update(UserRequest $request)
    {
        $data = $request->validated();
        $user = User::findOrFail($data['id']);
        $this->authorize('update', $user);

        $user->firstname = $data['firstname'];
        $user->lastname = $data['lastname'];
        $user->role_id = $data['role_id'];

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.users')
            ->with('succes', 'Le membre a été modifié avec succès!');
    }

    public function destroy(Request $request)
    {
        $user = User::findOrFail($request->integer('id'));

        if ($request->user()->is($user)) {
            return back()->with('erreur', 'Tu ne peux pas supprimer ton propre compte.');
        }

        $this->authorize('delete', $user);

        $user->delete();

        return redirect()
            ->route('admin.users')
            ->with('succes', 'Le membre a été supprimé!');
    }
}
