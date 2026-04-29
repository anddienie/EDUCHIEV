<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::guard('student')->user();

        // Get user's scores
        $academic_score = $user->achievements()
            ->where('category', 'akademik')
            ->where('status', 'verified')
            ->sum('points');

        $non_academic_score = $user->achievements()
            ->where('category', 'non_akademik')
            ->where('status', 'verified')
            ->sum('points');

        $total_score = $academic_score + $non_academic_score;

        // Get rank
        $ranking = User::where('type', 'student')
            ->leftJoin('achievements', 'users.id', '=', 'achievements.user_id')
            ->where('achievements.status', 'verified')
            ->select('users.id', DB::raw('COALESCE(SUM(achievements.points), 0) as total_score'))
            ->groupBy('users.id')
            ->orderByDesc('total_score')
            ->pluck('id')
            ->search($user->id) + 1;

        // Get recent achievements
        $recent_achievements = $user->achievements()
            ->where('status', 'verified')
            ->latest()
            ->take(5)
            ->get();

        return view('student.profile', [
            'user' => $user,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'nisn' => $user->nisn,
            'class' => $user->class,
            'avatar' => $user->avatar ?? 'https://via.placeholder.com/150?text=Avatar',
            'score' => $total_score,
            'ranking' => $ranking,
            'academic_score' => $academic_score,
            'non_academic_score' => $non_academic_score,
            'achievements' => $recent_achievements,
            'badges' => ['Robotika', 'Akademik', 'Kepemimpinan'],
        ]);
    }

    public function show($nisn)
    {
        $user = Auth::guard('student')->user();
        $profile_user = User::where('nisn', $nisn)
            ->where('type', 'student')
            ->firstOrFail();

        // Get user's scores
        $academic_score = $profile_user->achievements()
            ->where('category', 'akademik')
            ->where('status', 'verified')
            ->sum('points');

        $non_academic_score = $profile_user->achievements()
            ->where('category', 'non_akademik')
            ->where('status', 'verified')
            ->sum('points');

        $total_score = $academic_score + $non_academic_score;

        // Get rank
        $ranking = User::where('type', 'student')
            ->leftJoin('achievements', 'users.id', '=', 'achievements.user_id')
            ->where('achievements.status', 'verified')
            ->select('users.id', DB::raw('COALESCE(SUM(achievements.points), 0) as total_score'))
            ->groupBy('users.id')
            ->orderByDesc('total_score')
            ->pluck('id')
            ->search($profile_user->id) + 1;

        // Get recent achievements
        $recent_achievements = $profile_user->achievements()
            ->where('status', 'verified')
            ->latest()
            ->take(5)
            ->get();

        // Calculate current user's score for comparison
        $current_score = User::where('type', 'student')
            ->leftJoin('achievements', 'users.id', '=', 'achievements.user_id')
            ->where('users.id', $user->id)
            ->where('achievements.status', 'verified')
            ->sum('achievements.points') ?? 0;

        return view('student.profile-view', [
            'user' => $profile_user,
            'name' => $profile_user->name,
            'email' => $profile_user->email,
            'phone' => $profile_user->phone,
            'nisn' => $profile_user->nisn,
            'class' => $profile_user->class,
            'avatar' => $profile_user->avatar ?? 'https://via.placeholder.com/150?text=Avatar',
            'score' => $total_score,
            'ranking' => $ranking,
            'academic_score' => $academic_score,
            'non_academic_score' => $non_academic_score,
            'achievements' => $recent_achievements,
            'current_score' => $current_score,
            'badges' => ['Akademik', 'Kepemimpinan', 'Olahraga'],
        ]);
    }
}

