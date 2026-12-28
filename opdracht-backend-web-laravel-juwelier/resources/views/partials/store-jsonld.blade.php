{{--
    Gestructureerde gegevens voor Google (schema.org): zo kan Google het adres,
    telefoonnummer en de openingsuren tonen bij zoekresultaten en in Maps.
    Een JSON-blok wordt niet uitgevoerd, dus de CSP blokkeert dit niet.
--}}
@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'JewelryStore',
        'name' => $store['name'],
        'url' => route('home'),
        'telephone' => $store['phone'],
        'email' => $store['email'],
        'foundingDate' => (string) $store['founded'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $store['street'],
            'postalCode' => $store['postal_code'],
            'addressLocality' => $store['city'],
            'addressCountry' => $store['country'],
        ],
        'openingHoursSpecification' => collect($store['hours'])
            ->filter(fn ($row) => $row['opens'] !== null)
            ->map(fn ($row) => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => $row['days'],
                'opens' => $row['opens'],
                'closes' => $row['closes'],
            ])
            ->values()
            ->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
