<?php
namespace App\Http\Controllers\Api;

use Exception;
use App\Models\User;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class RolePermissionController extends Controller
{
    /**
     * Assign a role to a user.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function assignRole(Request $request, int $id): JsonResponse
    {
        try {
            $user = User::findOrFail($id);

            $validated = $request->validate([
                'role' => ['required', 'in:moderator,editor,user'],
            ]);

            if (!auth()->user()->isAdmin()) {
                return Helper::jsonResponse(false, 'Unauthorized', 403);
            }

            $user->role = $validated['role'];
            $user->save();

            return Helper::jsonResponse(true, 'Role assigned successfully', 200);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Assign permissions to a user.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function assignPermission(Request $request, int $id): JsonResponse
    {
        try {
            $user = User::findOrFail($id);

            $validated = $request->validate([
                'permissions' => ['required', 'array'],
                'permissions.*' => ['string'],
            ]);

            $user->permissions = $validated['permissions'];
            $user->save();

            return Helper::jsonResponse(true, 'Permissions assigned successfully', 200);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }


    public function permissions(): JsonResponse
    {
        $permissions = [
            [
            'customer' => [
                "view_customers",
                "view_customer",
                "create_customer",
                "update_customer",
                "delete_customer",
                "search_customers"
            ],
            'social_media' => [
                "create_social_media",
                "view_social_media",
                "delete_social_media"
            ],
            'business_information' => [
                "view_business_information",
                "create_business_information",
                "update_business_information",
                "delete_business_information"
            ],
            'bulk_media' => [
                "create_bulk_media",
                "view_bulk_media",
                "delete_bulk_media"
            ],
            'draft_posts' => [
                "view_draft_posts",
                "view_draft_post",
                "create_draft_post",
                "update_draft_post",
                "delete_draft_post",
                "filter_draft_posts"
            ],
            'tasks' => [
                "view_tasks",
                "create_task",
                "assign_task",
                "view_task",
                "update_task",
                "delete_task",
                "update_task_priority",
                "update_task_dates"
            ],
            'users' => [
                "view_users",
                "view_roles",
                "view_user",
                "update_user"
            ],
            'search' => [
                "search"
            ],
            'draft_post_video_types' => [
                "view_draft_post_video_types",
                "create_draft_post_video_type",
                "view_draft_post_video_type",
                "update_draft_post_video_type",
                "delete_draft_post_video_type"
            ]
        ]
        ];
        return Helper::jsonResponse(true, 'Permission Fateh successfully', 200, $permissions);
    }

}
