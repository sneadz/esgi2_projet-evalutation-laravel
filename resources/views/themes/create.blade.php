@extends('layouts.app')
@section('title', 'Nouveau thème')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Nouveau <span class="text-danger">Thème</span></h1>
    <a href="{{ route('admin.themes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card" style="max-width:480px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.themes.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nom <span class="text-danger">*</span></label>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Couleur <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="color" name="color" id="colorPicker"
                           class="form-control form-control-color @error('color') is-invalid @enderror"
                           value="{{ old('color', '#dc3545') }}"
                           oninput="document.getElementById('colorHex').value = this.value">
                    <input type="text" id="colorHex"
                           class="form-control font-monospace"
                           value="{{ old('color', '#dc3545') }}"
                           oninput="document.getElementById('colorPicker').value = this.value"
                           onchange="document.getElementsByName('color')[0].value = this.value">
                </div>
                @error('color')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-plus-lg me-1"></i> Créer le thème
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
