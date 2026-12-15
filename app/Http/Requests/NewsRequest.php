<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admin') ?? false;
    }

    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'text' => ['required', 'string', 'max:10000'],
            'date' => ['required', 'date'],
            'image' => [$this->routeIs('article.store') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if ($this->routeIs('article.update')) {
            $rules['id'] = ['required', 'integer', 'exists:news,id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Le titre est obligatoire',
            'title.max' => 'Le titre ne peut dépasser un maximum de :max lettres ou chiffres',
            'text.required' => 'Le texte est obligatoire',
            'date.required' => 'La date est obligatoire',
            'image.required' => 'L\'image est obligatoire',
            'image.image' => 'Le fichier doit être une image',
            'image.mimes' => 'L\'image doit être un jpg, png ou webp',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo',
        ];
    }
}
