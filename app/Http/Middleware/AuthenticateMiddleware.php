<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthenticateMiddleware {
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @param string|null $guard
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $guard = null): mixed {
        try {
            // Authenticate the user using JWTAuth
            JWTAuth::parseToken()->authenticate();

            if (Auth::guard($guard)->guest()) {
                return Helper::jsonResponse(false, 'Unauthorized', 401);
            }

            return $next($request);
        } catch (UnauthorizedHttpException $e) {
            if ($e->getMessage() === 'The token has been blacklisted') {
                return Helper::jsonResponse(false, 'Token has been blacklisted', 401);
            }

            throw $e;
        } catch (TokenInvalidException $e) {
            return Helper::jsonResponse(false, 'Token is invalid', 401);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Unauthorized', 401);
        }
    }
}
