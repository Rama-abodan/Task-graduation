<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\User;

class AuthController extends Controller
{
    use AuthorizesRequests;

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'email' => 'required|email|unique:users|max:255',
            'password' => 'required|confirmed|string|min:8',
            'image' => 'required|image|mimes:jpeg,jpg,png,gif|max:2048',
            'is_admin' => 'boolean'
        ]);


        $imagePath = $request->file('image')->store('images/profile_image', 'public');


        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'image' => $imagePath,
            'is_admin' => $request->is_admin ?? false
        ]);

        return response()->json([
            'message' => 'Registration successful',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'image_url' => $user->image_url,
                'is_admin' => $user->is_admin
            ]
        ], 200);
    }



    public function login(Request $request)
    {
        $request->validate([
            "email" => "email|required",
            "password" => "string|confirmed|required"
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken($user->name . "-AuthToken")->plainTextToken;
        $data = [
            "id" => $user->id,
            "name" => $user->name,
            "email" => $user->email,
            "image" => $user->image_url,
            "is_admin" => $user->is_admin
        ];
        return response()->json([
            "user" => $data,
            "token" => $token
        ]);
    }


    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Logout successful'], 200);
    }


    public function profile(Request $request)
    {
        $user = $request->user();

        $this->authorize('viewProfile', $user);

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            "image" => $user->image_url,
            'is_admin' => $user->is_admin
        ], 200);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();


        $this->authorize('updateProfile', $user);

        $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|unique:users,email,' . $user->id,
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images/profile_image', 'public');
            $user->image = $imagePath;
        }

        $user->name = $request->name ?? $user->name;
        $user->email = $request->email ?? $user->email;
        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'image_url' => $user->image_url,
            ]
        ], 200);
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $this->authorize('accessDashboard', $user);

        return response()->json([
            'message' => 'Welcome to the dashboard!',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => $user->is_admin,
                'image_url' => $user->image_url
            ],
        ], 200);
    }
}
