<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class CustomForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendRandomPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'This email is not registered.']);
        }

        // 1. Generate random password
        $randomPassword = Str::random(10);

        // 2. Update user password (hash bago save)
        $user->password = Hash::make($randomPassword);
        $user->save();

        // 3. Send email to user
        Mail::raw("Your new password is: $randomPassword", function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Your New Password');
        });

        return back()->with('status', 'A new password has been sent to your email.');
    }
}
