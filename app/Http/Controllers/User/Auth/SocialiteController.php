<?php

namespace App\Http\Controllers\User\Auth;
use App\Http\Controllers\Controller;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    /* ============================
     *   GOOGLE LOGIN
     * ============================ */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            return $this->handleSocialLogin($googleUser, 'google');

        } catch (Exception $e) {
            return redirect('/login')->withErrors(['google' => $e->getMessage()]);
        }
    }

    /* ============================
     *   FACEBOOK LOGIN
     * ============================ */
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        try {
            $facebookUser = Socialite::driver('facebook')->stateless()->user();
            return $this->handleSocialLogin($facebookUser, 'facebook');

        } catch (Exception $e) {
            return redirect('/login')->withErrors(['facebook' => $e->getMessage()]);
        }
    }

    /* ============================
     *   SHARED LOGIC
     * ============================ */
    private function handleSocialLogin($providerUser, $provider)
    {
        // Facebook sometimes returns NULL email
         $email = $providerUser->getEmail() ?? ($providerUser->id . '@' . $provider . '.local');

        // Check old user (by social OR email)
         $user = User::where('social_id', $providerUser->id)
                    ->orWhere('email', $email)
                    ->first();

        if ($user) {


            if (!$user->social_id) {
                $user->update([
                    'social_id'   => $providerUser->id,
                    'social_type' => $provider,
                ]);
            }
              Auth::login($user);
              
            return redirect()->route('home')->with('success', ucfirst($provider) . ' login successful');
        }

        // Create NEW user
        $newUser = User::create([
            'name'        => $providerUser->getName(),
            'email'       => $email,
            'social_id'   => $providerUser->id,
            'social_type' => $provider,
            'password'    => Hash::make(uniqid()),
            'is_active'   => true,
        ]);

        Auth::guard('web')->login($newUser);

        return redirect()->route('home')->with('success', ucfirst($provider) . ' login successful');
    }
}
