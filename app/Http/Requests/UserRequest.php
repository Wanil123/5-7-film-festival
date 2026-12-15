<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admin') ?? false;
    }

    public function rules(): array
    {
        $creating = $this->routeIs('user.store');

        $rules = [
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'password' => [$creating ? 'required' : 'nullable', 'string', 'min:8'],
            'confirm_password' => [$creating ? 'required' : 'nullable', 'required_with:password', 'same:password'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ];

        if ($creating) {
            $rules['email'] = ['required', 'email', 'max:255', 'unique:users,email'];
        } else {
            $rules['id'] = ['required', 'integer', 'exists:users,id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'firstname.required' => 'Le prénom est requis',
            'lastname.required' => 'Le nom est requis',
            'email.required' => 'Le courriel est requis',
            'email.unique' => 'Le courriel fourni existe déjà. Choisissez-en un autre.',
            'email.email' => 'Le courriel doit avoir un format valide',
            'password.required' => 'Le mot de passe est requis',
            'password.min' => 'Le mot de passe doit avoir une longueur de :min caractères',
            'confirm_password.required' => 'La confirmation du mot de passe est requise',
            'confirm_password.same' => 'Le mot de passe n\'a pu être confirmé',
            'role_id.required' => 'Le rôle est requis',
        ];
    }
}
