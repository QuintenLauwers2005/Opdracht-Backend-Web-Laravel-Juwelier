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

];
