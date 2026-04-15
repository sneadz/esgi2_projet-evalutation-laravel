<?php

namespace Database\Factories;

use App\Models\EscapeRoom;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'        => User::factory(),
            'escape_room_id' => EscapeRoom::factory(),
            'reserved_date'  => fake()->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'reserved_time'  => fake()->randomElement(['10:00', '12:00', '14:00', '16:00', '18:00', '20:00']),
            'players_count'  => fake()->numberBetween(2, 6),
            'status'         => fake()->randomElement(['pending', 'confirmed', 'cancelled']),
            'notes'          => fake()->optional(0.3)->sentence(),
        ];
    }
}
