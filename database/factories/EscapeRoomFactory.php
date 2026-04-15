<?php

namespace Database\Factories;

use App\Models\EscapeRoom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EscapeRoom>
 */
class EscapeRoomFactory extends Factory
{
    private static array $rooms = [
        [
            'name'        => 'Le Couloir des Oubliés',
            'description' => 'Les couloirs de l\'ESGI cachent un secret vieux de 30 ans. Une salle condamnée, des dossiers disparus, et 60 minutes pour faire éclater la vérité avant que le gardien ne revienne.',
            'difficulty'  => 'medium',
            'image'       => 'couloir.png',
        ],
        [
            'name'        => 'Salle de Crise',
            'description' => 'Un virus informatique s\'est propagé dans les serveurs du campus. Vous avez accès à la salle de crise — désactivez le malware avant que tout le réseau ne tombe.',
            'difficulty'  => 'hard',
            'image'       => 'salle-de-crise.png',
        ],
        [
            'name'        => 'L\'Amphi Maudit',
            'description' => 'Personne ne sait pourquoi l\'amphithéâtre B107 a été fermé en 1987. Ce soir, vous allez découvrir pourquoi — si vous réussissez à en sortir.',
            'difficulty'  => 'easy',
            'image'       => 'amphi.png',
        ],
        [
            'name'        => 'Le Bureau de la Directrice',
            'description' => 'La directrice cache quelque chose dans son bureau. Des rumeurs de malversations, des comptes falsifiés. Fouiller, trouver les preuves, et disparaître avant son retour.',
            'difficulty'  => 'medium',
            'image'       => 'bureau.png',
        ],
        [
            'name'        => 'Le Labo ESGI',
            'description' => 'Vous êtes enfermés dans la salle des baies de brassage du campus. Les câbles s\'enchevêtrent, les voyants clignotent, et la porte ne s\'ouvrira qu\'une fois le réseau remis en ordre. Trouvez la séquence de déverrouillage avant que la surchauffe ne grille tout.',
            'difficulty'  => 'hard',
            'image'       => 'labo.png',
        ],
        [
            'name'        => 'La Cafèt\' du Chaos',
            'description' => 'Quelqu\'un a empoisonné la cafèt\'. Identifiez le coupable parmi le personnel avant que les autorités n\'arrivent et ne ferment définitivement l\'établissement.',
            'difficulty'  => 'easy',
            'image'       => 'cafet.png',
        ],
    ];

    private static int $index = 0;

    public function definition(): array
    {
        $room = self::$rooms[self::$index % count(self::$rooms)];
        self::$index++;

        return [
            'name'        => $room['name'],
            'description' => $room['description'],
            'capacity'    => fake()->numberBetween(2, 6),
            'duration'    => fake()->randomElement([45, 60, 75, 90]),
            'price'       => fake()->randomElement([22.00, 25.00, 28.00, 30.00, 35.00]),
            'difficulty'  => $room['difficulty'],
            'image'       => $room['image'],
            'is_active'   => true,
        ];
    }
}
