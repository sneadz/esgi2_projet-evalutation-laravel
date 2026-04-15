<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEscapeRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        // Ignorer l'ID de la salle courante pour la règle unique
        $id = $this->route('escape_room')->id;

        return [
            'name'        => ['required', 'string', 'max:255', "unique:escape_rooms,name,{$id}"],
            'description' => ['required', 'string', 'min:20'],
            'capacity'    => ['required', 'integer', 'min:1', 'max:20'],
            'duration'    => ['required', 'integer', 'in:45,60,75,90'],
            'price'       => ['required', 'numeric', 'min:0', 'max:999.99'],
            'difficulty'  => ['required', 'in:easy,medium,hard'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'is_active'   => ['boolean'],
            'themes'      => ['nullable', 'array'],
            'themes.*'    => ['integer', 'exists:themes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique'     => 'Une salle avec ce nom existe déjà.',
            'duration.in'     => 'La durée doit être 45, 60, 75 ou 90 minutes.',
            'difficulty.in'   => 'La difficulté doit être : easy, medium ou hard.',
            'image.max'       => 'L\'image ne doit pas dépasser 8 Mo.',
            'themes.*.exists' => 'Un des thèmes sélectionnés est invalide.',
        ];
    }
}
