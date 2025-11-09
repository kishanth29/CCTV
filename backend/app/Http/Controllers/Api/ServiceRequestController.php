<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServiceRequestController extends Controller
{
    public function index(Request $req)
    {
        $user = $req->user();
        if ($user->role === 'customer') {
            $items = ServiceRequest::where('customer_id', $user->id)->get();
        } else {
            $items = ServiceRequest::all();
        }
        return response()->json($items);
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'description' => 'nullable|string',
            'media_url' => 'nullable|string',
            'preferred_date' => 'nullable|date',
            'work_type' => 'required|in:installation,repair,maintenance'
        ]);

        $data['customer_id'] = $req->user()->id;
        $sr = ServiceRequest::create($data);
        return response()->json($sr, 201);
    }

    public function show(ServiceRequest $serviceRequest)
    {
        return response()->json($serviceRequest);
    }

    public function update(Request $req, ServiceRequest $serviceRequest)
    {
        $this->authorizeUpdate($req->user(), $serviceRequest);
        $serviceRequest->update($req->only(['description', 'media_url', 'preferred_date', 'work_type', 'status']));
        return response()->json($serviceRequest);
    }

    public function destroy(ServiceRequest $serviceRequest)
    {
        $serviceRequest->delete();
        return response()->json(['message' => 'deleted']);
    }

    protected function authorizeUpdate($user, $serviceRequest)
    {
        if ($user->id !== $serviceRequest->customer_id && !in_array($user->role, ['admin', 'superadmin'])) {
            abort(403);
        }
    }

    // extra: assign task or mark assigned
    public function assign(Request $req, $id)
    {
        $sr = ServiceRequest::findOrFail($id);
        if ($req->user()->role !== 'admin')
            return response()->json(['error' => 'forbidden'], 403);
        $sr->status = 'assigned';
        $sr->save();
        return response()->json($sr);
    }
}
