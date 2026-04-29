<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::guard('student')->user();

        // Get user's total score
        $total_score = $user->getTotalScore();

        // Get user's ranking
        $top_students = \App\Models\User::select('id', 'name')
            ->where('type', 'student')
            ->selectRaw('(SELECT SUM(points) FROM achievements WHERE user_id = users.id AND status = "verified") as total_points')
            ->orderByDesc('total_points')
            ->pluck('id')
            ->search($user->id) ?? 999;

        $ranking = $top_students + 1;

        // Calculate academic and non-academic progress
        $academic_achievements = $user->achievements()
            ->where('category', 'akademik')
            ->where('status', 'verified')
            ->sum('points');

        $non_academic_achievements = $user->achievements()
            ->where('category', 'non_akademik')
            ->where('status', 'verified')
            ->sum('points');

        $total_verified = $academic_achievements + $non_academic_achievements;
        $academic_progress = $total_verified > 0 ? round(($academic_achievements / $total_verified) * 100) : 0;
        $non_academic_progress = $total_verified > 0 ? round(($non_academic_achievements / $total_verified) * 100) : 0;

        // Get recent achievements
        $recent_achievements = $user->achievements()
            ->latest()
            ->take(5)
            ->get();

        return view('student.dashboard', [
            'user' => $user,
            'name' => $user->name,
            'avatar' => $user->avatar ?? 'https://via.placeholder.com/150?text=Avatar',
            'nisn' => $user->nisn,
            'class' => $user->class,
            'total_score' => $total_score,
            'ranking' => $ranking,
            'top_10_threshold' => 15,
            'academic_progress' => $academic_progress,
            'non_academic_progress' => $non_academic_progress,
            'recent_achievements' => $recent_achievements,
        ]);
    }
}

