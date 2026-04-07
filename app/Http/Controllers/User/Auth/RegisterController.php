<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\RegisterService;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Request;


class RegisterController extends Controller
{

    public function showRegistrationForm()
    {
        return view('User.Auth.Register');
    }

    public function register(Request $request, RegisterService $registerService)
    {

        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:6|confirmed',
            'phone'     => 'required|nullable|string|max:20|unique:users,phone',
        ]);

        return $user = $registerService->register($data);

        if (!$user) {
            return redirect()->back()->withErrors(['register' => 'Registration failed. Please try again.'])->withInput();
        }

    }
}
