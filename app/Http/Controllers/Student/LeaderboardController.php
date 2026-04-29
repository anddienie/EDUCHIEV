<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    public function index()
    {
        $leaderboard = $this->getLeaderboardData();
        return view('student.leaderboard', ['leaderboard' => $leaderboard, 'category' => 'all']);
    }

    public function byCategory($category)
    {
        $leaderboard = $this->getLeaderboardData($category);
        return view('student.leaderboard', ['leaderboard' => $leaderboard, 'category' => $category]);
    }

    private function getLeaderboardData($category = 'all')
    {
        $query = User::where('type', 'student')
            ->leftJoin('achievements', 'users.id', '=', 'achievements.user_id')
            ->where('achievements.status', 'verified')
            ->select(
                'users.id',
                'users.name',
                'users.nisn',
                'users.class',
                'users.avatar',
                DB::raw('COALESCE(SUM(achievements.points), 0) as total_score')
            );

        // Filter by category if not 'all'
        if ($category !== 'all' && in_array($category, ['akademik', 'non_akademik'])) {
            $query->where('achievements.category', $category);
        }

        $students = $query->groupBy('users.id', 'users.name', 'users.nisn', 'users.class', 'users.avatar')
            ->orderByDesc('total_score')
            ->take(10)
            ->get()
            ->map(function ($student, $index) {
                $student->rank = $index + 1;
                $student->badge = match($index + 1) {
                    1 => '🏆',
                    2 => '🥈',
                    3 => '🥉',
                    default => '',
                };
                return $student;
            });

        return $students;
    }
}

