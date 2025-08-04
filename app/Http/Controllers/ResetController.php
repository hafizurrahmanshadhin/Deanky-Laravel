<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class ResetController extends Controller {
    /**
     *^ Run Migrations and Seed the Database with Optimized Clear Cache
     *
     * @return JsonResponse
     */
    public function RunMigrations(): JsonResponse {

        try {
            //~ This will run the migrations and seed the database
            // Artisan::call('migrate:fresh --seed');

            //$ This will run the migrations and reset the database
            // Artisan::call('migrate:fresh');

            //* Optimize the framework for better performance
            Artisan::call('optimize:clear');

            //! Create a cache file for faster configuration loading.
            Artisan::call('config:cache');

            //# Create a route cache file for faster route registration.
            // Artisan::call('route:cache');

            //& Start processing jobs on the queue as a daemon.
            //% Artisan::call('queue:work');

            //? JSON response for the API
            return Helper::jsonResponse(true, 'Migrations have been Refreshed, Seeded, and Cache Cleared!', 200);
        } catch (Exception $e) {
            /// Log the error message
            Log::error('Error running migrations: ' . $e->getMessage(), ['exception' => $e]);

            //// JSON response for the API
            return Helper::jsonResponse(false, 'An error occurred while running migrations.', 500);
        }
    }
}
