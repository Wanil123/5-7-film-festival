<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'confirm_password' => ['required', 'same:password'],
        ];
    }

    public function messages(): array
    {
        return [
            'firstname.required' => 'Le prénom est requis',
            'firstname.max' => 'Le prénom doit avoir un maximum de :max caractères',
            'lastname.required' => 'Le nom est requis',
            'lastname.max' => 'Le nom doit avoir un maximum de :max caractères',
            'email.required' => 'Le courriel est requis',
            'email.unique' => 'Le courriel fourni existe déjà. Choisissez-en un autre.',
            'email.email' => 'Le courriel doit avoir un format valide',
            'password.required' => 'Le mot de passe est requis',
            'password.min' => 'Le mot de passe doit avoir une longueur de :min caractères',
            'confirm_password.required' => 'La confirmation du mot de passe est requise',
            'confirm_password.same' => 'Le mot de passe n\'a pu être confirmé',
        ];
    }
}
