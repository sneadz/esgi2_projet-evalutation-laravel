<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'escape_room_id',
        'reserved_date',
        'reserved_time',
        'players_count',
        'status',
        'notes',
    ];

    protected $casts = [
        'reserved_date' => 'date',
    ];

    // Une réservation appartient à un utilisateur (N:1)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Une réservation appartient à une salle (N:1)
    public function escapeRoom(): BelongsTo
    {
        return $this->belongsTo(EscapeRoom::class);
    }

    // Libellés traduits pour le statut
    public function statusLabel(): string
    {
        $labels = [
            'pending'   => 'En attente',
            'confirmed' => 'Confirmée',
            'cancelled' => 'Annulée',
        ];

        return isset($labels[$this->status]) ? $labels[$this->status] : $this->status;
    }

    // Classe Bootstrap badge selon le statut
    public function statusBadge(): string
    {
        $badges = [
            'pending'   => 'warning',
            'confirmed' => 'success',
            'cancelled' => 'danger',
        ];

        return isset($badges[$this->status]) ? $badges[$this->status] : 'secondary';
    }
}
