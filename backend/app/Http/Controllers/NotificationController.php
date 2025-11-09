<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $user = Auth::user();
        return $user->role === 'admin' ? Notification::all() : Notification::where('user_id', $user->id)->get();
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification = Notification::create($request->all());
        return response()->json($notification, 201);
    }

    public function show(Notification $notification)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $notification->user_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        return $notification;
    }

    public function update(Request $request, Notification $notification)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->update($request->all());
        return response()->json($notification);
    }

    public function destroy(Notification $notification)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->delete();
        return response()->json(null, 204);
    }
}
