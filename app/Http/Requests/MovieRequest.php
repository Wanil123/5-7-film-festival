<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admin') ?? false;
    }

    public function rules(): array
    {
        $image = [$this->routeIs('movie.store') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'schedule' => ['required', 'date_format:H:i'],
            'release' => ['required', 'date'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => $image,
            'director' => ['required', 'string', 'max:255'],
            'trailer_url' => ['required', 'url', 'max:255'],
            'length' => ['required', 'integer', 'min:1', 'max:600'],
            'country' => ['required', 'string', 'max:100'],
            'language' => ['required', 'string', 'max:100'],
            'subtitle' => ['nullable', 'string', 'max:100'],
            'genre_id' => ['required', 'integer', 'exists:genres,id'],
        ];

        if ($this->routeIs('movie.update')) {
            $rules['id'] = ['required', 'integer', 'exists:movies,id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Le titre est obligatoire',
            'schedule.required' => 'L\'horaire est obligatoire',
            'release.required' => 'La sortie est obligatoire',
            'description.required' => 'La description est obligatoire',
            'image.required' => 'L\'image est obligatoire',
            'image.image' => 'Le fichier doit être une image',
            'image.mimes' => 'L\'image doit être un jpg, png ou webp',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo',
            'director.required' => 'Le réalisateur est obligatoire',
            'trailer_url.required' => 'La bande-annonce est obligatoire',
            'trailer_url.url' => 'La bande-annonce doit être une URL',
            'length.required' => 'La durée est obligatoire',
            'country.required' => 'Le pays est obligatoire',
            'language.required' => 'La langue est obligatoire',
            'genre_id.required' => 'Le genre est obligatoire',
        ];
    }
}
