<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Geplande taken
|--------------------------------------------------------------------------
| Draaien enkel als op de server deze cronregel staat (zie DEPLOYMENT.md):
|   * * * * * cd /pad/naar/app && php artisan schedule:run >> /dev/null 2>&1
| Overzicht bekijken: php artisan schedule:list
*/

// Back-up van database + geüploade foto's, elke nacht. Daarna oude back-ups
// opruimen en controleren of de laatste back-up recent genoeg is (anders
// krijgt de hoofdbeheerder een mail).
Schedule::command('backup:clean')->dailyAt('01:30')->onOneServer();
Schedule::command('backup:run')->dailyAt('02:00')->onOneServer();
Schedule::command('backup:monitor')->dailyAt('08:00');

// Privacy: contactberichten ouder dan de bewaartermijn verwijderen
Schedule::command('model:prune')->dailyAt('03:00');

// Verlopen wachtwoord-reset links en oude mislukte wachtrij-jobs opruimen
Schedule::command('auth:clear-resets')->dailyAt('03:15');
Schedule::command('queue:prune-failed --hours=720')->dailyAt('03:30');
