<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller {
    /**
     * Display a listing of the customers.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse {
        try {
            $customers = Customer::whereNull('deleted_at')->where('status', 'active')->get();
            return Helper::jsonResponse(true, 'Customers retrieved successfully', 200, CustomerResource::collection($customers));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to retrieve customers', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified customer.
     *
     * @param int $customer_id
     * @return JsonResponse
     */
    public function show(int $customer_id): JsonResponse {
        try {
            $customer = Customer::with(['socialMediaInformation', 'businessInformation'])->findOrFail($customer_id);
            return Helper::jsonResponse(true, 'Customer retrieved successfully', 200, new CustomerResource($customer));
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Customer not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to retrieve customer', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created customer in storage.
     *
     * @param CustomerRequest $request
     * @return JsonResponse
     */
    public function store(CustomerRequest $request): JsonResponse {
        try {
            $validatedData            = $request->validated();
            $validatedData['user_id'] = Auth::id();

            $customer = Customer::create($validatedData);

            return Helper::jsonResponse(true, 'Customer created successfully', 201, new CustomerResource($customer));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to create customer', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified customer in storage.
     *
     * @param CustomerRequest $request
     * @param int $customer_id
     * @return JsonResponse
     */
    public function update(CustomerRequest $request, int $customer_id): JsonResponse {
        try {
            $customer = Customer::findOrFail($customer_id);

            $validatedData = $request->validated();

            //* If the email is the same as the current customer's email, remove the unique validation rule
            if ($request->email === $customer->email) {
                unset($validatedData['email']);
            }

            //* If the phone is the same as the current customer's phone, remove the unique validation rule
            if ($request->phone === $customer->phone) {
                unset($validatedData['phone']);
            }

            $customer->update($validatedData);

            return Helper::jsonResponse(true, 'Customer updated successfully', 200, new CustomerResource($customer));
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Customer not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to update customer', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified customer from storage.
     *
     * @param int $customer_id
     * @return JsonResponse
     */
    public function destroy(int $customer_id): JsonResponse {
        try {
            $customer = Customer::findOrFail($customer_id);
            $customer->delete();

            return Helper::jsonResponse(true, 'Customer deleted successfully', 200);
        } catch (ModelNotFoundException $e) {
            return Helper::jsonResponse(false, 'Customer not found', 404, ['message' => $e->getMessage()]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to delete customer', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Search for customers by first_name, last_name, email, or phone.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse {
        try {
            $validated = $request->validate([
                'query' => 'required|string|max:255',
            ]);

            $query = $validated['query'];

            $customers = Customer::where('first_name', 'like', "%$query%")
                ->orWhere('last_name', 'like', "%$query%")
                ->orWhere('email', 'like', "%$query%")
                ->orWhere('phone', 'like', "%$query%")
                ->get();

            return Helper::jsonResponse(true, 'Data fetched successfully', 200, CustomerResource::collection($customers));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
