<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'escape_room_id' => ['required', 'integer', 'exists:escape_rooms,id'],
            'reserved_date'  => ['required', 'date', 'after_or_equal:today'],
            'reserved_time'  => ['required', 'in:10:00,12:00,14:00,16:00,18:00,20:00'],
            'players_count'  => ['required', 'integer', 'min:1', 'max:20'],
            'notes'          => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'escape_room_id.exists'      => 'La salle sélectionnée n\'existe pas.',
            'reserved_date.after_or_equal' => 'La date de réservation doit être aujourd\'hui ou dans le futur.',
            'reserved_time.in'           => 'Le créneau horaire sélectionné est invalide.',
            'players_count.min'          => 'Il faut au moins 1 joueur.',
            'players_count.max'          => 'Le nombre de joueurs ne peut pas dépasser 20.',
        ];
    }
}
