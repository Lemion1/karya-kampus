<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiVersionHeaders
{
    public function handle(Request $request, Closure $next, string $version = '1.0', string $deprecated = 'false'): Response
    {
        $response = $next($request);

        $response->headers->set('X-API-Version', $version);

        if ($deprecated === 'true') {
            $response->headers->set('Deprecation', 'true');
        }

        return $response;
    }
}
