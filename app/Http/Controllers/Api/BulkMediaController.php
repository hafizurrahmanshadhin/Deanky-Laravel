<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\BulkMediaResource;
use App\Models\BulkMedia;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BulkMediaController extends Controller {

    public function index(): JsonResponse
    {
        $draftPosts = BulkMedia::all();
        return response()->json(['success' => true, 'data' => $draftPosts], 200);
    }

    /**
     * Store newly created resources in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse {
        $validator = Validator::make($request->all(), [
            'media_url'   => 'required|array',
            'media_url.*' => 'file|mimes:jpeg,png,jpg,gif,svg,mp4,avi,mov|max:10240',
        ]);

        if ($validator->fails()) {
            return Helper::jsonResponse(false, 'Validation Error', 422, $validator->errors());
        }

        try {
            $user = $request->user();

            if (!$user) {
                return Helper::jsonResponse(false, 'User not authenticated', 401);
            }

            $mediaFiles = $request->file('media_url');

            if (!is_array($mediaFiles)) {
                return Helper::jsonResponse(false, 'No files uploaded', 400);
            }

            $bulkMediaResources = [];

            foreach ($mediaFiles as $key => $media) {
                // Generate a unique name for the media file (whether image or video)
                $mediaName = ($key + 1) . '_' . time() . '_' . $media->getClientOriginalName();

                // Use the helper to upload the file
                $mediaPath = Helper::fileUpload($media, 'bulk_media', $mediaName);

                if (!$mediaPath) {
                    return Helper::jsonResponse(false, 'File upload failed', 500);
                }

                // Create a new BulkMedia entry
                $bulkMedia = BulkMedia::create([
                    'user_id'   => $user->id,
                    'media_url' => $mediaPath,
                ]);

                // Add the BulkMediaResource to the response array
                $bulkMediaResources[] = new BulkMediaResource($bulkMedia);
            }


            return Helper::jsonResponse(true, 'Media uploaded successfully', 201, $bulkMediaResources);

        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred while uploading media', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(Request $request, $id) {
        try {
            $user = $request->user();

            if (!$user) {
                return Helper::jsonResponse(false, 'User not authenticated', 401);
            }

            $bulkMedia = BulkMedia::where('id', $id)->where('user_id', $user->id)->first();

            if (!$bulkMedia) {
                return Helper::jsonResponse(false, 'Media not found', 404);
            }

            $mediaPath = public_path($bulkMedia->media_url);
            Helper::fileDelete($mediaPath);
            $bulkMedia->delete();
            return Helper::jsonResponse(true, 'Media deleted successfully', 200);

        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred while deleting media', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
