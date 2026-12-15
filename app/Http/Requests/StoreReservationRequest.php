<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'genre_id' => ['required_if:package_id,1', 'nullable', 'integer', 'exists:genres,id'],
            'first_genre_id' => ['required_if:package_id,2', 'nullable', 'integer', 'exists:genres,id'],
            'second_genre_id' => ['required_if:package_id,2', 'nullable', 'integer', 'exists:genres,id', 'different:first_genre_id'],
        ];
    }

    public function messages(): array
    {
        return [
            'package_id.required' => 'Le forfait est requis',
            'package_id.exists' => 'Ce forfait n\'existe pas',
            'genre_id.required_if' => 'Choisis une journée',
            'first_genre_id.required_if' => 'Choisis une première journée',
            'second_genre_id.required_if' => 'Choisis une deuxième journée',
            'second_genre_id.different' => 'Les deux journées doivent être différentes',
        ];
    }
}
