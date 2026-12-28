# Juwelier Hendrickx: in productie zetten

Deze handleiding beschrijft hoe de site veilig op een webserver komt en hoe je
ze daarna onderhoudt.

## 1. Vereisten op de server

- PHP 8.3 of hoger met de extensies `pdo_sqlite` (of `pdo_mysql`), `mbstring`,
  `openssl`, `fileinfo`, `gd`, `ctype`, `tokenizer`, `xml`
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
# Vul nu in .env in: APP_URL, MAIL_*, SHOP_OWNER_EMAIL, SHOP_CONTACT_EMAIL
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

Log daarna in met het beheerdersaccount en **wijzig meteen het wachtwoord**
via het profiel.

### Bestandsrechten

De webserver-gebruiker (bv. `www-data`) moet enkel kunnen schrijven in:

```bash
chown -R www-data:www-data storage bootstrap/cache database
chmod -R 775 storage bootstrap/cache
chmod 640 .env
```

## 3. Achtergrondtaken

De site gebruikt een database-wachtrij. Laat een worker draaien via
Supervisor of systemd:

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

Neem minstens dagelijks een back-up van:

- `database/database.sqlite` (of een `mysqldump` bij MySQL)
- `storage/app/public/` (geüploade productfoto's, nieuwsfoto's en profielfoto's)
- `.env` (apart en versleuteld bewaren: bevat de `APP_KEY`)

Zonder de originele `APP_KEY` zijn versleutelde sessies en wachtwoord-reset
links ongeldig. Bewaar hem dus veilig.

Test af en toe of een back-up ook echt terug te zetten is.

## 6. Ingebouwde beveiliging

| Maatregel | Waar |
|---|---|
| Security headers (CSP, X-Frame-Options, HSTS, ...) | `app/Http/Middleware/SecurityHeaders.php` |
| Rate limiting op login, registratie, wachtwoord-reset, contact, reacties, profiel | `app/Providers/AppServiceProvider.php`, `routes/` |
| Honeypot tegen spambots op het contactformulier | `ContactController` |
| Admin-rechten niet via formulieren te zetten (mass assignment) | `app/Models/User.php` |
| Hoofdbeheerder niet te verwijderen/degraderen; admins kunnen zichzelf niet buitensluiten | `AdminUserController` |
| Uploads enkel JPG/PNG/WEBP, max. 2 MB (geen SVG) | controllers |
| Strengere wachtwoordregels in productie (10 tekens, hoofd-/kleine letters, cijfers) | `AppServiceProvider` |
| HTTPS geforceerd, versleutelde en `Secure` sessiecookies | `AppServiceProvider`, `.env` |
| `migrate:fresh` / `db:wipe` geweigerd in productie | `AppServiceProvider` |
| Geen demo-accounts in productie | `DatabaseSeeder` |
| Eigen foutpagina's zonder technische details | `resources/views/errors/` |

Draai de tests na elke wijziging: `php artisan test`. `tests/Feature/SecurityTest.php`
controleert dat bovenstaande maatregelen blijven werken.

## 7. CI-pipeline (GitHub Actions)

Bij elke push naar `master` en bij elke pull request draait
`.github/workflows/ci.yml` (in de root van de repository) automatisch:

1. **Codestijl**: `pint --test`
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

## 8. Regelmatig onderhoud

- Maandelijks: `composer audit` en `npm audit` uitvoeren en packages bijwerken
  (`composer update`, `npm update`), daarna `php artisan test`.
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
