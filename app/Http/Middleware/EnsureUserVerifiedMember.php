<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserVerifiedMember
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_verified_member) {
            abort(403, 'Fitur ini hanya tersedia untuk anggota kampus terverifikasi.');
        }

        return $next($request);
    }
}
