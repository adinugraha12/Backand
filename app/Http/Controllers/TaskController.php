<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
        $userId = $user->user_id;

        $tasks = Task::forUser($userId)->with('user')->get();

        return response()->json([
            'message' => 'Tasks retrieved successfully',
            'data' => $tasks
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:To Do,In Progress,Done',
            'deadline' => 'required|date|after:now',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $task = Task::create([
            'user_id' => $user->user_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'To Do',
            'deadline' => $request->deadline,
            'created_by' => $user->user_id,
        ]);

        return response()->json([
            'message' => 'Task created successfully',
            'data' => $task->load('user')
        ], 201);
    }



    public function show(Task $task, Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user || $task->user_id !== $user->user_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'message' => 'Task retrieved successfully',
            'data' => $task->load('user')
        ]);
    }
    public function update(Request $request, Task $task): JsonResponse
    {
        $user = $request->user();
        if (!$user || $task->user_id !== $user->user_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'status' => 'sometimes|required|in:To Do,In Progress,Done',
            'deadline' => 'sometimes|required|date|after:now',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $task->update($request->all());

        return response()->json([
            'message' => 'Task updated successfully',
            'data' => $task->load('user')
        ]);
    }
    public function destroy(Task $task, Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user || $task->user_id !== $user->user_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}