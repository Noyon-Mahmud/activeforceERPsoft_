<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Settings::getSettings();
        return view('dashboard.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = Settings::getSettings();

        // Handle maintenance_mode checkbox
        $request->merge([
            'maintenance_mode' => $request->has('maintenance_mode') ? 1 : 0
        ]);

        $validated = $request->validate([
            // Company Profile
            'company_name' => 'nullable|string|max:255',
            'company_email' => 'nullable|email|max:255',
            'company_phone' => 'nullable|string|max:50',
            'company_address' => 'nullable|string',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'company_favicon' => 'nullable|image|mimes:ico,png,jpg|max:512',
            'company_website' => 'nullable|url|max:255',
            
            // System Settings
            'system_name' => 'required|string|max:255',
            'timezone' => 'required|string|max:100',
            'date_format' => 'required|string|max:20',
            'time_format' => 'required|string|max:20',
            'currency' => 'required|string|max:10',
            'currency_symbol' => 'required|string|max:10',
            'language' => 'required|string|max:10',
            
            // Email Configuration
            'mail_driver' => 'nullable|string|max:50',
            'mail_host' => 'nullable|string|max:255',
            'mail_port' => 'nullable|string|max:10',
            'mail_username' => 'nullable|string|max:255',
            'mail_password' => 'nullable|string|max:255',
            'mail_encryption' => 'nullable|string|max:20',
            'mail_from_address' => 'nullable|email|max:255',
            'mail_from_name' => 'nullable|string|max:255',
            
            // General Settings
            'session_timeout' => 'required|integer|min:1',
            'maintenance_mode' => 'boolean',
            'footer_text' => 'nullable|string',
        ]);

        // Handle logo upload
        if ($request->hasFile('company_logo')) {
            // Delete old logo if exists
            if ($settings->company_logo && Storage::disk('public')->exists($settings->company_logo)) {
                Storage::disk('public')->delete($settings->company_logo);
            }
            
            $logoPath = $request->file('company_logo')->store('logos', 'public');
            $validated['company_logo'] = $logoPath;
        }

        // Handle favicon upload
        if ($request->hasFile('company_favicon')) {
            // Delete old favicon if exists
            if ($settings->company_favicon && Storage::disk('public')->exists($settings->company_favicon)) {
                Storage::disk('public')->delete($settings->company_favicon);
            }
            
            $faviconPath = $request->file('company_favicon')->store('favicons', 'public');
            $validated['company_favicon'] = $faviconPath;
        }

        $settings->update($validated);

        return redirect()->route('settings')->with('success', 'সেটিংস সফলভাবে আপডেট হয়েছে!');
    }
}
