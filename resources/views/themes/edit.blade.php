@extends('layouts.app')
@section('title', 'Modifier — ' . $theme->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Modifier <span class="text-danger">{{ $theme->name }}</span></h1>
    <a href="{{ route('admin.themes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card" style="max-width:480px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.themes.update', $theme) }}">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nom <span class="text-danger">*</span></label>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $theme->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Couleur <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="color" name="color" id="colorPicker"
                           class="form-control form-control-color @error('color') is-invalid @enderror"
                           value="{{ old('color', $theme->color) }}"
                           oninput="document.getElementById('colorHex').value = this.value">
                    <input type="text" id="colorHex"
                           class="form-control font-monospace"
                           value="{{ old('color', $theme->color) }}"
                           oninput="document.getElementById('colorPicker').value = this.value"
                           onchange="document.getElementsByName('color')[0].value = this.value">
                </div>
                @error('color')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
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
