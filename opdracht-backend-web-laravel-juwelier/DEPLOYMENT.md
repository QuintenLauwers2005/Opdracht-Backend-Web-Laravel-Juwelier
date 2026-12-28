# Juwelier Hendrickx: in productie zetten

Deze handleiding beschrijft hoe de site veilig op een webserver komt en hoe je
ze daarna onderhoudt.

## 1. Vereisten op de server

- PHP 8.3 of hoger met de extensies `pdo_sqlite` (of `pdo_mysql`), `mbstring`,
  `openssl`, `fileinfo`, `gd` (met WebP-ondersteuning), `ctype`, `tokenizer`,
  `xml`, `zip`
- Het programma `sqlite3` (voor de database-back-up: `apt install sqlite3`)
- Composer 2
- Node.js 20+ (alleen nodig om de CSS/JS te bouwen; dat kan ook lokaal)
- Een webserver (Nginx of Apache) waarvan de **document root naar `public/`
  wijst**, nooit naar de projectmap zelf. Anders zijn `.env` en de database
  publiek leesbaar.
- Een geldig HTTPS-certificaat (bv. Let's Encrypt)

## 2. Eerste installatie

```bash
# Code ophalen
git clone <repository> juwelier && cd juwelier/opdracht-backend-web-laravel-juwelier

# PHP-packages zonder ontwikkeltools
composer install --no-dev --optimize-autoloader

# Configuratie
cp .env.production.example .env
php artisan key:generate
# Vul nu in .env in: APP_URL, MAIL_*, SHOP_OWNER_EMAIL, SHOP_CONTACT_EMAIL,
# SHOP_PHONE, SHOP_VAT_NUMBER, BACKUP_ARCHIVE_PASSWORD
# en (tijdelijk) ADMIN_INITIAL_PASSWORD

# Database
touch database/database.sqlite          # enkel bij SQLite
php artisan migrate --force
php artisan db:seed --force             # maakt beheerder, categorieën en FAQ aan

# Verwijder ADMIN_INITIAL_PASSWORD nu weer uit .env!

# Geüploade foto's publiek bereikbaar maken
php artisan storage:link

# Frontend bouwen
npm ci && npm run build
rm -f public/hot                        # mag NOOIT op de server staan

# Caches voor snelheid
php artisan optimize
```

Log daarna in met het beheerdersaccount. Je wordt eerst naar de pagina
**Tweestapsverificatie** gestuurd: scan de QR-code met een authenticator-app
(Google Authenticator, Microsoft Authenticator, 1Password, ...), bevestig met
een code en **bewaar de herstelcodes** op een veilige plek. Pas daarna is het
beheerpaneel bereikbaar. Wijzig vervolgens het wachtwoord via het profiel.

> Kwijt telefoon én herstelcodes? Zet 2FA dan uit via de server:
> `php artisan tinker` →
> `App\Models\User::where('email', '...')->first()->forceFill(['two_factor_secret' => null, 'two_factor_confirmed_at' => null])->save();`

### Bestandsrechten

De webserver-gebruiker (bv. `www-data`) moet enkel kunnen schrijven in:

```bash
chown -R www-data:www-data storage bootstrap/cache database
chmod -R 775 storage bootstrap/cache
chmod 640 .env
```

## 3. Achtergrondtaken (verplicht)

Alle mails (contactformulier, bevestigingsmail bij registratie, wachtwoord
vergeten) gaan via een database-wachtrij. **Zonder draaiende worker worden er
geen mails verstuurd.** Laat een worker draaien via Supervisor of systemd:

```ini
[program:juwelier-queue]
command=php /pad/naar/project/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
```

En voeg de Laravel-scheduler toe aan de crontab van `www-data`:

```
* * * * * cd /pad/naar/project && php artisan schedule:run >> /dev/null 2>&1
```

De scheduler doet elke nacht (overzicht: `php artisan schedule:list`):

| Tijd | Taak |
|---|---|
| 01:30 | oude back-ups opruimen |
| 02:00 | back-up van database, foto's en `.env` |
| 03:00 | contactberichten ouder dan `SHOP_CONTACT_RETENTION_MONTHS` verwijderen |
| 03:15 / 03:30 | verlopen reset-links en oude mislukte jobs opruimen |
| 08:00 | controleren of de laatste back-up recent is (anders mail naar de hoofdbeheerder) |

Mislukte mails bekijken en opnieuw proberen: `php artisan queue:failed` en
`php artisan queue:retry all`.

## 4. Updates uitrollen

```bash
php artisan down                        # toont de onderhoudspagina (503)
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm ci && npm run build
php artisan optimize
php artisan queue:restart
php artisan up
```

## 5. Back-ups

Back-ups gebeuren automatisch elke nacht met `spatie/laravel-backup`
(instellingen in `config/backup.php`). Het zip-archief bevat:

- een dump van de database
- `storage/app/public/` (geüploade productfoto's, nieuwsfoto's en profielfoto's)
- `.env` (met de `APP_KEY`)

Het archief wordt versleuteld met `BACKUP_ARCHIVE_PASSWORD`; bewaar dat
wachtwoord ook buiten de server. Back-ups worden ongeveer vijf weken bewaard.

Standaard staan ze op dezelfde server (`storage/app/private/juwelier-hendrickx`).
Dat beschermt tegen fouten, maar niet tegen een kapotte server. Zet daarom
een tweede schijf (bv. S3, Backblaze of een FTP-schijf) in
`config/filesystems.php` en voeg die toe aan `BACKUP_DISKS`, bijvoorbeeld
`BACKUP_DISKS=local,s3`.

Handmatig: `php artisan backup:run` en `php artisan backup:list`.

**Wijzig de `APP_KEY` nooit zomaar.** De 2FA-sleutels van de beheerders zijn
ermee versleuteld; met een nieuwe sleutel kan niemand nog inloggen met 2FA.
Moet hij toch veranderen, zet de oude dan in `APP_PREVIOUS_KEYS`.

Test af en toe of een back-up ook echt terug te zetten is.

## 6. Ingebouwde beveiliging

| Maatregel | Waar |
|---|---|
| Security headers (CSP, X-Frame-Options, HSTS, ...) | `app/Http/Middleware/SecurityHeaders.php` |
| Rate limiting op login, registratie, wachtwoord-reset, contact, reacties, profiel | `app/Providers/AppServiceProvider.php`, `routes/` |
| Honeypot tegen spambots op het contactformulier | `ContactController` |
| Admin-rechten niet via formulieren te zetten (mass assignment) | `app/Models/User.php` |
| Hoofdbeheerder niet te verwijderen/degraderen; admins kunnen zichzelf niet buitensluiten | `AdminUserController` |
| Uploads enkel JPG/PNG/WEBP, max. 2 MB (geen SVG); foto's worden verkleind, omgezet naar WebP en ontdaan van EXIF/GPS-gegevens | controllers, `app/Support/ImageUploader.php` |
| Tweestapsverificatie (authenticator-app), verplicht voor beheerders | `app/Support/TwoFactor.php`, `IsAdmin` |
| Reageren enkel met bevestigd e-mailadres | `routes/web.php` (`verified`) |
| Wachtwoorden uit bekende datalekken geweigerd (Have I Been Pwned) | `AppServiceProvider` |
| Foutmelding per mail naar de hoofdbeheerder (max. 1x per uur per fout) | `app/Support/ErrorNotifier.php` |
| Strengere wachtwoordregels in productie (10 tekens, hoofd-/kleine letters, cijfers) | `AppServiceProvider` |
| HTTPS geforceerd, versleutelde en `Secure` sessiecookies | `AppServiceProvider`, `.env` |
| `migrate:fresh` / `db:wipe` geweigerd in productie | `AppServiceProvider` |
| Geen demo-accounts in productie | `DatabaseSeeder` |
| Eigen foutpagina's zonder technische details | `resources/views/errors/` |

Draai de tests na elke wijziging: `php artisan test`. `tests/Feature/SecurityTest.php`,
`TwoFactorTest.php` en `ImprovementsTest.php` controleren dat bovenstaande
maatregelen blijven werken.

### Privacy (GDPR)

- Privacyverklaring op `/privacy` (gelinkt in de footer, bij het
  contactformulier en bij registratie). **Laat de tekst nakijken** en vul
  `SHOP_LEGAL_NAME` en `SHOP_VAT_NUMBER` in.
- Contactberichten worden automatisch verwijderd na
  `SHOP_CONTACT_RETENTION_MONTHS` maanden (standaard 24).
- Verjaardagen zijn standaard enkel zichtbaar voor de gebruiker zelf en
  beheerders; leden kiezen zelf of anderen ze zien.
- Leden kunnen hun account zelf verwijderen via hun profiel.
- Enkel functionele cookies (sessie en CSRF), dus geen cookiebanner nodig.

## 7. CI-pipeline (GitHub Actions)

Bij elke push naar `master` en bij elke pull request draait
`.github/workflows/ci.yml` (in de root van de repository) automatisch:

1. **Codekwaliteit**: `pint --test` (opmaak) en Larastan (`phpstan analyse`)
2. **Tests**: alle tests op PHP 8.3 en 8.4
3. **Beveiligingsaudit**: `composer audit` en `npm audit`
4. **Productiebuild**: installatie zonder ontwikkeltools, migratie, seeden,
   caches, en daarna een controle dat de belangrijkste pagina's laden en
   de security headers aanwezig zijn

Elke maandag draait de pipeline ook vanzelf, om nieuwe kwetsbaarheden in
packages op te sporen. Zet de site enkel online als alle jobs groen zijn.

Dezelfde controles lokaal draaien (behalve de productiebuild):

```bash
composer ci
```

Faalt de stijlcontrole, dan zet `vendor/bin/pint` de opmaak automatisch recht.
Larastan apart draaien: `vendor/bin/phpstan analyse`.

### Dependabot

`.github/dependabot.yml` laat GitHub elke maandag pull requests openen voor
nieuwe versies van PHP- en npm-packages (kleine updates gegroepeerd in één PR).
Elke PR doorloopt de pipeline: groen = veilig om te mergen. Zet daarnaast in
GitHub onder *Settings → Code security* de **Dependabot security updates** aan.

### Branch protection

Zet in GitHub onder *Settings → Branches* een regel op `master` met
"Require status checks to pass" en vink de CI-jobs aan. Dan kan er niets
op `master` komen zolang de pipeline rood is.

## 8. Regelmatig onderhoud

- Wekelijks: de pull requests van Dependabot nakijken en mergen als de
  pipeline groen is.
- Bij een mail "Fout op de website": kijk in `storage/logs/` voor de details.
  Wil je uitgebreidere foutopvolging, koppel dan later Sentry of Flare.
- Logbestanden staan in `storage/logs/` (dagelijks, 14 dagen bewaard).
- Controleer de health check: `https://<domein>/up` moet status 200 geven.
  Koppel die aan een monitoringdienst (bv. UptimeRobot) voor een melding
  bij downtime.

## 9. Achter een proxy of load balancer

Zit de site achter Cloudflare of een load balancer die HTTPS afhandelt,
voeg dan in `bootstrap/app.php` binnen `withMiddleware` toe:

```php
$middleware->trustProxies(at: '*');   // of beter: de IP-adressen van de proxy
```

Anders denkt Laravel dat bezoekers via HTTP binnenkomen.
