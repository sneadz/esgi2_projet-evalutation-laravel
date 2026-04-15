@extends('layouts.app')
@section('title', 'Nouvelle salle')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Nouvelle <span class="text-danger">Salle</span></h1>
    <a href="{{ route('admin.escape-rooms.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.escape-rooms.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Nom de la salle <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Difficulté <span class="text-danger">*</span></label>
                    <select name="difficulty" class="form-select @error('difficulty') is-invalid @enderror" required>
                        <option value="easy"   {{ old('difficulty') === 'easy'   ? 'selected' : '' }}>Facile</option>
                        <option value="medium" {{ old('difficulty', 'medium') === 'medium' ? 'selected' : '' }}>Intermédiaire</option>
                        <option value="hard"   {{ old('difficulty') === 'hard'   ? 'selected' : '' }}>Difficile</option>
                    </select>
                    @error('difficulty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Description <span class="text-danger">*</span></label>
                    <textarea name="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              required>{{ old('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Capacité max <span class="text-danger">*</span></label>
                    <input type="number" name="capacity" min="1" max="20"
                           class="form-control @error('capacity') is-invalid @enderror"
                           value="{{ old('capacity', 6) }}" required>
                    @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Durée (minutes) <span class="text-danger">*</span></label>
                    <select name="duration" class="form-select @error('duration') is-invalid @enderror" required>
                        @foreach([45, 60, 75, 90] as $d)
                        <option value="{{ $d }}" {{ old('duration', 60) == $d ? 'selected' : '' }}>
                            {{ $d }} min
                        </option>
                        @endforeach
                    </select>
                    @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Prix (€) <span class="text-danger">*</span></label>
                    <input type="number" name="price" step="0.01" min="0"
                           class="form-control @error('price') is-invalid @enderror"
                           value="{{ old('price', '25.00') }}" required>
                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Thèmes</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($themes as $theme)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="themes[]" value="{{ $theme->id }}"
                                   id="theme_{{ $theme->id }}"
                                   {{ in_array($theme->id, old('themes', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="theme_{{ $theme->id }}">
                                <span class="badge" style="background-color: {{ $theme->color }}">
                                    {{ $theme->name }}
                                </span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    @error('themes')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" accept="image/*"
                           class="form-control @error('image') is-invalid @enderror">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active"
                               id="is_active" value="1" checked>
                        <label class="form-check-label" for="is_active">Salle active (visible)</label>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-plus-lg me-1"></i> Créer la salle
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
