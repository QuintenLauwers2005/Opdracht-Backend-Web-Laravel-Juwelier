<?php

namespace App\Http\Controllers;

use App\Support\TwoFactor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Tweestapsverificatie aan- en uitzetten via het profiel.
 *
 * Het geheim wordt pas in de database bewaard als de gebruiker bewezen heeft
 * dat de app werkt (een geldige code ingeven). Tot dan staat het in de sessie.
 */
class TwoFactorSettingsController extends Controller
{
    public function show(Request $request, TwoFactor $twoFactor): View
    {
        $user = $request->user();
        $qrCode = null;
        $secret = null;

        if (! $user->hasTwoFactorEnabled()) {
            $secret = $request->session()->get('two_factor.pending_secret');

            if (! $secret) {
                $secret = $twoFactor->generateSecret();
                $request->session()->put('two_factor.pending_secret', $secret);
            }

            $qrCode = $twoFactor->qrCodeSvg($user, $secret);
        }

        return view('profile.two-factor', [
            'user' => $user,
            'qrCode' => $qrCode,
            'secret' => $secret,
            'recoveryCodes' => $request->session()->get('two_factor.recovery_codes'),
            'required' => $user->is_admin && config('shop.admin_requires_2fa'),
        ]);
    }

    /**
     * Bevestig de eerste code uit de app en zet 2FA aan.
     */
    public function store(Request $request, TwoFactor $twoFactor): RedirectResponse
    {
        $request->validate(['code' => 'required|string|max:20']);

        $user = $request->user();
        $secret = $request->session()->get('two_factor.pending_secret');

        if (! $secret || ! $twoFactor->verify($user, $request->string('code'), $secret)) {
            throw ValidationException::withMessages([
                'code' => 'Die code klopt niet. Controleer of de tijd op uw telefoon juist staat en probeer opnieuw.',
            ]);
        }

        $codes = $twoFactor->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $codes,
            'two_factor_confirmed_at' => now(),
        ])->save();

        $request->session()->forget('two_factor.pending_secret');

        return redirect()->route('two-factor.show')
            ->with('success', 'Tweestapsverificatie staat aan.')
            // Herstelcodes worden maar één keer getoond
            ->with('two_factor.recovery_codes', $codes);
    }

    /**
     * Nieuwe herstelcodes (de oude werken dan niet meer).
     */
    public function regenerateRecoveryCodes(Request $request, TwoFactor $twoFactor): RedirectResponse
    {
        $request->validateWithBag('recovery', ['password' => 'required|current_password']);

        $codes = $twoFactor->generateRecoveryCodes();
        $request->user()->forceFill(['two_factor_recovery_codes' => $codes])->save();

        return redirect()->route('two-factor.show')
            ->with('success', 'Nieuwe herstelcodes aangemaakt. De oude werken niet meer.')
            ->with('two_factor.recovery_codes', $codes);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('disable', ['password' => 'required|current_password']);

        $request->user()->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            'two_factor_last_timestep' => null,
        ])->save();

        return redirect()->route('two-factor.show')
            ->with('success', 'Tweestapsverificatie staat uit.');
    }
}
