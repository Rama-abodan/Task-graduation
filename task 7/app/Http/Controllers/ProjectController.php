<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProjectController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $projects = Project::with(['user', 'category'])->get();
        $data = $projects->map(function ($project) {
            return [
                "id" => $project->id,
                "title" => $project->title,
                "description" => $project->description,
                "image_url" => $project->image_url,
                "link" => $project->link,
                "category_id" => $project->category_id,
                "user_id" => $project->user_id
            ];
        });

        return response()->json($data, 200);
    }

    public function search(Request $request)
    {

        $request->validate([
            'query' => 'required|string'
        ]);


        $query = $request->input('query');
        $results = Project::where('title', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->get();


        if ($results->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No projects found matching the query.'
            ], 404);
        }


        return response()->json([
            'success' => true,
            'data' => $results
        ], 200);
    }


    public function userProjects()
    {
        $projects = Auth::user()->project()->with('category')->get();

        $data = $projects->map(function ($project) {
            return [
                "id" => $project->id,
                "title" => $project->title,
                "description" => $project->description,
                "image_url" =>  $project->image_url,
                "link" => $project->link,
                "category_id" => $project->category_id,
                "user_id" => $project->user_id,
                "category" => $project->category
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Project::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link' => 'required|url',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id'
        ]);

        $imagePath = $request->file('image')->store('projects', 'public');

        $project = Auth::user()->project()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'link' => $validated['link'],
            'category_id' => $validated['category_id'],
            'user_id' => $validated['user_id']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Project created successfully',
            'data' => [
                'title' => $project->title,
                'description' => $project['description'],
                'image_url' => $project->image_url,
                'link' => $project->link,
                'category_id' => $project->category_id,
                'user_id' => $project->user_id
            ]
        ], 201);
    }

    public function show($id)
    {
        $project = Project::with(['user', 'category'])->find($id);

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Project not found'
            ], 404);
        }

        $data = [
            "id" => $project->id,
            "title" => $project->title,
            "description" => $project->description,
            "image_url" =>  $project->image_url,
            "link" => $project->link,
            "category_id" => $project->category_id,
            "user_id" => $project->user_id,
            "category" => $project->category,
            "user" => [
                "id" => $project->user->id,
                "name" => $project->user->name,
                "email" => $project->user->email,
                "image_url" =>  $project->user->image_url
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'title' => 'string|max:255',
            'description' => 'string',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'link' => 'url',
            'category_id' => 'exists:categories,id',
            "user_id" => 'exists:users,id'
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($project->image);

            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        $project->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project successfully updated',
            'data' =>  [
                'title' => $project->title,
                'description' => $project->description,
                'image_url' => $project->image_url,
                'link' => $project->link,
                'category_id' => $project->category_id,
                'user_id' => $project->user_id
            ]
        ]);
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        Storage::disk('public')->delete($project->image);

        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project deleted successfully'
        ]);
    }
}
