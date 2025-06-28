<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
    Route::put('/auth/password', [AuthController::class, 'changePassword']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/statistics', [DashboardController::class, 'statistics']);

    // Projects
    Route::apiResource('projects', ProjectController::class);
    Route::post('projects/{project}/team-members', [ProjectController::class, 'addTeamMember']);
    Route::delete('projects/{project}/team-members', [ProjectController::class, 'removeTeamMember']);
    Route::put('projects/{project}/team-members/role', [ProjectController::class, 'updateTeamMemberRole']);
    Route::get('projects/{project}/statistics', [ProjectController::class, 'statistics']);

    // Tasks
    Route::apiResource('tasks', TaskController::class);
    Route::put('tasks/{task}/status', [TaskController::class, 'updateStatus']);
    Route::put('tasks/{task}/assign', [TaskController::class, 'assign']);
    Route::get('tasks/kanban', [TaskController::class, 'kanban']);
    Route::get('tasks/statistics', [TaskController::class, 'statistics']);
    Route::put('tasks/bulk/status', [TaskController::class, 'bulkUpdateStatus']);

    // Comments
    Route::apiResource('comments', CommentController::class);
    Route::get('tasks/{task}/comments', [CommentController::class, 'taskComments']);
    Route::get('projects/{project}/comments', [CommentController::class, 'projectComments']);

    // Users
    Route::get('users', [UserController::class, 'index']);
    Route::get('users/{user}', [UserController::class, 'show']);
    Route::get('users/search', [UserController::class, 'search']);

    // File uploads
    Route::post('upload', [FileController::class, 'upload']);
    Route::delete('upload/{file}', [FileController::class, 'destroy']);
});

// WebSocket routes for real-time features
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/broadcasting/auth', function (Request $request) {
        return broadcast($request);
    });
}); 