<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function showResetForm()
    {
        return view('auth.forgot-password');
    }

    public function sendReset(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        // In a real implementation, you would send a reset email
        // For now, just redirect with a message
        return view('auth.reset-sent', ['email' => $request->email])
            ->with('success', 'Link reset password telah dikirim ke email Anda.');
    }
}
