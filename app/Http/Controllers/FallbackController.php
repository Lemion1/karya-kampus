<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FallbackController extends Controller
{
    public function __invoke(Request $request): Response
    {
        return response()->view('errors.404', [
            'requestedPath' => $request->path(),
        ], 404);
    }
}
