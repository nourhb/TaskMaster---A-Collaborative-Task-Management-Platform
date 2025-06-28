<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        
        $query = Project::with(['owner', 'users', 'tasks'])
                       ->where(function ($q) use ($user) {
                           $q->where('owner_id', $user->id)
                             ->orWhereHas('users', function ($subQ) use ($user) {
                                 $subQ->where('user_id', $user->id);
                             });
                       });

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $projects = $query->latest()->paginate(10);

        return ProjectResource::collection($projects);
    }

    /**
     * Store a newly created project.
     */
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status ?? 'active',
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'owner_id' => $request->user()->id,
            'color' => $request->color,
            'icon' => $request->icon,
        ]);

        // Add team members if provided
        if ($request->has('team_members')) {
            foreach ($request->team_members as $member) {
                $project->users()->attach($member['user_id'], [
                    'role' => $member['role'] ?? 'member'
                ]);
            }
        }

        // Add owner as team member
        $project->users()->attach($request->user()->id, ['role' => 'owner']);

        return response()->json([
            'message' => 'Project created successfully',
            'project' => new ProjectResource($project->load(['owner', 'users', 'tasks'])),
        ], 201);
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project, Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Check if user has access to this project
        if (!$project->users()->where('user_id', $user->id)->exists() && $project->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'project' => new ProjectResource($project->load([
                'owner', 
                'users', 
                'tasks.assignee', 
                'tasks.creator',
                'tasks.comments.user',
                'comments.user'
            ])),
        ]);
    }

    /**
     * Update the specified project.
     */
    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        $user = $request->user();
        
        // Check if user can edit this project
        if (!$user->isAdmin() && $project->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $project->update($request->validated());

        return response()->json([
            'message' => 'Project updated successfully',
            'project' => new ProjectResource($project->load(['owner', 'users', 'tasks'])),
        ]);
    }

    /**
     * Remove the specified project.
     */
    public function destroy(Project $project, Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Check if user can delete this project
        if (!$user->isAdmin() && $project->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $project->delete();

        return response()->json([
            'message' => 'Project deleted successfully',
        ]);
    }

    /**
     * Add team member to project.
     */
    public function addTeamMember(Request $request, Project $project): JsonResponse
    {
        $user = $request->user();
        
        // Check if user can manage team
        if (!$user->isAdmin() && $project->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:owner,team_lead,member',
        ]);

        // Check if user is already a member
        if ($project->users()->where('user_id', $request->user_id)->exists()) {
            return response()->json(['message' => 'User is already a team member'], 422);
        }

        $project->users()->attach($request->user_id, ['role' => $request->role]);

        return response()->json([
            'message' => 'Team member added successfully',
        ]);
    }

    /**
     * Remove team member from project.
     */
    public function removeTeamMember(Request $request, Project $project): JsonResponse
    {
        $user = $request->user();
        
        // Check if user can manage team
        if (!$user->isAdmin() && $project->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        // Prevent removing the owner
        if ($project->owner_id == $request->user_id) {
            return response()->json(['message' => 'Cannot remove project owner'], 422);
        }

        $project->users()->detach($request->user_id);

        return response()->json([
            'message' => 'Team member removed successfully',
        ]);
    }

    /**
     * Update team member role.
     */
    public function updateTeamMemberRole(Request $request, Project $project): JsonResponse
    {
        $user = $request->user();
        
        // Check if user can manage team
        if (!$user->isAdmin() && $project->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:owner,team_lead,member',
        ]);

        $project->users()->updateExistingPivot($request->user_id, ['role' => $request->role]);

        return response()->json([
            'message' => 'Team member role updated successfully',
        ]);
    }

    /**
     * Get project statistics.
     */
    public function statistics(Project $project, Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Check if user has access to this project
        if (!$project->users()->where('user_id', $user->id)->exists() && $project->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $stats = [
            'total_tasks' => $project->tasks()->count(),
            'completed_tasks' => $project->tasks()->where('status', 'completed')->count(),
            'in_progress_tasks' => $project->tasks()->where('status', 'in_progress')->count(),
            'todo_tasks' => $project->tasks()->where('status', 'todo')->count(),
            'overdue_tasks' => $project->overdue_tasks_count,
            'upcoming_tasks' => $project->upcoming_tasks_count,
            'progress_percentage' => $project->progress,
            'team_members_count' => $project->users()->count(),
        ];

        return response()->json([
            'statistics' => $stats,
        ]);
    }
} 