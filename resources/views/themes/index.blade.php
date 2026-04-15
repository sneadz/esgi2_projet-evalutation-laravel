@extends('layouts.app')
@section('title', 'Admin — Thèmes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Gestion des <span class="text-danger">Thèmes</span></h1>
    <a href="{{ route('admin.themes.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-lg me-1"></i> Nouveau thème
    </a>
</div>

@if($themes->isEmpty())
    <div class="alert alert-secondary">Aucun thème créé.</div>
@else
<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Aperçu</th>
                <th>Nom</th>
                <th>Code couleur</th>
                <th>Nb salles</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($themes as $theme)
            <tr>
                <td>
                    <span class="badge fs-6" style="background-color: {{ $theme->color }}">
                        {{ $theme->name }}
                    </span>
                </td>
                <td class="text-white fw-bold">{{ $theme->name }}</td>
                <td class="font-monospace text-secondary">{{ $theme->color }}</td>
                <td>{{ $theme->escapeRooms->count() }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.themes.edit', $theme) }}"
                       class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="{{ route('admin.themes.destroy', $theme) }}"
                          class="d-inline"
                          onsubmit="return confirm('Supprimer ce thème ?')">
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
