@extends('layouts.app')
@section('title', 'Nouvelle réservation')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Nouvelle <span class="text-danger">Réservation</span></h1>
    <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('reservations.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Salle <span class="text-danger">*</span></label>
                        <select name="escape_room_id"
                                class="form-select @error('escape_room_id') is-invalid @enderror" required>
                            <option value="">— Choisir une salle —</option>
                            @foreach($rooms as $room)
                            <option value="{{ $room->id }}"
                                {{ (old('escape_room_id', $selectedRoom?->id) == $room->id) ? 'selected' : '' }}>
                                {{ $room->name }} — {{ $room->difficultyLabel() }}
                                ({{ $room->duration }}min, {{ number_format($room->price, 2, ',', ' ') }}€)
                            </option>
                            @endforeach
                        </select>
                        @error('escape_room_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="reserved_date"
                                   class="form-control @error('reserved_date') is-invalid @enderror"
                                   value="{{ old('reserved_date', date('Y-m-d')) }}"
                                   min="{{ date('Y-m-d') }}" required>
                            @error('reserved_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Créneau horaire <span class="text-danger">*</span></label>
                            <select name="reserved_time"
                                    class="form-select @error('reserved_time') is-invalid @enderror" required>
                                <option value="">— Choisir —</option>
                                @foreach(['10:00','12:00','14:00','16:00','18:00','20:00'] as $slot)
                                <option value="{{ $slot }}"
                                    {{ old('reserved_time') === $slot ? 'selected' : '' }}>
                                    {{ $slot }}
                                </option>
                                @endforeach
                            </select>
                            @error('reserved_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nombre de joueurs <span class="text-danger">*</span></label>
                            <input type="number" name="players_count" min="1" max="20"
                                   class="form-control @error('players_count') is-invalid @enderror"
                                   value="{{ old('players_count', 2) }}" required>
                            @error('players_count')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Notes (optionnel)</label>
                        <textarea name="notes" rows="2"
                                  class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="Informations complémentaires...">{{ old('notes') }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-calendar-check me-1"></i> Confirmer la réservation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($selectedRoom)
    <div class="col-lg-5">
        <div class="card border-danger">
            <div class="card-header">
                <h5 class="mb-0 text-white">{{ $selectedRoom->name }}</h5>
            </div>
            <div class="card-body">
                <p class="text-secondary small">{{ $selectedRoom->description }}</p>
                <ul class="list-unstyled text-secondary small">
                    <li><i class="bi bi-people me-1"></i> Jusqu'à {{ $selectedRoom->capacity }} joueurs</li>
                    <li><i class="bi bi-clock me-1"></i> {{ $selectedRoom->duration }} minutes</li>
                    <li class="text-danger fs-5 fw-bold mt-2">
                        {{ number_format($selectedRoom->price, 2, ',', ' ') }} €
                    </li>
                </ul>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
