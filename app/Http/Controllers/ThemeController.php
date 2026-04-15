<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreThemeRequest;
use App\Models\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ThemeController extends Controller
{
    // GET /admin/themes
    public function index(): View
    {
        $themes = Theme::with('escapeRooms')->get();

        return view('themes.index', compact('themes'));
    }

    // GET /admin/themes/create
    public function create(): View
    {
        return view('themes.create');
    }

    // POST /admin/themes
    public function store(StoreThemeRequest $request): RedirectResponse
    {
        $theme = Theme::create($request->validated());

        return redirect()->route('admin.themes.index')
            ->with('success', 'Thème "' . $theme->name . '" créé.');
    }

    // GET /admin/themes/{theme}/edit
    public function edit(Theme $theme): View
    {
        return view('themes.edit', compact('theme'));
    }

    // PUT /admin/themes/{theme}
    public function update(StoreThemeRequest $request, Theme $theme): RedirectResponse
    {
        $theme->update($request->validated());

        return redirect()->route('admin.themes.index')
            ->with('success', 'Thème "' . $theme->name . '" mis à jour.');
    }

    // DELETE /admin/themes/{theme}
    public function destroy(Theme $theme): RedirectResponse
    {
        $name = $theme->name;
        $theme->delete();

        return redirect()->route('admin.themes.index')
            ->with('success', 'Thème "' . $name . '" supprimé.');
    }
}
