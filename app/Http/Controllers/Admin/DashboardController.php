<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $total_students = User::where('type', 'student')->count();
        $total_achievements = Achievement::count();
        $pending_verification = Achievement::where('status', 'pending')->count();
        
        // Verified this month
        $verified_this_month = Achievement::where('status', 'verified')
            ->whereYear('verified_at', now()->year)
            ->whereMonth('verified_at', now()->month)
            ->count();

        // Recent pending submissions
        $recent_submissions = Achievement::where('status', 'pending')
            ->with('user')
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'total_students' => $total_students,
            'total_achievements' => $total_achievements,
            'pending_verification' => $pending_verification,
            'verified_this_month' => $verified_this_month,
            'recent_submissions' => $recent_submissions,
        ]);
    }
}

