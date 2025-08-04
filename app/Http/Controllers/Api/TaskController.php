<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\AssignTask;
use App\Models\Comment;
use App\Models\DraftPost;
use App\Models\Task;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    /**
     * Display a listing of the tasks.
     *
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $tasks = Task::query();

            // Filter by priority
            if ($request->has('priority') && in_array($request->priority, ['urgent', 'high', 'normal', 'low'])) {
                $tasks->where('priority', $request->priority);
            }


            // Filter by date range (today, this week, this year)
            if ($request->has('date')) {
                switch ($request->date) {
                    case 'today':
                        $tasks->whereDate('end_date', today());
                        break;

                    case 'this_week':
                        $tasks->whereBetween('start_date', [now()->startOfWeek(), now()->endOfWeek()])
                            ->orWhereBetween('end_date', [now()->startOfWeek(), now()->endOfWeek()]);
                        break;

                    case 'this_year':
                        $tasks->whereYear('start_date', now()->year)
                            ->orWhereYear('end_date', now()->year);
                        break;
                }
            }


            $tasks = $tasks->get();
            return Helper::jsonResponse(true, 'Data fetched successfully', 200, TaskResource::collection($tasks));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Store a newly created task in storage.
     *
     * @param StoreTaskRequest $request
     * @return JsonResponse
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        try {
            if ($request->filled('draft_post_id')) {
                $draft_post_id = $request->input('draft_post_id');
            } else {
                $draftPostData = [
                    'title' => $request->input('task_name'),
                    'platform' => $request->input('platform', []),
                    'scheduling_date' => $request->input('scheduling_date', now()),
                    'place' => $request->input('place', null),
                    'link_to_chain_store' => $request->input('link_to_chain_store', null),
                    'post_type' => $request->input('post_type', 'post'),
                ];

                $draftPost = DraftPost::create($draftPostData);

                if ($request->has('bulk_media_ids')) {
                    $draftPost->bulkMedia()->attach($request->input('bulk_media_ids'));
                }

                $draft_post_id = $draftPost->id;
            }

            $taskData = $request->only([
                'task_name',
                'task_status',
                'start_date',
                'end_date',
                'priority',
            ]);
            $taskData['draft_post_id'] = $draft_post_id;

            $task = Task::create($taskData);
            Comment::create([
                'task_id' => $task->id,
                'user_id' => $request->input('user_id'),
                'comment' => $request->input('comment'),
            ]);

            return Helper::jsonResponse(true, 'Data stored successfully', 201, new TaskResource($task));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Display the specified task.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $task = Task::find($id);

            if (!$task) {
                return Helper::jsonResponse(false, 'Task not found', 404);
            }

            return Helper::jsonResponse(true, 'Data fetched successfully', 200, new TaskResource($task));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update the specified task in storage.
     *
     * @param UpdateTaskRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateTaskRequest $request, int $id): JsonResponse
    {
        try {
            $task = Task::find($id);

            if (!$task) {
                return Helper::jsonResponse(false, 'Task not found', 404);
            }

            $task->update($request->all());

            return Helper::jsonResponse(true, 'Data updated successfully', 200, new TaskResource($task));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Remove the specified task from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $task = Task::find($id);

            if (!$task) {
                return Helper::jsonResponse(false, 'Task not found', 404);
            }

            // Check if the task has a related draft post
            $draftPost = $task->draftPost;

            // Delete the task first to avoid foreign key constraint violation
            $task->delete();

            // If the draft post exists, delete it
            if ($draftPost) {
                $draftPost->delete();
            }

            return Helper::jsonResponse(true, 'Task and related draft post deleted successfully', 200);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Assign users to a task.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function assignUsers(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'task_id' => 'required|exists:tasks,id',
                'customer_ids' => 'required|array',
                'customer_ids.*' => 'exists:customers,id',
            ]);

            if ($validator->fails()) {
                return Helper::jsonResponse(false, 'Validation failed', 422, $validator->errors());
            }

            $task_id = $request->input('task_id');
            $customer_ids = $request->input('customer_ids');

            foreach ($customer_ids as $customer_id) {
                AssignTask::create([
                    'task_id' => $task_id,
                    'customer_id' => $customer_id,
                ]);
            }

            return Helper::jsonResponse(true, 'Customers assigned successfully', 201);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show the list of users assigned to a specific task.
     *
     * @param int $task_id
     * @return JsonResponse
     */
    public function showAssignedUsers($task_id): JsonResponse
    {
        try {
            $task = Task::find($task_id);

            if (!$task) {
                return Helper::jsonResponse(false, 'Task not found', 404);
            }

            $assignedUsers = AssignTask::with('customer')
                ->where('task_id', $task_id)
                ->get()
                ->pluck('customer');

            return Helper::jsonResponse(true, 'Assigned users fetched successfully', 200, $assignedUsers);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }


    /**
     * Filter tasks by priority.
     *
     * @return JsonResponse
     */
    public function filterByPriority(): JsonResponse
    {
        $tasks = Task::orderByRaw("FIELD(priority, 'urgent', 'high', 'normal', 'low')")->get();
        return Helper::jsonResponse(true, 'Data fetched successfully', 200, TaskResource::collection($tasks));
    }

    /**
     * Update the priority of the specified task.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function updatePriority(Request $request, int $id): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'priority' => 'required|in:urgent,high,normal,low',
            ]);

            if ($validator->fails()) {
                return Helper::jsonResponse(false, 'Validation failed', 422, $validator->errors());
            }

            $task = Task::find($id);

            if (!$task) {
                return Helper::jsonResponse(false, 'Task not found', 404);
            }

            $task->update(['priority' => $request->input('priority')]);

            return Helper::jsonResponse(true, 'Priority updated successfully', 200, new TaskResource($task));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update the start and end dates of the specified task.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function updateDates(Request $request, int $id): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            if ($validator->fails()) {
                return Helper::jsonResponse(false, 'Validation failed', 422, $validator->errors());
            }

            $task = Task::find($id);

            if (!$task) {
                return Helper::jsonResponse(false, 'Task not found', 404);
            }

            $task->update($request->only(['start_date', 'end_date']));

            return Helper::jsonResponse(true, 'Dates updated successfully', 200, new TaskResource($task));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
