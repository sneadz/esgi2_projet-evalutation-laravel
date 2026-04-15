<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEscapeRoomRequest;
use App\Http\Requests\UpdateEscapeRoomRequest;
use App\Models\EscapeRoom;
use App\Models\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EscapeRoomController extends Controller
{
    // GET /escape-rooms — liste publique
    public function index(): View
    {
        $rooms = EscapeRoom::with('themes')
            ->where('is_active', true)
            ->get();

        return view('escape-rooms.index', compact('rooms'));
    }

    // GET /admin/escape-rooms/create
    public function create(): View
    {
        $themes = Theme::all();

        return view('escape-rooms.create', compact('themes'));
    }

    // POST /admin/escape-rooms
    public function store(StoreEscapeRoomRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room = EscapeRoom::create($data);
        $room->themes()->sync($request->input('themes', []));

        return redirect()->route('admin.escape-rooms.index')
            ->with('success', 'Salle "' . $room->name . '" créée avec succès.');
    }

    // GET /escape-rooms/{escape_room}
    public function show(EscapeRoom $escapeRoom): View
    {
        $escapeRoom->load('themes');

        return view('escape-rooms.show', compact('escapeRoom'));
    }

    // GET /admin/escape-rooms/{escape_room}/edit
    public function edit(EscapeRoom $escapeRoom): View
    {
        $themes = Theme::all();
        $selectedThemes = $escapeRoom->themes->pluck('id')->toArray();

        return view('escape-rooms.edit', compact('escapeRoom', 'themes', 'selectedThemes'));
    }

    // PUT /admin/escape-rooms/{escape_room}
    public function update(UpdateEscapeRoomRequest $request, EscapeRoom $escapeRoom): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        $data['is_active'] = $request->input('is_active') == '1' ? true : false;
        $escapeRoom->update($data);
        $escapeRoom->themes()->sync($request->input('themes', []));

        return redirect()->route('admin.escape-rooms.index')
            ->with('success', 'Salle "' . $escapeRoom->name . '" mise à jour.');
    }

    // DELETE /admin/escape-rooms/{escape_room}
    public function destroy(EscapeRoom $escapeRoom): RedirectResponse
    {
        $name = $escapeRoom->name;
        $escapeRoom->delete();

        return redirect()->route('admin.escape-rooms.index')
            ->with('success', 'Salle "' . $name . '" supprimée.');
    }

    // GET /admin/escape-rooms
    public function adminIndex(): View
    {
        $rooms = EscapeRoom::with('themes')->latest()->get();

        return view('escape-rooms.admin-index', compact('rooms'));
    }
}
