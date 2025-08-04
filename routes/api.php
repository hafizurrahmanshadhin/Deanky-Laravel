<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\BulkMediaController;
use App\Http\Controllers\Api\DraftPostController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\SocialMediaController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\RolePermissionController;
use App\Http\Controllers\Api\Auth\PasswordResetController;
use App\Http\Controllers\Api\DraftPostVideoTypeController;
use App\Http\Controllers\Api\Auth\PasswordUpdateController;
use App\Http\Controllers\Api\BusinessInformationController;

//! Auth Routes
Route::post('/register', [RegisterController::class, 'Register'])->name('register');
Route::post('/login', [LoginController::class, 'Login'])->name('login');
Route::post('/logout', [LogoutController::class, 'Logout'])->middleware('JWT_Auth')->name('logout');
Route::post('/send-otp', [PasswordResetController::class, 'SendOtpToEmail'])->name('send.otp');
Route::post('/verify-otp', [PasswordResetController::class, 'VerifyOTP'])->name('verify.otp');
Route::post('/reset-password', [PasswordResetController::class, 'ResetPassword'])->name('reset.password');
Route::post('/update-password', [PasswordUpdateController::class, 'updatePassword'])->middleware('JWT_Auth')->name('update.password');

//! Customer Routes
Route::middleware('auth:api')->group(function () {
    // Customer Routes
    Route::controller(CustomerController::class)->group(function () {
        // Route::get('/customers', 'index')->name('customers.index')->middleware('permission:view_customers');
        // Route::get('/customers/{customer_id}', 'show')->name('customers.show')->middleware('permission:view_customer');
        // Route::post('/customers', 'store')->name('customers.store')->middleware('permission:create_customer');
        // Route::post('/customers/{customer_id}', 'update')->name('customers.update')->middleware('permission:update_customer');
        // Route::delete('/customers/{customer_id}', 'destroy')->name('customers.destroy')->middleware('permission:delete_customer');
        // Route::get('/customers-search', 'search')->name('customers.search')->middleware('permission:search_customers');

        Route::get('/customers', 'index')->name('customers.index');
        Route::get('/customers/{customer_id}', 'show')->name('customers.show');
        Route::post('/customers', 'store')->name('customers.store');
        Route::post('/customers/{customer_id}', 'update')->name('customers.update');
        Route::delete('/customers/{customer_id}', 'destroy')->name('customers.destroy');
        Route::get('/customers-search', 'search')->name('customers.search');
    });

    // Social Media Routes
    Route::controller(SocialMediaController::class)->group(function () {
        // Route::post('/customers/{customer_id}/social-media', 'storeOrUpdate')->name('social-media.storeOrUpdate')->middleware('permission:create_social_media');
        // Route::get('/customers/{customer_id}/social-media', 'index')->name('social-media.index')->middleware('permission:view_social_media');
        // Route::delete('/customers/{customer_id}/social-media/{social_media_id}', 'destroy')->name('social-media.destroy')->middleware('permission:delete_social_media');

        Route::post('/customers/{customer_id}/social-media', 'storeOrUpdate')->name('social-media.storeOrUpdate');
        Route::get('/customers/{customer_id}/social-media', 'index')->name('social-media.index');
        Route::delete('/customers/{customer_id}/social-media/{social_media_id}', 'destroy')->name('social-media.destroy');
    });

    // Business Information Routes
    Route::controller(BusinessInformationController::class)->group(function () {
        // Route::get('/customers/{customer_id}/business-information', 'index')->name('business-information.index')->middleware('permission:view_business_information');
        // Route::post('/customers/{customer_id}/business-information', 'storeOrUpdate')->name('business-information.storeOrUpdate')->middleware('permission:create_business_information');
        // Route::post('/customers/{customer_id}/business-information/{business_information_id}', 'update')->name('business-information.update')->middleware('permission:update_business_information');
        // Route::delete('/customers/{customer_id}/business-information/{business_information_id}', 'destroy')->name('business-information.destroy')->middleware('permission:delete_business_information');

        Route::get('/customers/{customer_id}/business-information', 'index')->name('business-information.index');
        Route::post('/customers/{customer_id}/business-information', 'storeOrUpdate')->name('business-information.storeOrUpdate');
        Route::post('/customers/{customer_id}/business-information/{business_information_id}', 'update')->name('business-information.update');
        Route::delete('/customers/{customer_id}/business-information/{business_information_id}', 'destroy')->name('business-information.destroy');
    });

    // Bulk Media Routes
    Route::controller(BulkMediaController::class)->group(function () {
        // Route::post('/bulk-media', 'store')->name('bulk-media.store')->middleware('permission:create_bulk_media');
        // Route::get('/bulk-media', 'index')->name('bulk-media.index')->middleware('permission:view_bulk_media');
        // Route::delete('/bulk-media/{id}', 'destroy')->name('bulk-media.destroy')->middleware('permission:delete_bulk_media');

        Route::post('/bulk-media', 'store')->name('bulk-media.store');
        Route::get('/bulk-media', 'index')->name('bulk-media.index');
        Route::delete('/bulk-media/{id}', 'destroy')->name('bulk-media.destroy');
    });

    // Draft Post Routes
    Route::controller(DraftPostController::class)->group(function () {
        // Route::get('/draft-posts', 'index')->name('draft-posts.index')->middleware('permission:view_draft_posts');
        // Route::get('/draft-posts/{id}', 'show')->name('draft-posts.show')->middleware('permission:view_draft_post');
        // Route::post('/draft-posts', 'store')->name('draft-posts.store')->middleware('permission:create_draft_post');
        // Route::put('/draft-posts/{id}', 'update')->name('draft-posts.update')->middleware('permission:update_draft_post');
        // Route::delete('/draft-posts/{id}', 'destroy')->name('draft-posts.destroy')->middleware('permission:delete_draft_post');
        // Route::get('/draft-posts-filter', 'filter')->name('draft-posts.filter')->middleware('permission:filter_draft_posts');

        Route::get('/draft-posts', 'index')->name('draft-posts.index');
        Route::get('/draft-posts/{id}', 'show')->name('draft-posts.show');
        Route::post('/draft-posts', 'store')->name('draft-posts.store');
        Route::put('/draft-posts/{id}', 'update')->name('draft-posts.update');
        Route::delete('/draft-posts/{id}', 'destroy')->name('draft-posts.destroy');
        Route::get('/draft-posts-filter', 'filter')->name('draft-posts.filter');
    });

    // Task Routes
    Route::controller(TaskController::class)->group(function () {
        // Route::get('/tasks', 'index')->name('tasks.index')->middleware('permission:view_tasks');
        // Route::post('/tasks', 'store')->name('tasks.store')->middleware('permission:create_task');
        // Route::post('/tasks/assign', 'assignUsers')->name('tasks.assign')->middleware('permission:assign_task');
        // Route::get('/task-assigned-user-list/{task_id}', 'showAssignedUsers')->name('tasks.showAssignedUsers');
        // Route::get('/tasks/{id}', 'show')->name('tasks.show')->middleware('permission:view_task');
        // Route::post('/tasks/{id}', 'update')->name('tasks.update')->middleware('permission:update_task');
        // Route::delete('/tasks/{id}', 'destroy')->name('tasks.destroy')->middleware('permission:delete_task');
        // Route::patch('/tasks-priority-update/{id}', 'updatePriority')->name('tasks.updatePriority')->middleware('permission:update_task_priority');
        // Route::patch('/tasks-date-update/{id}', 'updateDates')->name('tasks.updateDates')->middleware('permission:update_task_dates');

        Route::get('/tasks', 'index')->name('tasks.index');
        Route::post('/tasks', 'store')->name('tasks.store');
        Route::post('/tasks/assign', 'assignUsers')->name('tasks.assign');
        Route::get('/task-assigned-user-list/{task_id}', 'showAssignedUsers');
        Route::get('/tasks/{id}', 'show')->name('tasks.show');
        Route::post('/tasks/{id}', 'update')->name('tasks.update');
        Route::delete('/tasks/{id}', 'destroy')->name('tasks.destroy');
        Route::patch('/tasks-priority-update/{id}', 'updatePriority')->name('tasks.updatePriority');
        Route::patch('/tasks-date-update/{id}', 'updateDates')->name('tasks.updateDates');
    });

    // User Routes
    Route::controller(UserController::class)->group(function () {
        // Route::get('/users', 'index')->name('user.index')->middleware('permission:view_users');
        // Route::get('/roles', 'roles')->name('user.roles')->middleware('permission:view_roles');
        // Route::get('/user/{id}', 'show')->name('user.show')->middleware('permission:view_user');
        // Route::post('/user/{id}', 'update')->name('user.update')->middleware('permission:update_user');

        Route::get('/users', 'index')->name('user.index');
        Route::get('/roles', 'roles')->name('user.roles');
        Route::get('/user/{id}', 'show')->name('user.show');
        Route::post('/user/{id}', 'update')->name('user.update');
    });

    // Search Routes
    Route::controller(SearchController::class)->group(function () {
        Route::get('/search', 'search')->name('search');
    });

    // Draft Post Video Type Routes
    Route::controller(DraftPostVideoTypeController::class)->group(function () {
        // Route::get('draft-post-video-types', 'index')->name('draft-post-video-types.index')->middleware('permission:view_draft_post_video_types');
        // Route::post('draft-post-video-types', 'store')->name('draft-post-video-types.store')->middleware('permission:create_draft_post_video_type');
        // Route::get('draft-post-video-types/{id}', 'show')->name('draft-post-video-types.show')->middleware('permission:view_draft_post_video_type');
        // Route::post('draft-post-video-types/{id}', 'update')->name('draft-post-video-types.update')->middleware('permission:update_draft_post_video_type');
        // Route::delete('draft-post-video-types/{id}', 'destroy')->name('draft-post-video-types.destroy')->middleware('permission:delete_draft_post_video_type');

        Route::get('draft-post-video-types', 'index')->name('draft-post-video-types.index');
        Route::post('draft-post-video-types', 'store')->name('draft-post-video-types.store');
        Route::get('draft-post-video-types/{id}', 'show')->name('draft-post-video-types.show');
        Route::post('draft-post-video-types/{id}', 'update')->name('draft-post-video-types.update');
        Route::delete('draft-post-video-types/{id}', 'destroy')->name('draft-post-video-types.destroy');
    });

    // Role Permission Routes
    Route::post('/assign-role/{id}', [RolePermissionController::class, 'assignRole'])->middleware('role:admin');
    Route::post('/assign-permission/{id}', [RolePermissionController::class, 'assignPermission'])->middleware('role:admin');
    Route::get('/permissions', [RolePermissionController::class, 'permissions'])->middleware('role:admin');

    // Fetch all the users email
    Route::get('/user-email-list', [UserController::class, 'UserEmailList']);
    Route::get('/search-user-email', [UserController::class, 'SearchUserEmail']);
});
