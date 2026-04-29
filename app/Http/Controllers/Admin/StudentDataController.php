<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentDataController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');

        $students = User::where('type', 'student')
            ->leftJoin('achievements', 'users.id', '=', 'achievements.user_id')
            ->select(
                'users.id',
                'users.nisn',
                'users.name',
                'users.class',
                DB::raw('COALESCE(SUM(CASE WHEN achievements.status = "verified" THEN achievements.points ELSE 0 END), 0) as total_score'),
                DB::raw('COUNT(DISTINCT achievements.id) as total_achievements')
            )
            ->groupBy('users.id', 'users.nisn', 'users.name', 'users.class');

        if ($search) {
            $students->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%$search%")
                  ->orWhere('users.nisn', 'like', "%$search%")
                  ->orWhere('users.class', 'like', "%$search%");
            });
        }

        $students = $students->orderByDesc('total_score')->paginate(10);

        return view('admin.student-data', ['students' => $students, 'search' => $search]);
    }

    public function detail($nisn)
    {
        $student = User::where('nisn', $nisn)
            ->where('type', 'student')
            ->firstOrFail();

        $academic_score = $student->achievements()
            ->where('category', 'akademik')
            ->where('status', 'verified')
            ->sum('points');

        $non_academic_score = $student->achievements()
            ->where('category', 'non_akademik')
            ->where('status', 'verified')
            ->sum('points');

        $total_score = $academic_score + $non_academic_score;

        // Get ranking
        $ranking = User::where('type', 'student')
            ->leftJoin('achievements', 'users.id', '=', 'achievements.user_id')
            ->where('achievements.status', 'verified')
            ->select('users.id', DB::raw('COALESCE(SUM(achievements.points), 0) as total_score'))
            ->groupBy('users.id')
            ->orderByDesc('total_score')
            ->pluck('id')
            ->search($student->id) + 1;

        $total_achievements = $student->achievements()->count();
        $verified_achievements = $student->achievements()->where('status', 'verified')->count();
        $pending_achievements = $student->achievements()->where('status', 'pending')->count();

        return view('admin.student-detail', [
            'student' => $student,
            'academic_score' => $academic_score,
            'non_academic_score' => $non_academic_score,
            'total_score' => $total_score,
            'ranking' => $ranking,
            'total_achievements' => $total_achievements,
            'verified_achievements' => $verified_achievements,
            'pending_achievements' => $pending_achievements,
        ]);
    }
}

