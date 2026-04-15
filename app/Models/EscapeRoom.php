<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EscapeRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'capacity',
        'duration',
        'price',
        'difficulty',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price'     => 'decimal:2',
    ];

    // Une salle a plusieurs réservations (1:N)
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    // Une salle appartient à plusieurs thèmes (N:N)
    public function themes(): BelongsToMany
    {
        return $this->belongsToMany(Theme::class);
    }

    // Libellés traduits pour la difficulté
    public function difficultyLabel(): string
    {
        $labels = [
            'easy'   => 'Facile',
            'medium' => 'Intermédiaire',
            'hard'   => 'Difficile',
        ];

        return isset($labels[$this->difficulty]) ? $labels[$this->difficulty] : $this->difficulty;
    }

    // Classe Bootstrap badge selon la difficulté
    public function difficultyBadge(): string
    {
        $badges = [
            'easy'   => 'success',
            'medium' => 'warning',
            'hard'   => 'danger',
        ];

        return isset($badges[$this->difficulty]) ? $badges[$this->difficulty] : 'secondary';
    }
}
