<?php

namespace App\Http\Controllers;

use App\Models\EscapeRoom;
use App\Models\Theme;

class HomeController extends Controller
{
    public function index()
    {
        $rooms = EscapeRoom::with('themes')
            ->where('is_active', true)
            ->get();

        $themes = Theme::all();

        return view('home', compact('rooms', 'themes'));
    }
}
