<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Tymon\JWTAuth\Facades\JWTAuth;
use Closure;
use Illuminate\Auth\GenericUser;


class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return response('unauthorized',401);
        }
    }

    public function handle($request, Closure $next, ...$guards)
    {
        try {
            $token = JWTAuth::getToken();
            $tokenParts = explode(".", $token);
            $tokenPayload = base64_decode($tokenParts[1]);
            $jwtPayload = json_decode($tokenPayload);
            session(
                [
                    'rrhh_id' => $jwtPayload->rrhh_id
                ]
            );
            return $next($request);

        } catch (\Throwable $th) {
            return response('Usuario no autorizado.', 401);
        }
    }
}
