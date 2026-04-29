<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WeightSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WeightSettingsController extends Controller
{
    public function index()
    {
        $current_settings = WeightSetting::getCurrent();

        return view('admin.weight-settings', [
            'academic_weight' => $current_settings->academic_weight,
            'non_academic_weight' => $current_settings->non_academic_weight,
            'settings_id' => $current_settings->id,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'academic_weight' => 'required|integer|min:0|max:100',
            'non_academic_weight' => 'required|integer|min:0|max:100',
        ]);

        // Check if total is 100
        if ($validated['academic_weight'] + $validated['non_academic_weight'] !== 100) {
            return back()->withErrors([
                'weights' => 'Total bobot harus sama dengan 100%'
            ])->withInput();
        }

        $admin = Auth::guard('admin')->user();

        WeightSetting::create([
            'academic_weight' => $validated['academic_weight'],
            'non_academic_weight' => $validated['non_academic_weight'],
            'updated_by' => $admin->id,
        ]);

        return redirect()->route('admin.weight-settings.index')->with('success', 'Pengaturan bobot berhasil diperbarui.');
    }
}

