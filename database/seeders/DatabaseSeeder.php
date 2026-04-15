<?php

namespace Database\Seeders;

use App\Models\EscapeRoom;
use App\Models\Reservation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Comptes de test fixes ---
        $admin = User::factory()->admin()->create([
            'name'     => 'Admin Room107',
            'email'    => 'admin@room107.fr',
            'password' => Hash::make('password'),
        ]);

        $user = User::factory()->create([
            'name'     => 'Jean Dupont',
            'email'    => 'user@room107.fr',
            'password' => Hash::make('password'),
        ]);

        // --- 8 utilisateurs aléatoires ---
        $users = User::factory(8)->create();

        // --- 6 thèmes fixes ---
        $themes = Theme::factory(6)->create();

        // --- 6 salles d'escape avec thèmes attachés ---
        $rooms = EscapeRoom::factory(6)->create();

        // Attacher 1 à 3 thèmes par salle (N:N)
        $rooms->each(function (EscapeRoom $room) use ($themes) {
            $room->themes()->attach(
                $themes->random(rand(1, 3))->pluck('id')
            );
        });

        // --- Réservations pour les utilisateurs aléatoires ---
        $allUsers = $users->push($user);
        $allUsers->each(function (User $u) use ($rooms) {
            Reservation::factory(rand(1, 3))->create([
                'user_id'        => $u->id,
                'escape_room_id' => $rooms->random()->id,
            ]);
        });
    }
}
