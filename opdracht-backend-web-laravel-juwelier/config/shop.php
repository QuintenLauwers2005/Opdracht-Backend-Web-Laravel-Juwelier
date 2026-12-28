<?php

/*
|--------------------------------------------------------------------------
| Winkelinstellingen Juwelier Hendrickx
|--------------------------------------------------------------------------
|
| Instellingen die per omgeving kunnen verschillen staan hier, zodat ze
| via de .env aangepast kunnen worden in plaats van hardcoded in de code.
|
*/

return [

    // Adres dat de contactberichten van de website ontvangt
    'contact_email' => env('SHOP_CONTACT_EMAIL', 'admin@ehb.be'),

    // Hoofdbeheerder: dit account kan niet verwijderd of gedegradeerd worden
    'owner_email' => env('SHOP_OWNER_EMAIL', 'admin@ehb.be'),

    // Content-Security-Policy aanzetten (standaard alleen in productie)
    'csp_enabled' => env('SHOP_CSP_ENABLED', env('APP_ENV') === 'production'),

    // Enkel gebruikt bij het eerste seeden in productie (zie DatabaseSeeder)
    'admin_initial_password' => env('ADMIN_INITIAL_PASSWORD'),

    // Beheerders moeten tweestapsverificatie (authenticator-app) gebruiken
    // voor ze het beheerpaneel in mogen. Standaard aan in productie.
    'admin_requires_2fa' => env('SHOP_ADMIN_2FA', env('APP_ENV') === 'production'),

    // Bij een serverfout (500) een mail sturen naar de hoofdbeheerder.
    // Dezelfde fout wordt hoogstens één keer per uur gemeld.
    'error_mail' => env('SHOP_ERROR_MAIL', env('APP_ENV') === 'production'),

    // Privacy (GDPR): contactberichten worden na zoveel maanden automatisch
    // verwijderd door de scheduler (php artisan model:prune).
    'contact_retention_months' => (int) env('SHOP_CONTACT_RETENTION_MONTHS', 24),

    /*
    | Gegevens van de winkel. Eén plek, gebruikt in de footer, de
    | contactpagina, de privacyverklaring en de gegevens voor Google.
    */
    'store' => [
        'name' => 'Juwelier Hendrickx',
        'legal_name' => env('SHOP_LEGAL_NAME', 'Juwelier Hendrickx'),
        'vat' => env('SHOP_VAT_NUMBER'),
        'street' => 'Leuvensestraat 3',
        'postal_code' => '1800',
        'city' => 'Vilvoorde',
        'country' => 'BE',
        'phone' => env('SHOP_PHONE', '02 251 50 35'),
        'email' => env('SHOP_PUBLIC_EMAIL', 'info@juwelierhendrickx.be'),
        'founded' => 1973,
        // Openingsuren: label voor de site + schema.org-notatie voor Google
        'hours' => [
            ['label' => 'Di, Do – Za', 'time' => '10:00 – 17:00', 'days' => ['Tuesday', 'Thursday', 'Friday', 'Saturday'], 'opens' => '10:00', 'closes' => '17:00'],
            ['label' => 'Woensdag', 'time' => '10:00 – 15:00', 'days' => ['Wednesday'], 'opens' => '10:00', 'closes' => '15:00'],
            ['label' => 'Zo – Ma', 'time' => 'Gesloten', 'days' => [], 'opens' => null, 'closes' => null],
        ],
    ],

];
