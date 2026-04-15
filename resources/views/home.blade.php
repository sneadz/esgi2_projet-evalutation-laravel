@extends('layouts.app')
@section('title', 'Accueil')

@section('content')
{{-- Hero --}}
<div class="hero rounded-3 p-5 mb-5 text-center">
    <h1 class="display-4 fw-bold text-white mb-2">
        <span class="text-danger">ROOM 107</span>
    </h1>
    <p class="lead text-secondary mb-4">
        Le campus cache des secrets. Aurez-vous le courage de les découvrir ?<br>
        Réservez votre session d'escape game et tentez de vous échapper.
    </p>
    <a href="{{ route('escape-rooms.index') }}" class="btn btn-danger btn-lg me-2">
        <i class="bi bi-door-open me-1"></i> Voir les salles
    </a>
    @guest
    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
        <i class="bi bi-person-plus me-1"></i> S'inscrire
    </a>
    @endguest
</div>

{{-- Salles en avant --}}
<h2 class="mb-4 fw-bold">Les Salles <span class="text-danger">disponibles</span></h2>

@if($rooms->isEmpty())
    <div class="alert alert-secondary">Aucune salle disponible pour le moment.</div>
@else
<div class="row g-4">
    @foreach($rooms as $room)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 room-card">
            {{-- Image ou placeholder --}}
            @if($room->image)
                <img src="{{ asset('images/rooms/' . $room->image) }}" alt="{{ $room->name }}" class="room-img">
            @else
                <div class="room-img-placeholder">
                    <i class="bi bi-door-closed"></i>
                </div>
            @endif
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold text-white">{{ $room->name }}</span>
                <span class="badge badge-difficulty-{{ $room->difficulty }}">
                    {{ $room->difficultyLabel() }}
                </span>
            </div>
            <div class="card-body">
                <p class="text-secondary small">{{ mb_strlen($room->description) > 120 ? mb_substr($room->description, 0, 120) . '...' : $room->description }}</p>
                <div class="d-flex flex-wrap gap-1 mb-3">
                    @foreach($room->themes as $theme)
                        <span class="badge" style="background-color: {{ $theme->color }}">
                            {{ $theme->name }}
                        </span>
                    @endforeach
                </div>
                <ul class="list-unstyled text-secondary small mb-0">
                    <li><i class="bi bi-people me-1"></i> Jusqu'à {{ $room->capacity }} joueurs</li>
                    <li><i class="bi bi-clock me-1"></i> {{ $room->duration }} minutes</li>
                    <li><i class="bi bi-tag me-1"></i> {{ number_format($room->price, 2, ',', ' ') }} €</li>
                </ul>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="{{ route('escape-rooms.show', $room) }}" class="btn btn-outline-secondary btn-sm">
                    En savoir plus
                </a>
                @auth
                <a href="{{ route('reservations.create', ['room' => $room->id]) }}" class="btn btn-danger btn-sm ms-auto">
                    <i class="bi bi-calendar-plus"></i> Réserver
                </a>
                @else
                <a href="{{ route('login') }}" class="btn btn-outline-danger btn-sm ms-auto">
                    Réserver
                </a>
                @endauth
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
