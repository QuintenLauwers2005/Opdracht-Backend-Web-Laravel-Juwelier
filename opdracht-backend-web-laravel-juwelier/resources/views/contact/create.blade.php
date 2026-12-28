@extends('layouts.app')

@section('title', 'Contact - Juwelier Hendrickx')
@section('meta_description', 'Contacteer Juwelier Hendrickx, Leuvensestraat 3 in Vilvoorde. Adres, telefoon, openingsuren en contactformulier.')

@push('head')
    @include('partials.store-jsonld')
@endpush

@section('content')
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <header class="mb-14 text-center">
            <p class="eyebrow">Wij staan voor u klaar</p>
            <h1 class="page-title mt-3">Contacteer ons</h1>
            <div class="ornament mt-5"><span class="text-[0.6rem]">◆</span></div>
        </header>

        <div class="grid grid-cols-1 gap-12 lg:grid-cols-[1fr_20rem] lg:gap-16">
            {{-- Formulier --}}
            <form action="{{ route('contact.store') }}" method="POST" class="panel p-8 sm:p-12">
                @csrf

                {{-- Honeypot tegen spambots: onzichtbaar voor mensen, niet invullen --}}
                <div class="absolute -left-[9999px]" aria-hidden="true">
                    <label for="website">Laat dit veld leeg</label>
                    <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
                    <div>
                        <label for="name" class="field-label">Naam</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required class="field">
                    </div>
                    <div>
                        <label for="email" class="field-label">E-mail</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required class="field">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="subject" class="field-label">Onderwerp</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required class="field">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="field-label">Bericht</label>
                        <textarea name="message" id="message" rows="6" required class="field resize-y">{{ old('message') }}</textarea>
                    </div>
                </div>

                <p class="mt-8 text-sm text-ink-muted">
                    We gebruiken uw gegevens enkel om uw vraag te beantwoorden.
                    Lees er meer over in onze <a href="{{ route('privacy') }}" class="link-gold">privacyverklaring</a>.
                </p>

                <button type="submit" class="btn-primary mt-6 w-full sm:w-auto">Verstuur bericht</button>
            </form>

            {{-- Gegevens --}}
            <aside class="space-y-10">
                <div>
                    <h3 class="text-[0.7rem] font-sans font-medium uppercase tracking-[0.25em] !text-gold-600">Adres</h3>
                    <p class="mt-3 font-serif text-xl leading-snug">{{ $store['street'] }}<br>{{ $store['postal_code'] }} {{ $store['city'] }}</p>
                </div>
                <div>
                    <h3 class="text-[0.7rem] font-sans font-medium uppercase tracking-[0.25em] !text-gold-600">Contact</h3>
                    <a href="tel:{{ preg_replace('/\D/', '', $store['phone']) }}" class="mt-3 block font-serif text-xl leading-snug hover:text-gold-700">{{ $store['phone'] }}</a>
                    <a href="mailto:{{ $store['email'] }}" class="mt-1 block text-ink-soft hover:text-gold-700">{{ $store['email'] }}</a>
                </div>
                <div>
                    <h3 class="text-[0.7rem] font-sans font-medium uppercase tracking-[0.25em] !text-gold-600">Openingsuren</h3>
                    <dl class="mt-3 space-y-1 text-ink-soft">
                        @foreach($store['hours'] as $row)
                            <div class="flex justify-between"><dt>{{ $row['label'] }}</dt><dd>{{ $row['time'] }}</dd></div>
                        @endforeach
                    </dl>
                </div>
            </aside>
        </div>
    </div>
@endsection
