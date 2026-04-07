<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class UserController extends Controller
{


    public function viewprofile()
    {
        return view('user.pages.setting.viewprofile');
    }


    public function updateprofile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone'     => ['nullable', 'string', 'max:20'],
            'birthday'  => ['nullable', 'date'],
            'gender'    => ['nullable', 'in:male,female'],
        ]);

        $user->name     = $validated['name'];
        $user->email    = $validated['email'];
        $user->phone    = $validated['phone']    ?? $user->phone;
        $user->birthday = $validated['birthday'] ?? $user->birthday;
        $user->gender   = $validated['gender']   ?? $user->gender;


        $user->save();

        return redirect()
            ->route('setting.viewprofile')
            ->with('success', 'Profile updated successfully.');
    }
}
