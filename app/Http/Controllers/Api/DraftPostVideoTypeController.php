<?php

namespace App\Http\Controllers\Api;

use App\Models\DraftPostVideoType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Helpers\Helper;

class DraftPostVideoTypeController extends Controller
{
    /**
     * Display a listing of the video types.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $videoTypes = DraftPostVideoType::whereNull('deleted_at')->get();
            return Helper::jsonResponse(true, 'Video types retrieved successfully', 200, $videoTypes);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to retrieve video types', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created video type in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'video_type' => 'required|string|max:255',
                'comment' => 'nullable|string',
            ]);

            $videoType = DraftPostVideoType::create($validated);

            return Helper::jsonResponse(true, 'Video type created successfully', 201, $videoType);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to create video type', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified video type.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $videoType = DraftPostVideoType::findOrFail($id);
            return Helper::jsonResponse(true, 'Video type retrieved successfully', 200, $videoType);
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Video type not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to retrieve video type', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified video type in storage.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $videoType = DraftPostVideoType::findOrFail($id);

            $validated = $request->validate([
                'video_type' => 'required|string|max:255',
                'comment' => 'nullable|string',
            ]);

            $videoType->update($validated);

            return Helper::jsonResponse(true, 'Video type updated successfully', 200, $videoType);
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Video type not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to update video type', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified video type from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $videoType = DraftPostVideoType::findOrFail($id);
            $videoType->delete();

            return Helper::jsonResponse(true, 'Video type deleted successfully', 200);
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Video type not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to delete video type', 500, ['message' => $e->getMessage()]);
        }
    }
}
