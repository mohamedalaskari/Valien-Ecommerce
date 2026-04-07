<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterService
{
    public $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

public function register(array $data)
{


    $user = User::create([
        'name'     => $data['name'],
        'email'    => $data['email'],
        'password' => Hash::make($data['password']),
        'phone'    => $data['phone'],
        'role'     => 'user',
    ]);

    $this->otpService->sendOtp($user);

    session()->put('user_id', $user->id);
    return redirect()
        ->route('otp.blade')
        ->with('success', 'Registration successful! Please verify your email with the OTP sent.');
}

}
