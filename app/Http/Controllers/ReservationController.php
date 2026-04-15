<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Models\EscapeRoom;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReservationController extends Controller
{
    // GET /reservations — mes réservations (user) ou toutes (admin)
    public function index(): View
    {
        if (auth()->user()->isAdmin()) {
            $reservations = Reservation::with(['user', 'escapeRoom'])->latest()->get();
        } else {
            $reservations = auth()->user()->reservations()->with('escapeRoom')->latest()->get();
        }

        return view('reservations.index', compact('reservations'));
    }

    // GET /reservations/create?room={id}
    public function create(): View
    {
        $rooms = EscapeRoom::where('is_active', true)->get();
        $selectedRoom = request('room') ? EscapeRoom::find(request('room')) : null;

        return view('reservations.create', compact('rooms', 'selectedRoom'));
    }

    // POST /reservations
    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $data = array_merge($request->validated(), ['user_id' => auth()->id()]);
        $reservation = Reservation::create($data);

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation effectuée pour le ' . $reservation->reserved_date->format('d/m/Y') . ' à ' . $reservation->reserved_time . '.');
    }

    // GET /reservations/{reservation}
    public function show(Reservation $reservation): View
    {
        $this->authorizeAccess($reservation);
        $reservation->load(['escapeRoom.themes', 'user']);

        return view('reservations.show', compact('reservation'));
    }

    // GET /reservations/{reservation}/edit
    public function edit(Reservation $reservation): View
    {
        $this->authorizeAccess($reservation);

        return view('reservations.edit', compact('reservation'));
    }

    // PUT /reservations/{reservation}
    public function update(UpdateReservationRequest $request, Reservation $reservation): RedirectResponse
    {
        $reservation->update($request->validated());

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation mise à jour.');
    }

    // DELETE /reservations/{reservation}
    public function destroy(Reservation $reservation): RedirectResponse
    {
        $this->authorizeAccess($reservation);
        $reservation->update(['status' => 'cancelled']);

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation annulée.');
    }

    // Vérifie que l'user courant peut accéder à cette réservation
    private function authorizeAccess(Reservation $reservation): void
    {
        if (! auth()->user()->isAdmin() && $reservation->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
