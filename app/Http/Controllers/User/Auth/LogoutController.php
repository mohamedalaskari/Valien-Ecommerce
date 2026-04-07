<?php

namespace App\Http\Controllers\User\Auth;

use App\Services\Auth\LoginService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LogoutController
{
    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/')->with('success', 'You have logged out successfully.');
    }
    public function logoutAllDevices()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->withErrors('You are not logged in');
        }


        DB::table('sessions')->where('user_id', $user->id)->delete();


        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out from all devices successfully');
    }
}
