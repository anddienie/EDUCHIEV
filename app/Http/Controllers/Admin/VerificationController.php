<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        
        $query = Achievement::with('user');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $achievements = $query->latest('created_at')->paginate(10);

        return view('admin.verification-list', ['achievements' => $achievements, 'status' => $status]);
    }

    public function detail($id)
    {
        $achievement = Achievement::with('user', 'verifiedBy')
            ->findOrFail($id);

        return view('admin.verification-detail', ['achievement' => $achievement]);
    }

    public function approve(Request $request, $id)
    {
        $achievement = Achievement::findOrFail($id);
        $admin = Auth::guard('admin')->user();

        $points = $request->input('points', 100);

        $achievement->update([
            'status' => 'verified',
            'points' => $points,
            'verified_by' => $admin->id,
            'verified_at' => now(),
            'admin_notes' => $request->input('notes'),
        ]);

        return redirect()->route('admin.verification.index')->with('success', 'Prestasi berhasil diverifikasi.');
    }

    public function reject(Request $request, $id)
    {
        $achievement = Achievement::findOrFail($id);
        $admin = Auth::guard('admin')->user();

        $achievement->update([
            'status' => 'rejected',
            'verified_by' => $admin->id,
            'verified_at' => now(),
            'admin_notes' => $request->input('notes'),
        ]);

        return redirect()->route('admin.verification.index')->with('success', 'Prestasi ditolak.');
    }
}

