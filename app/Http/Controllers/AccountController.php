<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AccountController extends Controller
{
    public function notifications(Request $request)
    {
        return view('User.Pages.Setting.notifications', [
            'user' => $request->user(),
        ]);
    }

    public function updateNotifications(Request $request)
    {
        $data = $request->validate([
            'notification_language'      => 'required|in:en,ar',
            'notify_email_marketing'     => 'nullable|boolean',
            'notify_sms_marketing'       => 'nullable|boolean',
            'notify_whatsapp_marketing'  => 'nullable|boolean',
        ]);

        $user = $request->user();

        $user->notification_language      = $data['notification_language'];
        $user->notify_email_marketing     = $request->boolean('notify_email_marketing');
        $user->notify_sms_marketing       = $request->boolean('notify_sms_marketing');
        $user->notify_whatsapp_marketing  = $request->boolean('notify_whatsapp_marketing');

        $user->save();

        return back()->with('success', 'Notification preferences updated.');
    }
    public function security(Request $request)
    {
        return view('User.Pages.Setting.security', [
            'user' => $request->user(),
        ]);
    }
    public function updateSecurity(Request $request)
    {
        $request->validate([
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();
        $user->password = bcrypt($request->new_password);
        $user->save();

        return redirect()->back()
            ->with('success', 'Password updated successfully.');
    }
    public function verify(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
        ]);

        $user = $request->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect',
            ], 422);
        }

        return response()->json(['success' => true]);
    }
}
