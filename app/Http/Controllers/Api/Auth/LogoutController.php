<?php

namespace App\Http\Controllers\Api\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\JsonResponse;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class LogoutController extends Controller {
    /**
     * Log out the authenticated user.
     *
     * @return JsonResponse
     */
    public function Logout(): JsonResponse {
        try {
            //* Invalidate the JWT token
            JWTAuth::invalidate(JWTAuth::getToken());

            return Helper::jsonResponse(true, 'Logout successfully', 200);
        } catch (TokenExpiredException $e) {
            return Helper::jsonResponse(false, 'Token has expired', 401);
        } catch (TokenInvalidException $e) {
            return Helper::jsonResponse(false, 'Token is invalid', 401);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Logout failed', 500, ['error' => $e->getMessage()]);
        }
    }
}
