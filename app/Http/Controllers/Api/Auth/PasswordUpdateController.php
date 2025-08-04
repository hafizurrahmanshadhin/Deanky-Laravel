<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Helper;
use App\Http\Requests\Auth\UpdatePasswordRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Exception;

class PasswordUpdateController extends Controller
{
    /**
     * Change the user's password.
     *
     * @param UpdatePasswordRequest $request
     * @return JsonResponse
     */
    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        try {
            $user = auth()->user();

            if (!Hash::check($request->input('current_password'), $user->password)) {
                return Helper::jsonResponse(false, 'Current password is incorrect', 400);
            }

            if ($request->input('new_password') !== $request->input('confirm_password')) {
                return Helper::jsonResponse(false, 'New password and confirm password do not match', 400);
            }

            $user->update([
                'password' => Hash::make($request->input('new_password')),
            ]);

            return Helper::jsonResponse(true, 'Password updated successfully', 200);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to update password', 500, ['error' => $e->getMessage()]);
        }
    }
}
