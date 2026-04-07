<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginService
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

public function login(array $credentials)
{
    $user = User::where('email', $credentials['email'])->first();

    if (!$user) {
        return [
            'status'  => 'email_not_found',
            'message' => 'This email is not registered'
        ];
    }

    if ($user->is_active != 1) {

        $this->otpService->sendOtp($user);

        return [
            'status'  => 'not_active',
            'message' => 'Your account is not activated. OTP sent to your email.',
            'user_id' => $user->id
        ];
    }

    if (!Auth::attempt($credentials)) {
        return [
            'status'  => 'invalid_credentials',
            'message' => 'Invalid credentials. Please try again.'
        ];
    }

    return [
        'status'  => 'success',
        'message' => 'Login successful',
        'user'    => Auth::user()
    ];
}


}
