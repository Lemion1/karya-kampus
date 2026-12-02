<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class ThemeController extends Controller
{
    public function toggle(Request $request): RedirectResponse
    {
        $currentTheme = $request->cookie('theme', 'light');
        $nextTheme = $currentTheme === 'dark' ? 'light' : 'dark';

        Cookie::queue('theme', $nextTheme, 60 * 24 * 30);

        return back()->with('status', "Tema tampilan diubah ke mode {$nextTheme}.");
    }
}
