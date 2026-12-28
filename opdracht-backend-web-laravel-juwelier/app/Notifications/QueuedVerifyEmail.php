<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Standaard bevestigingsmail van Laravel, maar via de wachtrij: registreren
 * lukt dan ook als de mailserver even traag is of niet bereikbaar.
 */
class QueuedVerifyEmail extends VerifyEmail implements ShouldQueue
{
    use Queueable;
}
