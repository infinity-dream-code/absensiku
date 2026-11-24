<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SettingChangeLog;
use App\Support\SettingChangeLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || Auth::user()->role !== 'admin') {
                return redirect()->route('admin.login');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $settings = Setting::getSettings();
        $changeLogs = SettingChangeLog::where('category', 'lokasi')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return view('admin.location.index', compact('settings', 'changeLogs'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'location_name' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'radius' => 'nullable|integer|min:10|max:10000',
            'client_latitude' => 'nullable|numeric|between:-90,90',
            'client_longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $settings = Setting::getSettings();

        $before = [
            'location_name' => $settings->location_name,
            'latitude' => $settings->latitude,
            'longitude' => $settings->longitude,
            'radius' => $settings->radius,
        ];

        $after = [
            'location_name' => $request->location_name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius ?? 100,
        ];

        $settings->update([
            'location_name' => $request->location_name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius ?? 100,
        ]);

        SettingChangeLogger::log('lokasi', $before, $after, $request);

        return redirect()->route('admin.location.index')->with('success', 'Pengaturan lokasi berhasil diperbarui!');
    }
}
