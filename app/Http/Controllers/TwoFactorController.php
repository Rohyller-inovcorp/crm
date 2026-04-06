<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class TwoFactorController extends Controller
{
    public function enable(Request $request)
    {
        $user = $request->user();
        $google2fa = new \PragmaRX\Google2FA\Google2FA();
        $secret = $google2fa->generateSecretKey();
        $request->session()->put('2fa:secret', $secret);

        $otpauth = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        $builder = new Builder();
        $qrDataUri = $builder->build(
            writer: new PngWriter(),
            data: $otpauth,
            size: 220,
            margin: 0
        )->getDataUri();

        return response()->json([
            'secret' => $secret,
            'otpauth_url' => $otpauth,
            'qr_data_uri' => $qrDataUri,
        ]);
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $secret = $request->session()->get('2fa:secret');
        if (!$secret) {
            return response()->json(['message' => 'Sessao expirada.'], 422);
        }

        $google2fa = new \PragmaRX\Google2FA\Google2FA();
        $valid = $google2fa->verifyKey($secret, $request->code);
        if (!$valid) {
            return response()->json(['message' => 'Codigo invalido.'], 422);
        }

        $user = $request->user();
        $user->two_factor_secret = $secret;
        $user->two_factor_enabled_at = now();
        $user->save();

        $request->session()->forget('2fa:secret');

        return response()->json(['success' => true]);
    }

    public function disable(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = $request->user();
        if (!$user->two_factor_secret) {
            return response()->json(['success' => true]);
        }

        $google2fa = new \PragmaRX\Google2FA\Google2FA();
        $valid = $google2fa->verifyKey($user->two_factor_secret, $request->code);
        if (!$valid) {
            return response()->json(['message' => 'Codigo invalido.'], 422);
        }

        $user->two_factor_secret = null;
        $user->two_factor_enabled_at = null;
        $user->save();

        return response()->json(['success' => true]);
    }
}
