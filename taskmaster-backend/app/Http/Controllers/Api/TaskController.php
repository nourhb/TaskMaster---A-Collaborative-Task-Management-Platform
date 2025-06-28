<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        
        $query = Task::with(['project', 'assignee', 'creator', 'comments.user'])
                    ->whereHas('project', function ($q) use ($user) {
                        $q->where('owner_id', $user->id)
                          ->orWhereHas('users', function ($subQ) use ($user) {
                              $subQ->where('user_id', $user->id);
                          });
                    });

        // Filter by project
        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by assignee
        if ($request->has('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Search by title or description
        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by due date
        if ($request->has('due_date')) {
            switch ($request->due_date) {
                case 'overdue':
                    $query->overdue();
                    break;
                case 'due_soon':
                    $query->dueSoon();
                    break;
                case 'today':
                    $query->whereDate('due_date', today());
                    break;
                case 'this_week':
                    $query->whereBetween('due_date', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
            }
        }

        $tasks = $query->latest()->paginate(15);

        return TaskResource::collection($tasks);
    }

    /**
     * Store a newly created task.
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $user = $request->user();
        
        // Check if user has access to the project
        $project = Project::findOrFail($request->project_id);
        if (!$project->users()->where('user_id', $user->id)->exists() && $project->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'todo',
            'priority' => $request->priority ?? 'medium',
            'due_date' => $request->due_date,
            'project_id' => $request->project_id,
            'assigned_to' => $request->assigned_to,
            'created_by' => $user->id,
            'estimated_hours' => $request->estimated_hours,
            'tags' => $request->tags,
        ]);

        return response()->json([
            'message' => 'Task created successfully',
            'task' => new TaskResource($task->load(['project', 'assignee', 'creator'])),
        ], 201);
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task, Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Check if user has access to the task's project
        if (!$task->project->users()->where('user_id', $user->id)->exists() && $task->project->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'task' => new TaskResource($task->load([
                'project', 
                'assignee', 
                'creator', 
                'comments.user',
                'attachments',
                'subtasks'
            ])),
        ]);
    }

    /**
     * Update the specified task.
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $user = $request->user();
        
        // Check if user can edit this task
        if (!$user->isAdmin() && $task->created_by !== $user->id && $task->assigned_to !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task->update($request->validated());

        return response()->json([
            'message' => 'Task updated successfully',
            'task' => new TaskResource($task->load(['project', 'assignee', 'creator'])),
        ]);
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task, Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Check if user can delete this task
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully',
        ]);
    }

    /**
     * Update task status (for Kanban board).
     */
    public function updateStatus(Request $request, Task $task): JsonResponse
    {
        $user = $request->user();
        
        // Check if user can update this task
        if (!$user->isAdmin() && $task->created_by !== $user->id && $task->assigned_to !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:todo,in_progress,review,completed',
        ]);

        $oldStatus = $task->status;
        $task->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Task status updated successfully',
            'task' => new TaskResource($task->load(['project', 'assignee', 'creator'])),
            'old_status' => $oldStatus,
            'new_status' => $request->status,
        ]);
    }

    /**
     * Assign task to user.
     */
    public function assign(Request $request, Task $task): JsonResponse
    {
        $user = $request->user();
        
        // Check if user can assign this task
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $task->update(['assigned_to' => $request->assigned_to]);

        return response()->json([
            'message' => 'Task assigned successfully',
            'task' => new TaskResource($task->load(['project', 'assignee', 'creator'])),
        ]);
    }

    /**
     * Get tasks for Kanban board.
     */
    public function kanban(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $query = Task::with(['project', 'assignee', 'creator'])
                    ->whereHas('project', function ($q) use ($user) {
                        $q->where('owner_id', $user->id)
                          ->orWhereHas('users', function ($subQ) use ($user) {
                              $subQ->where('user_id', $user->id);
                          });
                    });

        // Filter by project
        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        $tasks = $query->get()->groupBy('status');

        $kanbanData = [
            'todo' => TaskResource::collection($tasks['todo'] ?? collect()),
            'in_progress' => TaskResource::collection($tasks['in_progress'] ?? collect()),
            'review' => TaskResource::collection($tasks['review'] ?? collect()),
            'completed' => TaskResource::collection($tasks['completed'] ?? collect()),
        ];

        return response()->json([
            'kanban_data' => $kanbanData,
        ]);
    }

    /**
     * Get task statistics.
     */
    public function statistics(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $query = Task::whereHas('project', function ($q) use ($user) {
            $q->where('owner_id', $user->id)
              ->orWhereHas('users', function ($subQ) use ($user) {
                  $subQ->where('user_id', $user->id);
              });
        });

        // Filter by project
        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        $stats = [
            'total_tasks' => $query->count(),
            'completed_tasks' => $query->where('status', 'completed')->count(),
            'in_progress_tasks' => $query->where('status', 'in_progress')->count(),
            'todo_tasks' => $query->where('status', 'todo')->count(),
            'review_tasks' => $query->where('status', 'review')->count(),
            'overdue_tasks' => $query->overdue()->count(),
            'due_soon_tasks' => $query->dueSoon()->count(),
            'high_priority_tasks' => $query->withPriority('high')->count(),
            'assigned_to_me' => $query->where('assigned_to', $user->id)->count(),
        ];

        return response()->json([
            'statistics' => $stats,
        ]);
    }

    /**
     * Bulk update task statuses.
     */
    public function bulkUpdateStatus(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $request->validate([
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id',
            'status' => 'required|in:todo,in_progress,review,completed',
        ]);

        $tasks = Task::whereIn('id', $request->task_ids)
                    ->whereHas('project', function ($q) use ($user) {
                        $q->where('owner_id', $user->id)
                          ->orWhereHas('users', function ($subQ) use ($user) {
                              $subQ->where('user_id', $user->id);
                          });
                    })
                    ->get();

        foreach ($tasks as $task) {
            if ($user->isAdmin() || $task->created_by === $user->id || $task->assigned_to === $user->id) {
                $task->update(['status' => $request->status]);
            }
        }

        return response()->json([
            'message' => 'Tasks updated successfully',
        ]);
    }
} 