<?php

namespace App\Http\Controllers\Api;

use Exception;
use Carbon\Carbon;
use App\Models\Task;
use App\Helpers\Helper;
use App\Models\DraftPost;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Http\Requests\DraftPostRequest;
use App\Http\Resources\DraftPostResource;

class DraftPostController extends Controller
{
    /**
     * Display a listing of the draft posts.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $draftPosts = DraftPost::all();
            return Helper::jsonResponse(true, 'Data fetched successfully', 200, DraftPostResource::collection($draftPosts));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Filter the draft posts by month.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function filter(Request $request): JsonResponse
    {
        try {
            $monthName = $request->input('month');

            if (empty($monthName)) {
                return Helper::jsonResponse(false, 'Month is required', 400);
            }

            $year = now()->year;

            $validMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

            if (!in_array($monthName, $validMonths)) {
                return Helper::jsonResponse(false, 'Invalid month name', 400);
            }

            //* Convert the month name to a number (1 to 12)
            $monthNumber = date('m', strtotime($monthName));

            //~ Filter the DraftPosts by the provided month and the current year
            $draftPosts = DraftPost::whereYear('scheduling_date', $year)
                ->whereMonth('scheduling_date', $monthNumber)
                ->get();

            return Helper::jsonResponse(true, 'Filtered data fetched successfully', 200, DraftPostResource::collection($draftPosts));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }


    /**
     * Display the specified draft post.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        try {
            $draftPost = DraftPost::findOrFail($id);
            return Helper::jsonResponse(true, 'Data fetched successfully', 200, new DraftPostResource($draftPost));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 404, $e->getMessage());
        }
    }

    /**
     * Store a newly created draft post in storage.
     *
     * @param DraftPostRequest $request
     * @return JsonResponse
     */
    public function store(DraftPostRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $draftPost = DraftPost::create($validated);
            $draftPost->bulkMedia()->attach($validated['bulk_media_ids']);
            $draftPost->draftPostVideoTypes()->attach($validated['draft_post_video']);

            $taskData = [
                'draft_post_id' => $draftPost->id,
                'task_name' => $draftPost->title,
                'task_status' => 'inprocess',
                'start_date' => now(),
                'end_date' => now()->addDays(7),
                'priority' => 'normal',
            ];

            $task = Task::create($taskData);

            return Helper::jsonResponse(true, 'Data stored successfully', 201, [
                'draft_post' => new DraftPostResource($draftPost->load('bulkMedia', 'draftPostVideoTypes')),
                'task' => new TaskResource($task),
            ]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update the specified draft post in storage.
     *
     * @param DraftPostRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(DraftPostRequest $request, int $id): JsonResponse
    {
        try {
            $draftPost = DraftPost::findOrFail($id);
            $validated = $request->validated();
            $draftPost->update($validated);

            if (isset($validated['bulk_media_ids'])) {
                $draftPost->bulkMedia()->sync($validated['bulk_media_ids']);
            }

            if (isset($validated['draft_post_video'])) {
                $draftPost->draftPostVideoTypes()->sync($validated['draft_post_video']);
            }

            if ($draftPost->wasChanged('title')) {
                $draftPost->tasks()->update([
                    'task_name' => $draftPost->title,
                ]);
            }

            return Helper::jsonResponse(true, 'Data updated successfully', 200, new DraftPostResource($draftPost->load('bulkMedia', 'draftPostVideoTypes')));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 404, $e->getMessage());
        }
    }

    /**
     * Remove the specified draft post from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        try {
            $draftPost = DraftPost::findOrFail($id);

            $draftPost->tasks()->delete();
            $draftPost->delete();

            return Helper::jsonResponse(true, 'Draft post deleted successfully', 200);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
