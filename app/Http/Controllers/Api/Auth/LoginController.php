<?php

namespace App\Http\Controllers\Api\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\LoginResource;
use Exception;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller {
    /**
     * Log in the user.
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function Login(LoginRequest $request): JsonResponse {
        try {
            $credentials = [
                'email'    => $request->input('email'),
                'password' => $request->input('password'),
            ];

            $token = auth()->attempt($credentials);

            if (!$token) {
                return Helper::jsonResponse(false, 'Unauthorized', 401);
            }

            $user = auth()->user();

            //* Check if the user's status is active
            if ($user->status !== 'active') {
                auth()->logout();
                return Helper::jsonResponse(false, 'Your account is inactive. Please contact the administrator.', 403);
            }

            return response()->json([
                'status'     => true,
                'message'    => 'User Logged in Successfully.',
                'code'       => 200,
                'token_type' => 'bearer',
                'token'      => $token,
                'data'       => new LoginResource($user),
            ]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'User Login Failed', 500, ['error' => $e->getMessage()]);
        }
    }
}
