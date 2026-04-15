@extends('layouts.app')
@section('title', $escapeRoom->name)

@section('content')
<a href="{{ route('escape-rooms.index') }}" class="btn btn-outline-secondary btn-sm mb-4">
    <i class="bi bi-arrow-left"></i> Retour aux salles
</a>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            @if($escapeRoom->image)
                <img src="{{ asset('images/rooms/' . $escapeRoom->image) }}" alt="{{ $escapeRoom->name }}"
                     style="width:100%; height:280px; object-fit:cover; border-bottom:1px solid #2d2d2d;">
            @else
                <div style="width:100%; height:280px;
                            background: linear-gradient(135deg, #1a0000 0%, #111 50%, #000d1a 100%);
                            display:flex; align-items:center; justify-content:center;
                            border-bottom:1px solid #2d2d2d; font-size:5rem; color:#2a2a2a;">
                    <i class="bi bi-door-closed"></i>
                </div>
            @endif
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="mb-0 fw-bold text-white">{{ $escapeRoom->name }}</h2>
                <span class="badge badge-difficulty-{{ $escapeRoom->difficulty }} fs-6">
                    {{ $escapeRoom->difficultyLabel() }}
                </span>
            </div>
            <div class="card-body">
                <p class="text-secondary">{{ $escapeRoom->description }}</p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    @foreach($escapeRoom->themes as $theme)
                        <span class="badge fs-6" style="background-color: {{ $theme->color }}">
                            {{ $theme->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0 text-white">Informations</h5></div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-transparent text-secondary border-secondary d-flex justify-content-between">
                        <span><i class="bi bi-people me-2"></i>Joueurs</span>
                        <strong class="text-white">2 – {{ $escapeRoom->capacity }}</strong>
                    </li>
                    <li class="list-group-item bg-transparent text-secondary border-secondary d-flex justify-content-between">
                        <span><i class="bi bi-clock me-2"></i>Durée</span>
                        <strong class="text-white">{{ $escapeRoom->duration }} min</strong>
                    </li>
                    <li class="list-group-item bg-transparent text-secondary border-secondary d-flex justify-content-between">
                        <span><i class="bi bi-tag me-2"></i>Prix</span>
                        <strong class="text-danger fs-5">{{ number_format($escapeRoom->price, 2, ',', ' ') }} €</strong>
                    </li>
                </ul>

                @auth
                <a href="{{ route('reservations.create', ['room' => $escapeRoom->id]) }}"
                   class="btn btn-danger w-100 mt-3">
                    <i class="bi bi-calendar-plus me-1"></i> Réserver cette salle
                </a>
                @else
                <a href="{{ route('login') }}" class="btn btn-outline-danger w-100 mt-3">
                    Connexion pour réserver
                </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
