<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SectionController extends Controller
{
    use AuthorizesRequests;

    
    public function index()
    {
        
        $sections = Section::all();
        $data = $sections->map(function($section) {
            return [
                "id" => $section->id,          
                "name" => $section->name,      
                "content" => $section->content,
            ];
        });
        return response()->json($data, 200);
    }

    
    public function store(Request $request)
    {
        $this->authorize('create', Section::class); 

        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'user_id' => 'required|exists:users,id'
        ]);

        $section = Section::create([
            'name' => $request->name,
            'content' => $request->content,
            'user_id' => $request->user_id
        ]);

        return response()->json([
            'message' => 'Section created successfully',
            'section' => $section
        ], 201);
    }

    
    public function show(Section $section)
    {
        
        return response()->json($section, 200);
    }

    
    public function update(Request $request, Section $section)
    {
        $this->authorize('update', $section); 

        $request->validate([
            'name' => 'string|max:255',
            'content' => 'string',
            'user_id' => 'exists:users,id'
        ]);

        $section->update([
            'name' => $request->name ?? $section->name,
            'content' => $request->content ?? $section->content,
            'user_id' => $request->user_id ?? $section->user_id
        ]);

        return response()->json([
            'message' => 'Section updated successfully',
            'section' => $section
        ], 200);
    }

    
    public function destroy(Section $section)
    {
        $this->authorize('delete', $section); 

        $section->delete();

        return response()->json([
            'message' => 'Section deleted successfully'
        ], 200);
    }
}
