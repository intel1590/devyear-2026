<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyDevYearToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('devyear.api_token', '');
        $provided = (string) $request->bearerToken();

        if ($expected === '' || $provided === '' || ! hash_equals($expected, $provided)) {
            return response()->json(['message' => 'Unauthorised. Check your DevYear API token.'], 401);
        }

        return $next($request);
    }
}
