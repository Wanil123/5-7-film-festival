<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'fullname.required' => 'Le nom complet est requis',
            'email.required' => 'Le courriel est requis',
            'email.email' => 'Le courriel doit avoir un format valide',
            'message.required' => 'Le message est requis',
        ];
    }
}
