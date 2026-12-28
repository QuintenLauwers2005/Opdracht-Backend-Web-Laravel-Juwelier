<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $isProduction = $this->app->isProduction();

        // In productie: alle links via HTTPS
        if ($isProduction) {
            URL::forceScheme('https');
        }

        // In productie: commando's als migrate:fresh / db:wipe weigeren
        DB::prohibitDestructiveCommands($isProduction);

        // Wachtwoordregels die overal gebruikt worden (registratie, profiel, beheer)
        Password::defaults(function () use ($isProduction) {
            return $isProduction
                ? Password::min(10)->letters()->mixedCase()->numbers()
                : Password::min(8);
        });

        $this->configureRateLimiting();
    }

    /**
     * Limieten tegen spam en brute-force aanvallen.
     * Bij overschrijding krijgt de bezoeker een 429-pagina.
     */
    private function configureRateLimiting(): void
    {
        // Contactformulier: 5 berichten per 10 minuten per IP-adres
        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinutes(10, 5)->by($request->ip());
        });

        // Reacties: 6 per minuut per gebruiker
        RateLimiter::for('comments', function (Request $request) {
            return Limit::perMinute(6)->by($request->user()?->id ?: $request->ip());
        });

        // Registreren: 5 accounts per uur per IP-adres
        RateLimiter::for('register', function (Request $request) {
            return Limit::perHour(5)->by($request->ip());
        });

        // Wachtwoord-reset mails: 5 per uur per IP-adres
        RateLimiter::for('password-reset', function (Request $request) {
            return Limit::perHour(5)->by($request->ip());
        });

        // Profiel bijwerken (incl. wachtwoord wijzigen): 10 per minuut
        RateLimiter::for('profile', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });
    }
}
