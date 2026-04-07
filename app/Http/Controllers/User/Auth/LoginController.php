<?php

namespace App\Http\Controllers\User\Auth;

use App\Services\Auth\LoginService;
use Illuminate\Http\Request;

class LoginController
{
    public function showLoginForm()
    {
        return view('user.Auth.login');
    }
public function login(Request $request, LoginService $loginService)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string|min:6',
    ]);

     $Auth = $loginService->login($credentials);

    if ($Auth['status'] === 'email_not_found') {
        return back()->with('error', $Auth['message']);
    }

    if ($Auth['status'] === 'not_active') {

        session(['user_id' => $Auth['user_id']]);

        return redirect()
            ->route('otp.blade')
            ->with('success', $Auth['message']);
    }

    if ($Auth['status'] === 'invalid_credentials') {
        return back()->with('error', $Auth['message'])->withInput();
    }

    if ($Auth['status'] === 'success') {
        return redirect('/')->with('success', $Auth['message']);
    }

    return back()->with('error', 'Unknown error');
}


}
