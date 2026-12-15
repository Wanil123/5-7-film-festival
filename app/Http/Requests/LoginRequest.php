<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Le courriel est obligatoire',
            'email.email' => 'Le courriel doit avoir un format valide',
            'password.required' => 'Le mot de passe est requis',
            'password.min' => 'Le mot de passe doit avoir un minimum de :min lettres ou chiffres',
        ];
    }
}
