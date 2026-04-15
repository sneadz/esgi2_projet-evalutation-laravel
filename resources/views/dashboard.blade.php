@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 class="fw-bold mb-4">
    Bienvenue, <span class="text-danger">{{ auth()->user()->name }}</span>
    @if(auth()->user()->isAdmin())
        <span class="badge bg-danger fs-6 ms-2">Admin</span>
    @endif
</h1>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <i class="bi bi-calendar-check display-4 text-danger mb-2"></i>
            <h5>Mes réservations</h5>
            <a href="{{ route('reservations.index') }}" class="btn btn-danger mt-2">Voir</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4">
            <i class="bi bi-door-open display-4 text-secondary mb-2"></i>
            <h5>Les salles</h5>
            <a href="{{ route('escape-rooms.index') }}" class="btn btn-outline-secondary mt-2">Explorer</a>
        </div>
    </div>
    @if(auth()->user()->isAdmin())
    <div class="col-md-4">
        <div class="card text-center p-4 border-danger">
            <i class="bi bi-shield-lock display-4 text-danger mb-2"></i>
            <h5>Administration</h5>
            <a href="{{ route('admin.escape-rooms.index') }}" class="btn btn-danger mt-2">Panel admin</a>
        </div>
    </div>
    @endif
</div>
@endsection
