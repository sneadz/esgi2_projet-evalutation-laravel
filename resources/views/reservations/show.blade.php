@extends('layouts.app')
@section('title', 'Réservation #' . $reservation->id)

@section('content')
<a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary btn-sm mb-4">
    <i class="bi bi-arrow-left"></i> Retour
</a>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-white">Réservation <span class="text-danger">#{{ $reservation->id }}</span></h4>
                <span class="badge bg-{{ $reservation->statusBadge() }} fs-6">
                    {{ $reservation->statusLabel() }}
                </span>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-transparent border-secondary text-secondary d-flex justify-content-between">
                        <span><i class="bi bi-door-open me-2"></i>Salle</span>
                        <strong class="text-white">{{ $reservation->escapeRoom->name }}</strong>
                    </li>
                    <li class="list-group-item bg-transparent border-secondary text-secondary d-flex justify-content-between">
                        <span><i class="bi bi-calendar me-2"></i>Date</span>
                        <strong class="text-white">{{ $reservation->reserved_date->format('d/m/Y') }}</strong>
                    </li>
                    <li class="list-group-item bg-transparent border-secondary text-secondary d-flex justify-content-between">
                        <span><i class="bi bi-clock me-2"></i>Heure</span>
                        <strong class="text-white">{{ $reservation->reserved_time }}</strong>
                    </li>
                    <li class="list-group-item bg-transparent border-secondary text-secondary d-flex justify-content-between">
                        <span><i class="bi bi-people me-2"></i>Joueurs</span>
                        <strong class="text-white">{{ $reservation->players_count }}</strong>
                    </li>
                    @if(auth()->user()->isAdmin())
                    <li class="list-group-item bg-transparent border-secondary text-secondary d-flex justify-content-between">
                        <span><i class="bi bi-person me-2"></i>Client</span>
                        <strong class="text-white">{{ $reservation->user->name }}</strong>
                    </li>
                    @endif
                    @if($reservation->notes)
                    <li class="list-group-item bg-transparent border-secondary text-secondary">
                        <i class="bi bi-chat-left-text me-2"></i>{{ $reservation->notes }}
                    </li>
                    @endif
                </ul>

                @if($reservation->status !== 'cancelled')
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil me-1"></i> Modifier
                    </a>
                    <form method="POST" action="{{ route('reservations.destroy', $reservation) }}"
                          onsubmit="return confirm('Annuler cette réservation ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-x-circle me-1"></i> Annuler
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
