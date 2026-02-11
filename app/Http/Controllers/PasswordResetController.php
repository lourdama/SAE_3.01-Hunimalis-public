<?php

namespace App\Http\Controllers;

use App\Models\Professionnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['emailpro' => 'required|email']);

        $status = Password::broker('professionnels')->sendResetLink(
            $request->only('emailpro')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['emailpro' => __($status)]);
    }

    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset')->with(
            ['token' => $token, 'emailpro' => $request->emailpro]
        );
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'emailpro' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $status = Password::broker('professionnels')->reset(
            $request->only('emailpro', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->mdp = Hash::make($password);
                $user->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['emailpro' => __($status)]);
    }
}