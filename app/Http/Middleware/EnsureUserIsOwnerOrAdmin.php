<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsOwnerOrAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(403);
        }

        if ($user->role === UserRole::Admin) {
            return $next($request);
        }

        $model = $request->route('publication') ?? $request->route('event');

        if ($model !== null && isset($model->user_id) && (int) $model->user_id === $user->id) {
            return $next($request);
        }

        abort(403, 'Anda bukan pemilik resource ini.');
    }
}
