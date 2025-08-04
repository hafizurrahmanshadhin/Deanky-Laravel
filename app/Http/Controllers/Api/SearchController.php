<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\DraftPostResource;
use App\Models\DraftPost;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller {
    /**
     * Search for draft posts by title.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
            ]);

            $draftPosts = DraftPost::where('title', 'like', '%' . $validated['title'] . '%')->get();

            return Helper::jsonResponse(true, 'Data fetched successfully', 200, DraftPostResource::collection($draftPosts));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
