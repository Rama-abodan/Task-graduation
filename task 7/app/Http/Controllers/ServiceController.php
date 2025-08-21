<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ServiceController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {

        $services = Service::all();
        $data = $services->map(function ($service) {
            return [
                "id" => $service->id,
                "title" => $service->title,
                "description" => $service->description,
            ];
        });
        return response()->json($data, 200);
    }


    public function store(Request $request)
    {
        $this->authorize('create', Service::class);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'user_id' => 'required|exists:users,id'
        ]);

        $service = Service::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $request->user_id
        ]);

        return response()->json([
            'message' => 'Service created successfully',
            'service' => $service
        ], 201);
    }


    public function show(Service $service)
    {

        return response()->json($service, 200);
    }


    public function update(Request $request, Service $service)
    {
        $this->authorize('update', $service);

        $request->validate([
            'title' => 'string|max:255',
            'description' => 'string',
            'user_id' => 'exists:users,id'
        ]);

        $service->update([
            'title' => $request->title ?? $service->title,
            'description' => $request->description ?? $service->description,
            'user_id' => $request->user_id ?? $service->user_id
        ]);

        return response()->json([
            'message' => 'Service updated successfully',
            'service' => $service
        ], 200);
    }

    public function destroy(Service $service)
    {
        $this->authorize('delete', $service);

        $service->delete();

        return response()->json([
            'message' => 'Service deleted successfully'
        ], 200);
    }

    public function search(Request $request)
    {

        $request->validate([
            'query' => 'required|string'
        ]);


        $query = $request->input('query');
        $results = Service::where('title', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->get();


        if ($results->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No services found matching the query.'
            ], 404);
        }


        return response()->json([
            'success' => true,
            'data' => $results
        ], 200);
    }
}
