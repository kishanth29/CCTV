<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TaskAssignment;
use Illuminate\Support\Facades\Auth;

class TaskAssignmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $user = Auth::user();

        return $user->role === 'admin' ? TaskAssignment::all() : TaskAssignment::where('user_id', $user->id)->get();
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $assignment = TaskAssignment::create($request->all());
        return response()->json($assignment, 201);
    }

    public function show(TaskAssignment $taskAssignment)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $taskAssignment->user_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        return $taskAssignment;
    }

    public function update(Request $request, TaskAssignment $taskAssignment)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $taskAssignment->update($request->all());
        return response()->json($taskAssignment);
    }

    public function destroy(TaskAssignment $taskAssignment)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $taskAssignment->delete();
        return response()->json(null, 204);
    }
}
