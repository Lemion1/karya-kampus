<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function handle(Request $request): View|RedirectResponse
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:150'],
                'subject' => ['required', 'string', 'max:150'],
                'message' => ['required', 'string', 'min:10', 'max:2000'],
            ]);

            return redirect()
                ->route('contact')
                ->with('status', 'Pesan Anda berhasil dikirim ke tim pengelola KaryaKampus.');
        }

        return view('pages.contact');
    }
}
