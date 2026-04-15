@extends('layouts.app')
@section('title', 'Admin — Salles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Gestion des <span class="text-danger">Salles</span></h1>
    <a href="{{ route('admin.escape-rooms.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-lg me-1"></i> Nouvelle salle
    </a>
</div>

@if($rooms->isEmpty())
    <div class="alert alert-secondary">Aucune salle créée.</div>
@else
<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Difficulté</th>
                <th>Durée</th>
                <th>Prix</th>
                <th>Thèmes</th>
                <th>Statut</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rooms as $room)
            <tr>
                <td class="fw-bold text-white">{{ $room->name }}</td>
                <td>
                    <span class="badge badge-difficulty-{{ $room->difficulty }}">
                        {{ $room->difficultyLabel() }}
                    </span>
                </td>
                <td>{{ $room->duration }} min</td>
                <td>{{ number_format($room->price, 2, ',', ' ') }} €</td>
                <td>
                    @foreach($room->themes as $theme)
                        <span class="badge me-1" style="background-color: {{ $theme->color }}">
                            {{ $theme->name }}
                        </span>
                    @endforeach
                </td>
                <td>
                    @if($room->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
                <td class="text-end">
                    <a href="{{ route('admin.escape-rooms.edit', $room) }}"
                       class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="{{ route('admin.escape-rooms.destroy', $room) }}"
                          class="d-inline"
                          onsubmit="return confirm('Supprimer cette salle ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
