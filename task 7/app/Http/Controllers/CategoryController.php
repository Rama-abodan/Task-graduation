<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Container\Attributes\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoryController extends Controller
{
    use AuthorizesRequests;


    public function index()
    {
        $categories = Category::all();
        $data = $categories->map(function ($category) {
            return [
                "id" => $category->id,
                "name" => $category->name,
                "description" => $category->description
            ];
        });
        return response()->json($data, 200);
    }



    public function store(Request $request)
    {
        $this->authorize('create', Category::class);

        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string'
        ]);

        $category = Category::create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return response()->json([
            'message' => 'Category created successfully',
            'category' => $category
        ], 201);
    }


    public function show(Category $category)
    {
        $categoryData = [
            "id" => $category->id,
            "name" => $category->name,
            "description" => $category->description,
        ];

        return response()->json($categoryData, 200);
    }


    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(["message" => "category not found"], 404);
        }

        $this->authorize('update', $category);

        $validateData = $request->validate([
            'name' => 'string|required',
            'description' => 'string|required'
        ]);

        $category->update($validateData);

        return response()->json(["message" => "category updated successfully", "category" => $category], 200);
    }



    public function softDelete(Category $category)
    {
        $this->authorize('delete', $category);

        $category->delete();

        return response()->json([
            'message' => 'delete category',
            'category' => $category
        ]);
    }

    
public function forceDelete($id)
{
    
    $category = Category::onlyTrashed()->find($id);

    
    if (!$category) {
        return response()->json([
            'success' => false,
            'message' => 'Category not found in trash or already permanently deleted'
        ], 404);
    }

    
    $category->forceDelete();

    return response()->json([
        'success' => true,
        'message' => 'Category has been permanently deleted',
        'deleted_category' => [
            'id' => $id,
            'name' => $category->name
        ]
    ]);
}



    public function restore($id)
    {

        $category = Category::onlyTrashed()->without('Project')->find($id);


        if (!$category) {
            return response()->json([
                'message' => 'No trashed category found with the given ID.',
            ], 404);
        }


        $category->restore();

        return response()->json([
            'message' => 'Category has been successfully restored.',
            'category' => $category
        ]);
    }


    public function searchCategories(Request $request)
    {
        $request->validate([
            'query' => 'required|string'
        ]);
        $query = $request->input('query');

        $category = Category::where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->with('Project')->first();

        if (!$category) {
            return response()->json([
                'message' => 'No category found matching the query.'
            ], 404);
        }


        return response()->json([
            "id" => $category->id,
            "category name" => $category->name,
            "description" => $category->description,
            'projects' => $category->Project->map(function ($project) {
                return [
                    'id' => $project->id,
                    'title' => $project->title,
                    'description' => $project->description,
                    'image_url' => $project->image_url,
                    'link' => $project->link,
                    'category_id' => $project->category_id,
                    'user_id' => $project->user_id,
                ];
            }),
        ], 200);
    }

    


public function trashed()
{
    
    
    $trashedCategories = Category::onlyTrashed()->get();
    
    $data = $trashedCategories->map(function ($category) {
        return [
            "id" => $category->id,
            "name" => $category->name,
            "description" => $category->description,
            "deleted_at" => $category->deleted_at->format('Y-m-d H:i:s')
        ];
    });
    
    return response()->json($data, 200);
}


public function showTrashed($id)
{
    $category = Category::onlyTrashed()->find($id);
    
    if (!$category) {
        return response()->json([
            'message' => 'No trashed category found with the given ID.',
        ], 404);
    }
    
    
    
    return response()->json([
        "id" => $category->id,
        "name" => $category->name,
        "description" => $category->description,
        "deleted_at" => $category->deleted_at->format('Y-m-d H:i:s')
    ], 200);
}
}
