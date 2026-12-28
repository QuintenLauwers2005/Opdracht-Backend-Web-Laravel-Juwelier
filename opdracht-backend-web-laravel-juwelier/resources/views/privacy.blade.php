@extends('layouts.app')

@section('title', 'Privacyverklaring - Juwelier Hendrickx')
@section('meta_description', 'Hoe Juwelier Hendrickx in Vilvoorde omgaat met uw persoonsgegevens: welke gegevens we bewaren, waarom, hoe lang en wat uw rechten zijn.')

@section('content')
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <header class="mb-14 text-center">
            <p class="eyebrow">Uw gegevens, met zorg behandeld</p>
            <h1 class="page-title mt-3">Privacyverklaring</h1>
            <div class="ornament mt-5"><span class="text-[0.6rem]">◆</span></div>
            <p class="mt-6 text-sm text-ink-muted">Laatst bijgewerkt op {{ \Illuminate\Support\Carbon::parse('2026-12-28')->locale('nl')->translatedFormat('j F Y') }}</p>
        </header>

        <article class="panel space-y-10 p-8 leading-relaxed text-ink-soft sm:p-12 [&_h2]:font-serif [&_h2]:text-2xl [&_h2]:text-ink [&_ul]:mt-3 [&_ul]:list-disc [&_ul]:space-y-1 [&_ul]:pl-5">
            <section>
                <h2>1. Wie is verantwoordelijk?</h2>
                <p class="mt-3">
                    {{ $store['legal_name'] }}, {{ $store['street'] }}, {{ $store['postal_code'] }} {{ $store['city'] }}@if($store['vat']) (BTW {{ $store['vat'] }})@endif,
                    is verantwoordelijk voor de verwerking van uw persoonsgegevens via deze website.
                    Vragen over privacy kunt u sturen naar <a href="mailto:{{ $store['email'] }}" class="link-gold">{{ $store['email'] }}</a>
                    of stellen via {{ $store['phone'] }}.
                </p>
            </section>

            <section>
                <h2>2. Welke gegevens verwerken we, en waarom?</h2>
                <ul>
                    <li>
                        <strong class="font-medium text-ink">Contactformulier</strong>: naam, e-mailadres, onderwerp en uw bericht.
                        We gebruiken die enkel om uw vraag te beantwoorden (gerechtvaardigd belang / uw verzoek).
                    </li>
                    <li>
                        <strong class="font-medium text-ink">Account</strong>: naam, e-mailadres en wachtwoord (versleuteld opgeslagen),
                        en als u dat zelf invult een gebruikersnaam, verjaardag, profielfoto en tekst "over mij".
                        Nodig om uw account te laten werken (overeenkomst).
                    </li>
                    <li>
                        <strong class="font-medium text-ink">Reacties</strong> bij nieuwsberichten: de tekst, uw gebruikersnaam en het tijdstip.
                        Deze zijn zichtbaar voor andere bezoekers.
                    </li>
                    <li>
                        <strong class="font-medium text-ink">Technische gegevens</strong>: IP-adres en tijdstip in de serverlogboeken,
                        om misbruik (spam, inbraakpogingen) te kunnen opsporen (gerechtvaardigd belang).
                    </li>
                </ul>
                <p class="mt-3">
                    We verkopen uw gegevens nooit, gebruiken ze niet voor reclame en maken geen profielen op.
                </p>
            </section>

            <section>
                <h2>3. Hoe lang bewaren we ze?</h2>
                <ul>
                    <li>Contactberichten: maximaal {{ config('shop.contact_retention_months') }} maanden, daarna worden ze automatisch verwijderd.</li>
                    <li>Accountgegevens en reacties: tot u uw account verwijdert. Dat kan op elk moment zelf via uw profiel.</li>
                    <li>Serverlogboeken: maximaal 14 dagen.</li>
                    <li>Back-ups: ongeveer vijf weken, daarna worden ze automatisch verwijderd.</li>
                </ul>
            </section>

            <section>
                <h2>4. Wie krijgt uw gegevens te zien?</h2>
                <p class="mt-3">
                    Enkel de medewerkers van de winkel die het beheer van de website doen. Daarnaast werken we met
                    een hostingbedrijf (waar de website draait) en een e-maildienst (om mails te versturen). Zij
                    verwerken de gegevens alleen in onze opdracht. Lettertypes laden we via Bunny Fonts (EU),
                    zonder tracking.
                </p>
                <p class="mt-3">
                    Uw verjaardag is standaard enkel zichtbaar voor uzelf en de beheerders. U kiest zelf of andere
                    leden die op uw profiel zien.
                </p>
            </section>

            <section>
                <h2>5. Cookies</h2>
                <p class="mt-3">
                    Deze website gebruikt enkel cookies die nodig zijn om te werken: een sessiecookie (om u
                    ingelogd te houden) en een beveiligingscookie tegen vervalste formulieren. Er zijn geen
                    advertentie-, statistiek- of trackingcookies, daarom vragen we ook geen toestemming.
                </p>
            </section>

            <section>
                <h2>6. Uw rechten</h2>
                <p class="mt-3">
                    U hebt het recht om uw gegevens in te kijken, te laten verbeteren of te laten verwijderen, om
                    bezwaar te maken tegen de verwerking en om uw gegevens mee te nemen. Stuur daarvoor een mail
                    naar <a href="mailto:{{ $store['email'] }}" class="link-gold">{{ $store['email'] }}</a>; we
                    antwoorden binnen een maand.
                </p>
                <p class="mt-3">
                    Bent u niet tevreden over hoe we met uw gegevens omgaan, dan kunt u een klacht indienen bij de
                    <a href="https://www.gegevensbeschermingsautoriteit.be" class="link-gold" rel="noopener" target="_blank">Gegevensbeschermingsautoriteit</a>.
                </p>
            </section>

            <section>
                <h2>7. Beveiliging</h2>
                <p class="mt-3">
                    De website is enkel bereikbaar via een versleutelde verbinding (HTTPS). Wachtwoorden worden
                    nooit leesbaar opgeslagen, beheerders loggen in met tweestapsverificatie, en geüploade foto's
                    worden ontdaan van verborgen gegevens zoals de GPS-locatie.
                </p>
            </section>
        </article>
    </div>
@endsection
