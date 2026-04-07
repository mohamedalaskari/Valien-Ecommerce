<?php

namespace App\Services\Auth;

use App\Mail\VerifyEmailOtp;
use App\Models\OTP;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class OtpService
{
    /**
     * Send OTP to user email
     */
    public function  sendOtp(User $user)
    {
        Session::put('email', $user->email);
        OTP::where('user_id', $user->id)->delete();

        $otp = rand(1000, 9999);


        // Store OTP
        OTP::create([
            'user_id'        => $user->id,
            'otp_code'       => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        // Email sending
        try {
            Mail::to($user->email)->send(new VerifyEmailOtp($otp));

            return [
                'success' => true,
                'message' => 'OTP sent successfully',
                'otp'     => $otp
            ];

        } catch (\Exception $e) {
            Log::error("OTP email failed to {$user->email}: " . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Failed to send OTP email'
            ];
        }
    }

    /**
     * Verify OTP
     */
public function verifyOtp($user, $otp)
{
    $record = OTP::where('user_id', $user->id)
        ->where('otp_code', $otp)
        ->where('otp_expires_at', '>', now())
        ->first();

    if (!$record) {
        return [
            'success' => false,
            'message' => 'Invalid or expired OTP.'
        ];
    }

    $user->update([
        'email_verified_at' => now(),
        'is_active'         => true,
    ]);

   $record->forceDelete();


    return [
        'success' => true,
        'message' => 'OTP verified successfully! You can now log in.'
    ];
}

}
