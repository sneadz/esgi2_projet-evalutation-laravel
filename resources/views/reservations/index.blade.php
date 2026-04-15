@extends('layouts.app')
@section('title', 'Mes Réservations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">
        @if(auth()->user()->isAdmin())
            Toutes les <span class="text-danger">Réservations</span>
        @else
            Mes <span class="text-danger">Réservations</span>
        @endif
    </h1>
    <a href="{{ route('reservations.create') }}" class="btn btn-danger">
        <i class="bi bi-calendar-plus me-1"></i> Nouvelle réservation
    </a>
</div>

@if($reservations->isEmpty())
    <div class="card p-5 text-center">
        <i class="bi bi-calendar-x display-4 text-secondary mb-3"></i>
        <p class="text-secondary mb-3">Aucune réservation pour le moment.</p>
        <a href="{{ route('escape-rooms.index') }}" class="btn btn-danger mx-auto" style="width:fit-content">
            Voir les salles
        </a>
    </div>
@else
<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                @if(auth()->user()->isAdmin())<th>Client</th>@endif
                <th>Salle</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Joueurs</th>
                <th>Statut</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $reservation)
            <tr>
                @if(auth()->user()->isAdmin())
                <td class="text-secondary small">{{ $reservation->user->name }}</td>
                @endif
                <td class="fw-bold text-white">{{ $reservation->escapeRoom->name }}</td>
                <td>{{ $reservation->reserved_date->format('d/m/Y') }}</td>
                <td>{{ $reservation->reserved_time }}</td>
                <td><i class="bi bi-people me-1"></i>{{ $reservation->players_count }}</td>
                <td>
                    <span class="badge bg-{{ $reservation->statusBadge() }}">
                        {{ $reservation->statusLabel() }}
                    </span>
                </td>
                <td class="text-end">
                    <a href="{{ route('reservations.show', $reservation) }}"
                       class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-eye"></i>
                    </a>
                    @if($reservation->status !== 'cancelled')
                    <a href="{{ route('reservations.edit', $reservation) }}"
                       class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="{{ route('reservations.destroy', $reservation) }}"
                          class="d-inline"
                          onsubmit="return confirm('Annuler cette réservation ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
