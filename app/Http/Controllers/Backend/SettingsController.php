<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    public function storeSettings(Request $request){
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'logo_path' => 'required|image|mimes:jpeg,png,gif|max:1024|dimensions:max_width=1600,max_height=1200',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Store the image in the public/uploads directory
        $logoPath = $request->file('logo_path')->store('uploads', 'public');

        // You can use updateOrCreate if there's only one setting row
        $settings = Setting::create([
            'company_name' => $request->company_name,
            'logo_path' => $logoPath,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Settings saved successfully!',
            'data' => [
                'company_name' => $settings->company_name,
                'logo_url' => asset('storage/' . $settings->logo_path),
            ]
        ]);
    }
}
