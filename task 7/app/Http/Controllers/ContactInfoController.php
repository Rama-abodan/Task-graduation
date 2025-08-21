<?php

namespace App\Http\Controllers;

use App\Models\Contact_info;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ContactInfoController extends Controller
{
    use AuthorizesRequests;


    public function index()
    {
        $this->authorize('viewAny', Contact_info::class);

        $contactInfos = Contact_info::all();
        $data = $contactInfos->map(function ($contactInfo) {
            return [
                "id" => $contactInfo->id,
                "first_name" => $contactInfo->first_name,
                "last_name" => $contactInfo->last_name,
                "email" => $contactInfo->email,
                "user_id" => $contactInfo->user_id,
                "message" => $contactInfo->message,
                "phone_number" => $contactInfo->phone_number
            ];
        });
        return response()->json($contactInfos, 200);
    }


    public function store(Request $request)
    {
        $this->authorize('create', Contact_info::class);

        $request->validate([
            'first_name' => 'required|string|max:20',
            'last_name' => 'required|string|max:25',
            'email' => 'required|email|unique:contact_infos',
            'user_id' => 'required|exists:users,id',
            'message' => 'string',
            "phone_number" => "string|min:10"
        ]);

        $contactInfo = Contact_info::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'user_id' => $request->user_id,
            'message' => $request->message,
            'phone_number' => $request->phone_number
        ]);

        return response()->json([
            'message' => 'Contact info created successfully',
            'contact_info' => $contactInfo
        ], 201);
    }


    public function show(Contact_info $contact_info)
    {
        $this->authorize('view', $contact_info);

        $contactinfoData = [
            "id" => $contact_info->id,
            "first_name" => $contact_info->first_name,
            "last_name" => $contact_info->last_name,
            "email" => $contact_info->email,
            "user_id" => $contact_info->user_id,
            "message" => $contact_info->message,
            "phone_number" => $contact_info->phone_number
        ];

        return response()->json($contactinfoData, 200);
    }


    public function update(Request $request, $id)
    {
        $contact_info = Contact_info::find($id);

        if (!$contact_info) {
            return response()->json(["message" => "Contact info not found"], 404);
        }

        $this->authorize('update', $contact_info);

        $validateData = $request->validate([
            'first_name' => 'string|max:255',
            'last_name' => 'string|max:255',
            'email' => 'email|unique:contact_infos,email,' . $id,
            'user_id' => 'exists:users,id',
            'message' => 'nullable|string',
            'phone_number' => 'nullable|string|min:10'
        ]);

        $contact_info->update($validateData);
        $contact_info = $contact_info->fresh();

        return response()->json(["message" => "Contact info updated successfully", "contact_info" =>  $contact_info], 200);
    }


    public function delete($id)
    {
        $contact_info = Contact_info::find($id);

        if (!$contact_info) {
            return response()->json([
                'message' => 'Contact info not found'
            ], 404);
        }

        $this->authorize('delete', $contact_info);

        $contact_info->delete();

        return response()->json([
            'message' => 'Contact info deleted successfully'
        ], 200);
    }
}
