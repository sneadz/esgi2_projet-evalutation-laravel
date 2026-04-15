<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreThemeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        $theme = $this->route('theme');
        $id = $theme ? $theme->id : null;

        return [
            'name'  => ['required', 'string', 'max:100', "unique:themes,name,{$id}"],
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique'    => 'Ce thème existe déjà.',
            'color.regex'    => 'La couleur doit être un code hexadécimal valide (ex: #dc3545).',
        ];
    }
}
