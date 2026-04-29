<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AchievementController extends Controller
{
    public function create()
    {
        return view('student.achievement-upload');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:akademik,non_akademik',
            'description' => 'required|string',
            'achievement_date' => 'required|date',
            'file' => 'nullable|file|mimes:pdf,jpg,png,doc,docx|max:5120',
        ]);

        $user = Auth::guard('student')->user();

        $data = [
            'user_id' => $user->id,
            'name' => $validated['name'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'achievement_date' => $validated['achievement_date'],
            'status' => 'pending',
        ];

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('achievements', 'public');
        }

        Achievement::create($data);

        return redirect()->route('student.achievement.history')->with('success', 'Prestasi berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function history()
    {
        $user = Auth::guard('student')->user();
        $achievements = $user->achievements()->latest()->get();
        
        return view('student.achievement-history', ['achievements' => $achievements]);
    }

    public function detail($id)
    {
        $user = Auth::guard('student')->user();
        $achievement = Achievement::where('user_id', $user->id)
            ->where('id', $id)
            ->with('verifiedBy')
            ->firstOrFail();

        return view('student.achievement-detail', ['achievement' => $achievement]);
    }
}

