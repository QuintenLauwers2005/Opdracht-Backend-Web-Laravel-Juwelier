<?php

namespace App\Support;

use App\Models\User;
use BaconQrCode\Renderer\Color\Rgb;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

/**
 * Tweestapsverificatie met een authenticator-app (Google Authenticator,
 * Microsoft Authenticator, 1Password, ...): de app toont elke 30 seconden
 * een nieuwe code van 6 cijfers, berekend uit een gedeeld geheim.
 */
class TwoFactor
{
    public function __construct(private Google2FA $engine) {}

    public function generateSecret(): string
    {
        return $this->engine->generateSecretKey(32);
    }

    /**
     * QR-code als inline SVG (geen externe dienst, werkt met de CSP).
     */
    public function qrCodeSvg(User $user, string $secret): string
    {
        $url = $this->engine->getQRCodeUrl(config('shop.store.name'), $user->email, $secret);

        $renderer = new ImageRenderer(
            new RendererStyle(200, 1, null, null, Fill::uniformColor(new Rgb(255, 255, 255), new Rgb(28, 28, 26))),
            new SvgImageBackEnd
        );

        $svg = (new Writer($renderer))->writeString($url);

        // XML-declaratie weglaten zodat de SVG rechtstreeks in de HTML kan
        return trim(preg_replace('/^<\?xml.*?\?>/', '', $svg));
    }

    /**
     * Controleer een code uit de app. Elke code werkt maar één keer: we
     * onthouden het tijdvak van de laatst geaccepteerde code.
     */
    public function verify(User $user, string $code, ?string $secret = null): bool
    {
        $secret ??= $user->two_factor_secret;
        $code = preg_replace('/\s+/', '', $code);

        if ($secret === null || ! preg_match('/^\d{6}$/', $code)) {
            return false;
        }

        // window 1 = de code van 30 seconden ervoor/erna telt ook (klokverschil)
        // (een vorig tijdvak meegeven, ook 0, zorgt dat we het tijdvak terugkrijgen)
        $timestep = $this->engine->verifyKeyNewer($secret, $code, (int) $user->two_factor_last_timestep, 1);

        if (! is_int($timestep)) {
            return false;
        }

        $user->forceFill(['two_factor_last_timestep' => $timestep])->save();

        return true;
    }

    /**
     * Gebruik een herstelcode (voor als de telefoon kwijt is). Elke code
     * werkt één keer en wordt daarna geschrapt.
     */
    public function useRecoveryCode(User $user, string $code): bool
    {
        $codes = $user->two_factor_recovery_codes ?? [];
        $code = strtolower(trim($code));

        foreach ($codes as $index => $stored) {
            if (hash_equals($stored, $code)) {
                unset($codes[$index]);
                $user->forceFill(['two_factor_recovery_codes' => array_values($codes)])->save();

                return true;
            }
        }

        return false;
    }

    /**
     * @return list<string>
     */
    public function generateRecoveryCodes(): array
    {
        return collect(range(1, 8))
            ->map(fn () => strtolower(Str::random(5).'-'.Str::random(5)))
            ->all();
    }
}
