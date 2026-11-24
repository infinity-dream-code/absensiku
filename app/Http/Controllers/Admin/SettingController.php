<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SettingChangeLog;
use App\Support\SettingChangeLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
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
        $changeLogs = SettingChangeLog::where('category', 'waktu')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return view('admin.settings.index', compact('settings', 'changeLogs'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'check_in_start' => 'required|date_format:H:i',
            'check_in_end' => 'required|date_format:H:i',
            'check_out_start' => 'required|date_format:H:i',
            'check_out_end' => 'required|date_format:H:i',
            'client_latitude' => 'nullable|numeric|between:-90,90',
            'client_longitude' => 'nullable|numeric|between:-180,180',
        ], [], [
            'check_in_start' => 'Waktu Mulai Check-In',
            'check_in_end' => 'Waktu Akhir Check-In',
            'check_out_start' => 'Waktu Mulai Check-Out',
            'check_out_end' => 'Waktu Akhir Check-Out',
        ]);

        if (strtotime($request->check_in_end) <= strtotime($request->check_in_start)) {
            return back()->withErrors(['check_in_end' => 'Waktu akhir check-in harus setelah waktu mulai check-in'])->withInput();
        }

        if (strtotime($request->check_out_end) <= strtotime($request->check_out_start)) {
            return back()->withErrors(['check_out_end' => 'Waktu akhir check-out harus setelah waktu mulai check-out'])->withInput();
        }

        $settings = Setting::getSettings();

        $before = [
            'check_in_start' => substr((string) $settings->check_in_start, 0, 5),
            'check_in_end' => substr((string) $settings->check_in_end, 0, 5),
            'check_out_start' => substr((string) $settings->check_out_start, 0, 5),
            'check_out_end' => substr((string) $settings->check_out_end, 0, 5),
        ];

        $after = [
            'check_in_start' => $request->check_in_start,
            'check_in_end' => $request->check_in_end,
            'check_out_start' => $request->check_out_start,
            'check_out_end' => $request->check_out_end,
        ];

        $settings->update([
            'check_in_start' => $request->check_in_start . ':00',
            'check_in_end' => $request->check_in_end . ':00',
            'check_out_start' => $request->check_out_start . ':00',
            'check_out_end' => $request->check_out_end . ':00',
        ]);

        SettingChangeLogger::log('waktu', $before, $after, $request);

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan waktu berhasil diperbarui!');
    }
}
