<?php
namespace App\Http\Controllers\User\Auth;



use App\Http\Controllers\Controller;
use App\Models\OTP;
use App\Models\User;
use App\Services\Auth\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session as FacadesSession;
use Symfony\Component\HttpFoundation\Session\Session;

class verifyOtpController extends Controller
{
    public function __construct(protected OtpService $otpService) {}

    public function showOtpForm()
    {
        $userId = session('user_id');

        $email = User::where('id', $userId)->value('email');
        return view('User.Auth.verifyotp', compact('userId','email'));
    }
public function resendOtp(Request $request)
{
    $email = FacadesSession::get('email');
    if (!$email) {
        return response()->json([
            'success' => false,
            'message' => 'Email is required.'
        ]);
    }

    $user = User::where('email', $email)->first();
    $delete= OTP::where('user_id', $user->id)->forceDelete();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'No user found with this email.'
        ]);
    }

    $result = $this->otpService->sendOtp($user);

    if ($result['success']) {
        return response()->json([
            'success' => true,
            'message' => 'A new OTP has been sent to your email.'
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'Failed to resend OTP. Please try again later.'
    ]);
}




public function verifyOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'otp'   => 'required|digits:4',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return back()->with('error', 'No user found with this email.');
    }

    $result = $this->otpService->verifyOtp($user, $request->otp);

    if (!$result['success']) {
        return back()->with('error', $result['message']);
    }

    return redirect()->route('login')
        ->with('success', $result['message']);
}

}
