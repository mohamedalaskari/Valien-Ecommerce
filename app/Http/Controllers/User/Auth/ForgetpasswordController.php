<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ForgetpasswordController extends Controller
{

    public function showForgotPasswordForm()
    {
        return view('User.Auth.ForgetPassword');
    }


    public function forgot_password(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email is required',
            'email.email'    => 'Invalid email format',
            'email.exists'   => 'This email is not registered',
        ]);

        $status = Password::sendResetLink([
            'email' => $request->email
        ]);

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'We sent reset password link to your email')
            : back()->with('error', 'Please try again after 1 minute');
    }

    public function reset_password($token)
    {
        return view('User.Auth.Resetpassword', ['token' => $token]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.required'     => 'Email is required',
            'email.email'        => 'Invalid email format',
            'email.exists'       => 'Email does not exist',
            'password.required'  => 'Password is required',
            'password.min'       => 'Password must be at least 6 characters',
            'password.confirmed' => 'Password confirmation does not match',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'User not found');
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('login')->with('success', 'Password reset successfully');
    }
}
