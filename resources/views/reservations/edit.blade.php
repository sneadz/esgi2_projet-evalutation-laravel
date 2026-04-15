@extends('layouts.app')
@section('title', 'Modifier réservation #' . $reservation->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">
        Modifier <span class="text-danger">Réservation #{{ $reservation->id }}</span>
    </h1>
    <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card" style="max-width: 600px">
    <div class="card-header">
        <span class="text-secondary">Salle : </span>
        <strong class="text-white">{{ $reservation->escapeRoom->name }}</strong>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('reservations.update', $reservation) }}">
            @csrf @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="reserved_date"
                           class="form-control @error('reserved_date') is-invalid @enderror"
                           value="{{ old('reserved_date', $reservation->reserved_date->format('Y-m-d')) }}"
                           min="{{ date('Y-m-d') }}" required>
                    @error('reserved_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Créneau horaire <span class="text-danger">*</span></label>
                    <select name="reserved_time"
                            class="form-select @error('reserved_time') is-invalid @enderror" required>
                        @foreach(['10:00','12:00','14:00','16:00','18:00','20:00'] as $slot)
                        <option value="{{ $slot }}"
                            {{ old('reserved_time', $reservation->reserved_time) === $slot ? 'selected' : '' }}>
                            {{ $slot }}
                        </option>
                        @endforeach
                    </select>
                    @error('reserved_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nombre de joueurs <span class="text-danger">*</span></label>
                    <input type="number" name="players_count" min="1" max="20"
                           class="form-control @error('players_count') is-invalid @enderror"
                           value="{{ old('players_count', $reservation->players_count) }}" required>
                    @error('players_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                @if(auth()->user()->isAdmin())
                <div class="col-md-6">
                    <label class="form-label">Statut</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach(['pending' => 'En attente', 'confirmed' => 'Confirmée', 'cancelled' => 'Annulée'] as $val => $label)
                        <option value="{{ $val }}"
                            {{ old('status', $reservation->status) === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @else
                    <input type="hidden" name="status" value="{{ $reservation->status }}">
                @endif

                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="2"
                              class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $reservation->notes) }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save me-1"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
