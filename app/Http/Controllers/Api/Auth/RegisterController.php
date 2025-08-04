<?php

namespace App\Http\Controllers\Api\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\RegisterResource;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller {
    /**
     * Register a new user.
     *
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function Register(RegisterRequest $request): JsonResponse {
        try {
            $user = $this->createUser($request);

            if ($request->hasFile('avatar')) {
                $this->uploadUserAvatar($user, $request);
            }

            $credentials = ['email' => $user->email, 'password' => $request->input('password')];
            if (!$token = auth()->attempt($credentials)) {
                return Helper::jsonResponse(false, 'Authentication Failed', 401);
            }

            return response()->json([
                'status'     => true,
                'message'    => 'User Successfully Registered',
                'code'       => 201,
                'token_type' => 'bearer',
                'token'      => $token,
                'data'       => new RegisterResource($user),
            ], 201);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'User Registration Failed', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Create a new user.
     *
     * @param RegisterRequest $request
     * @return User
     */
    private function createUser(RegisterRequest $request): User {
        return User::create([
            'name'     => $request->input('name'),
            'email'    => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);
    }

    /**
     * Upload user avatar.
     *
     * @param User $user
     * @param RegisterRequest $request
     * @return void
     */
    private function uploadUserAvatar(User $user, RegisterRequest $request): void {
        $avatar     = $request->file('avatar');
        $avatarName = time() . '_' . $avatar->getClientOriginalName();
        $avatarPath = Helper::fileUpload($avatar, 'profile_picture', $avatarName);

        $user->update([
            'avatar' => $avatarPath,
        ]);
    }
}
