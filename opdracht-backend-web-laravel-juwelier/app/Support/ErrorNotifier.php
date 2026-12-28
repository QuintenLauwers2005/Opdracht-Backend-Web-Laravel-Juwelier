<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Stuurt de hoofdbeheerder een mail als er een onverwachte fout (500) is.
 *
 * Bewust eenvoudig en zonder externe dienst: dezelfde fout wordt hoogstens
 * één keer per uur gemeld, zodat een kapotte pagina de mailbox niet doet
 * overlopen. Er gaan geen formuliergegevens van bezoekers mee in de mail.
 * Voor uitgebreidere opvolging kan later een dienst als Sentry of Flare.
 */
class ErrorNotifier
{
    public static function report(Throwable $e): void
    {
        if (! config('shop.error_mail') || blank(config('shop.owner_email'))) {
            return;
        }

        $key = 'error-mail:'.sha1($e::class.$e->getFile().$e->getLine());

        // Cache::add lukt enkel als de sleutel nog niet bestaat
        if (! Cache::add($key, true, now()->addHour())) {
            return;
        }

        try {
            $url = app()->runningInConsole() ? 'console: '.implode(' ', $_SERVER['argv'] ?? []) : request()->fullUrl();

            $body = implode("\n", [
                'Er is een fout opgetreden op de website.',
                '',
                'Tijdstip: '.now()->format('d/m/Y H:i:s'),
                'Adres:    '.$url,
                'Fout:     '.$e::class,
                'Melding:  '.$e->getMessage(),
                'Plaats:   '.$e->getFile().':'.$e->getLine(),
                '',
                'Meer details staan in storage/logs op de server.',
                'Dezelfde fout wordt het komende uur niet opnieuw gemeld.',
            ]);

            Mail::raw($body, function ($message) use ($e) {
                $message->to(config('shop.owner_email'))
                    ->subject('[Juwelier Hendrickx] Fout op de website: '.class_basename($e));
            });
        } catch (Throwable) {
            // Mailen mislukt (bv. mailserver plat)? Dan staat de fout nog altijd
            // in het logbestand. Nooit een tweede fout veroorzaken.
        }
    }
}
