<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\SocialMediaRequest;
use App\Http\Resources\SocialMediaResource;
use App\Models\Customer;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class SocialMediaController extends Controller {
    /**
     * Get a list of social media information records for a specific customer.
     *
     * @param int $customer_id
     * @return JsonResponse
     */
    public function index(int $customer_id): JsonResponse {
        try {
            $customer               = Customer::findOrFail($customer_id);
            $socialMediaInformation = $customer->socialMediaInformation()->whereNull('deleted_at')->get();

            return Helper::jsonResponse(true, 'Social media information retrieved successfully', 200, SocialMediaResource::collection($socialMediaInformation));
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Customer not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to retrieve social media information', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Store or update social media information in storage.
     *
     * @param SocialMediaRequest $request
     * @param int $customer_id
     * @return JsonResponse
     */
    public function storeOrUpdate(SocialMediaRequest $request, int $customer_id): JsonResponse {
        try {
            $customer = Customer::findOrFail($customer_id);

            $socialMedia = $customer->socialMediaInformation()->updateOrCreate(
                ['platform' => $request->input('platform')],
                $request->validated()
            );

            $message    = $socialMedia->wasRecentlyCreated ? 'Social media information created successfully' : 'Social media information updated successfully';
            $statusCode = $socialMedia->wasRecentlyCreated ? 201 : 200;

            return Helper::jsonResponse(true, $message, $statusCode, new SocialMediaResource($socialMedia));
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Customer not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to store or update social media information', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified social media information from storage.
     *
     * @param int $customer_id
     * @param int $social_media_id
     * @return JsonResponse
     */
    public function destroy(int $customer_id, int $social_media_id): JsonResponse {
        try {
            $customer    = Customer::findOrFail($customer_id);
            $socialMedia = $customer->socialMediaInformation()->findOrFail($social_media_id);

            $socialMedia->delete();

            return Helper::jsonResponse(true, 'Social media information deleted successfully', 200);
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Social media information not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to delete social media information', 500, ['message' => $e->getMessage()]);
        }
    }
}
