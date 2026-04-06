<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TwoFactorChallengeController extends Controller
{
    public function show(Request $request)
    {
        if (!$request->session()->has('2fa:user_id')) {
            return redirect()->route('login');
        }

        return Inertia::render('Auth/TwoFactorChallenge');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $userId = $request->session()->get('2fa:user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = \App\Models\User::find($userId);
        if (!$user || !$user->two_factor_secret) {
            return redirect()->route('login');
        }

        $google2fa = new \PragmaRX\Google2FA\Google2FA();
        if (!$google2fa->verifyKey($user->two_factor_secret, $request->code)) {
            return back()->withErrors(['code' => 'Codigo invalido.']);
        }

        Auth::login($user);
        $request->session()->forget('2fa:user_id');
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
