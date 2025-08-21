<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SettingsController extends Controller
{
    use AuthorizesRequests;

    
    public function index()
    {
        
        $settings = Settings::all();
        $data = $settings->map(function($setting) {
            return [
                "id" => $setting->id,          
                "key" => $setting->key,      
                "value" => $setting->value
            ];
        });
        return response()->json($data, 200);
    }

    
    public function store(Request $request)
    {
        $this->authorize('create', Settings::class);

        $request->validate([
            'key' => 'required|string|max:255|unique:settings',
            'value' => 'required|string'
        ]);

        $setting = Settings::create([
            'key' => $request->key,
            'value' => $request->value
        ]);

        return response()->json([
            'message' => 'Setting created successfully',
            'setting' => $setting
        ], 201);
    }

    
    public function show(Settings $settings)
    {
        
        $settingData = [
            "id" => $settings->id,
            "key" => $settings->key,
            "value" => $settings->value,
        ];
    
        return response()->json($settingData, 200);
    }

    
    public function update(Request $request, Settings $settings)
    {

        $request->validate([
            'key' => 'string|max:255|unique:settings,key,' . $settings->id,
            'value' => 'string'
        ]);

        $settings->update([
            'key' => $request->key ?? $settings->key,
            'value' => $request->value ?? $settings->value
        ]);

        return response()->json([
            'message' => 'Setting updated successfully',
            'setting' => $settings
        ], 200);
    }

    
    public function destroy(Settings $settings)
    {
        $this->authorize('delete', $settings); 

        $settings->delete();

        return response()->json([
            'message' => 'Setting deleted successfully'
        ], 200);
    }
}
