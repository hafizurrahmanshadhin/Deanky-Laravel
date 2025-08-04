<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Validator;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $user = User::select('id', 'name', 'avatar', 'email', 'role')->paginate();
            return Helper::jsonResponse(true, 'User information retrieved successfully', 200, $user);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to retrieve user information', 500, ['message' => $e->getMessage()]);
        }
    }

    public function update($id, Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $user = User::find($id);

            if (!$user) {
                return Helper::jsonResponse(false, 'User not found', 404, ['message' => 'User not found']);
            }

            if ($request->hasFile('avatar')) {
                $this->uploadUserAvatar($user, $request);
            }

            // Only update the fields that exist in $validatedData
            $user->update($validatedData);

            return Helper::jsonResponse(true, 'User information updated successfully', 200, $user);

        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to update user information', 500, ['message' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        try {
            $user = User::select('id', 'name', 'email', 'avatar', 'role')->find($id);

            if (!$user) {
                return Helper::jsonResponse(false, 'User not found', 404, ['message' => 'User not found']);
            }

            return Helper::jsonResponse(true, 'User information retrieved successfully', 200, $user);

        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to retrieve User information', 500, ['message' => $e->getMessage()]);
        }
    }

    public function roles()
    {
        $roles = ['admin', 'moderator', 'editor', 'user'];
        return Helper::jsonResponse(true, 'User roles retrieved successfully', 200, $roles);
    }

    /**
     * Upload user avatar.
     *
     * @param User $user
     * @param RegisterRequest $request
     * @return void
     */
    private function uploadUserAvatar(User $user, RegisterRequest $request): void
    {
        $avatar = $request->file('avatar');
        $avatarName = time() . '_' . $avatar->getClientOriginalName();
        $avatarPath = Helper::fileUpload($avatar, 'profile_picture', $avatarName);

        $user->update([
            'avatar' => $avatarPath,
        ]);
    }

    /**
     * Get user email list.
     *
     * @return JsonResponse
     */
    public function UserEmailList(): JsonResponse
    {
        try {
            $users = User::select('id', 'email')->get();
            return Helper::jsonResponse(true, 'Users email list fetched successfully', 200, $users);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Search users by email.
     *
     * @param Request $request
     */
    public function SearchUserEmail(Request $request)
    {
        // $request->validate([
        //     'email' => 'required|string',
        // ]);

        // $validation = Validator::make($request->all(), [
        //     'email' => 'required|string',
        // ]);

        // if ($validation->fails()) {
        //     return Helper::jsonResponse(false, 'Validation error', 422, [
        //         'errors' => $validation->errors(),
        //     ]);
        // }

        try {
            $email = $request->email;
            $users = User::select('id', 'email')
                ->where('email', 'like', '%' . $email . '%')
                ->get();

            return Helper::jsonResponse(true, 'Users email list fetched successfully', 200, $users);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
