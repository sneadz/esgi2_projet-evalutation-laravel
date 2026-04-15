<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // L'utilisateur doit posséder la réservation, ou être admin
        $reservation = $this->route('reservation');

        return $this->user()->isAdmin()
            || $reservation->user_id === $this->user()->id;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'reserved_date' => ['required', 'date', 'after_or_equal:today'],
            'reserved_time' => ['required', 'in:10:00,12:00,14:00,16:00,18:00,20:00'],
            'players_count' => ['required', 'integer', 'min:1', 'max:20'],
            'status'        => ['required', 'in:pending,confirmed,cancelled'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'reserved_date.after_or_equal' => 'La date de réservation doit être aujourd\'hui ou dans le futur.',
            'reserved_time.in'             => 'Le créneau horaire sélectionné est invalide.',
            'status.in'                    => 'Le statut doit être : pending, confirmed ou cancelled.',
        ];
    }
}
