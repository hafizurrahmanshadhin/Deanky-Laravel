<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BusinessInformationRequest;
use App\Http\Requests\BusinessInformationStaticDataRequest;
use App\Http\Resources\BusinessInformationResource;
use App\Models\BusinessInformation;
use App\Models\Customer;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class BusinessInformationController extends Controller {
    /**
     * Get a list of business information records for a specific customer.
     *
     * @param int $customer_id
     * @return JsonResponse
     */
    public function index(int $customer_id): JsonResponse {
        try {
            $customer            = Customer::findOrFail($customer_id);
            $businessInformation = $customer->businessInformation()->whereNull('deleted_at')->get();

            return Helper::jsonResponse(true, 'Business information retrieved successfully', 200, BusinessInformationResource::collection($businessInformation));
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Customer not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to retrieve business information', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Store multiple business information records in storage.
     *
     * @param BusinessInformationStaticDataRequest $request
     * @param int $customer_id
     * @return JsonResponse
     */
    // public function staticDataStore(BusinessInformationStaticDataRequest $request, int $customer_id): JsonResponse {
    //     try {
    //         $customer = Customer::findOrFail($customer_id);

    //         $data = $request->input('data');

    //         //* Validate the types
    //         for ($i = 0; $i < 5; $i++) {
    //             if ($i < 3 && $data[$i]['type'] !== 'text') {
    //                 return Helper::jsonResponse(false, 'The first 3 data types should be text.', 422);
    //             }
    //             if ($i >= 3 && $data[$i]['type'] !== 'textarea') {
    //                 return Helper::jsonResponse(false, 'The last 2 data types should be textarea.', 422);
    //             }
    //         }

    //         $businessInformation = [];
    //         foreach ($data as $item) {
    //             $businessInformation[] = $customer->businessInformation()->create($item);
    //         }

    //         return Helper::jsonResponse(true, 'Business information created successfully', 201, BusinessInformationResource::collection($businessInformation));
    //     } catch (ModelNotFoundException $e) {
    //         return Helper::jsonResponse(false, 'Customer not found', 404, ['message' => $e->getMessage()]);
    //     } catch (Exception $e) {
    //         return Helper::jsonResponse(false, 'Failed to create business information', 500, ['message' => $e->getMessage()]);
    //     }
    // }

    /**
     * Store a newly created business information in storage.
     *
     * @param BusinessInformationRequest $request
     * @param int $customer_id
     * @return JsonResponse
     */
    // public function store(BusinessInformationRequest $request, int $customer_id): JsonResponse {
    //     try {
    //         $customer            = Customer::findOrFail($customer_id);
    //         $businessInformation = $customer->businessInformation()->create($request->validated());
    //         return Helper::jsonResponse(true, 'Business information created successfully', 201, new BusinessInformationResource($businessInformation));
    //     } catch (ModelNotFoundException $e) {
    //         return Helper::jsonResponse(false, 'Customer not found', 404, ['message' => $e->getMessage()]);
    //     } catch (Exception $e) {
    //         return Helper::jsonResponse(false, 'Failed to create business information', 500, ['message' => $e->getMessage()]);
    //     }
    // }

    /**
     * Store or update multiple business information records in storage.
     *
     * @param BusinessInformationRequest $request
     * @param int $customer_id
     * @return JsonResponse
     */
    public function storeOrUpdate(BusinessInformationRequest $request, int $customer_id): JsonResponse {
        try {
            $customer = Customer::findOrFail($customer_id);
            $data     = $request->input('data');

            $businessInformation = [];
            foreach ($data as $item) {
                $businessInfo = $customer->businessInformation()
                    ->where('question', $item['question'])
                    ->first();

                if ($businessInfo) {
                    $businessInfo->update($item);
                } else {
                    $businessInfo = $customer->businessInformation()->create($item);
                }
                $businessInformation[] = $businessInfo;
            }

            return Helper::jsonResponse(
                true,
                'Business information processed successfully',
                200,
                BusinessInformationResource::collection($businessInformation)
            );
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Customer not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to process business information', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified business information in storage.
     *
     * @param BusinessInformationRequest $request
     * @param int $business_information_id
     * @return JsonResponse
     */
    public function update(BusinessInformationRequest $request, int $business_information_id): JsonResponse {
        try {
            $businessInformation = BusinessInformation::findOrFail($business_information_id);
            $businessInformation->update($request->validated());
            return Helper::jsonResponse(true, 'Business information updated successfully', 200, new BusinessInformationResource($businessInformation));
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Business information not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to update business information', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified business information from storage.
     *
     * @param int $business_information_id
     * @return JsonResponse
     */
    public function destroy(int $business_information_id): JsonResponse {
        try {
            $businessInformation = BusinessInformation::findOrFail($business_information_id);
            $businessInformation->delete();
            return Helper::jsonResponse(true, 'Business information deleted successfully', 200);
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Business information not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to delete business information', 500, ['message' => $e->getMessage()]);
        }
    }
}
