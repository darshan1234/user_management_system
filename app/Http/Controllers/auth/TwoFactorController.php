<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FALaravel\Facade as Google2FA;

class TwoFactorController extends Controller
{
    public function show2faForm()
    {
        $user = Auth::user();

        // Generate secret if not exists
        if (!$user->google2fa_secret) {
            $user->google2fa_secret = Google2FA::generateSecretKey();
            $user->save();
        }

        $QR_Image = Google2FA::getQRCodeInline(
            config('app.name'),
            $user->email,
            $user->google2fa_secret
        );

        return view('auth.auth', [
            'QR_Image' => $QR_Image,
            'secret'   => $user->google2fa_secret
        ]);
    }

    public function verify2fa(Request $request)
    {
        $request->validate([
            'one_time_password' => ['required', 'digits:6'],
        ]);

        $user = Auth::user();

        $valid = Google2FA::verifyKey(
            $user->google2fa_secret,
            $request->one_time_password
        );

        if ($valid) {
            session(['2fa_verified' => true]);
            return redirect()->route('users.view.index');
        }

        return back()->withErrors([
            'one_time_password' => 'Invalid verification code.',
        ]);
    }
}