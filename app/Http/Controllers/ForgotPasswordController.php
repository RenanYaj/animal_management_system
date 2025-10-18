<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\ForgotPassword;
use App\Mail\ForgotPasswordMail;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $email = $request->email;
        $token = Str::random(64);
        $expiresAt = Carbon::now()->addMinutes(60);

        // Delete any existing tokens for this email
        ForgotPassword::where('email', $email)->delete();

        // Create new token
        ForgotPassword::create([
            'email' => $email,
            'token' => $token,
            'expires_at' => $expiresAt,
        ]);

        // Generate reset link
        $resetLink = url('/reset-password/' . $token);

        // Send email
        try {
            Mail::to($email)->send(new ForgotPasswordMail($resetLink));
            
            return response()->json([
                'status' => 'success',
                'message' => 'Password reset link has been sent to your email address.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send email. Please try again.'
            ], 500);
        }
    }

    public function showResetForm($token)
    {
        $forgotPassword = ForgotPassword::where('token', $token)->first();

        if (!$forgotPassword || !$forgotPassword->isValid()) {
            return redirect()->route('login')->with('error', 'Invalid or expired password reset link.');
        }

        return view('auth.reset-password', compact('token'));
    }

    public function resetPassword(Request $request, $token)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $forgotPassword = ForgotPassword::where('token', $token)->first();

        if (!$forgotPassword || !$forgotPassword->isValid()) {
            return redirect()->route('login')->with('error', 'Invalid or expired password reset link.');
        }

        // Update user password
        $user = User::where('email', $forgotPassword->email)->first();
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        // Mark token as used
        $forgotPassword->used = true;
        $forgotPassword->save();

        return redirect()->route('login')->with('success', 'Your password has been reset successfully.');
    }
}
