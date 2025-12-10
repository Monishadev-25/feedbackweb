<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function storeSettings(Request $request){
        $request->validate([
            'company_name' => 'required_without:logo_path|string|max:255',
            'logo_path' => 'required_without:company_name|nullable|image|mimes:jpeg,png,gif|max:1024|dimensions:max_width=1600,max_height=1200',
        ]);

        // Get the latest settings or create a new one
        $settings = Setting::latest()->first();
        $isNew = false;

        if (!$settings) {
            $settings = new Setting();
            $isNew = true;
        }

        if ($request->filled('company_name')) {
            $settings->company_name = $request->company_name;
        }

        if ($request->hasFile('logo_path') && $request->file('logo_path')->isValid()) {
            $file = $request->file('logo_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $destinationPath = public_path('uploads');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $filename);
            $settings->logo_path = 'uploads/' . $filename; 
        }

        $settings->save();

        return redirect()->back()->with('success', $isNew ? 'Settings saved successfully!' : 'Settings updated successfully!');
    }

    public function settings(){
        $settings = Setting::latest()->first();
        return view('admin.settings',compact('settings'));
    }
}
