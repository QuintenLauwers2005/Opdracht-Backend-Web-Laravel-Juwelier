@extends('layouts.app')

@section('title', 'Tweestapsverificatie - Juwelier Hendrickx')
@section('noindex', true)

@section('content')
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <header class="mb-12 text-center">
            <p class="eyebrow">Mijn account</p>
            <h1 class="page-title mt-3">Tweestapsverificatie</h1>
            <div class="ornament mt-5"><span class="text-[0.6rem]">◆</span></div>
        </header>

        {{-- Herstelcodes: worden maar één keer getoond --}}
        @if($recoveryCodes)
            <div class="panel mb-8 border-gold-500 p-8 sm:p-10">
                <h2 class="font-serif text-2xl">Uw herstelcodes</h2>
                <p class="mt-3 text-ink-soft">
                    Bewaar deze codes op een veilige plek (bv. afgedrukt of in een wachtwoordmanager).
                    Raakt u uw telefoon kwijt, dan kunt u met elk van deze codes één keer inloggen.
                    <strong class="font-medium text-ink">Ze worden maar één keer getoond.</strong>
                </p>
                <ul class="mt-6 grid grid-cols-2 gap-3 font-mono text-sm text-ink">
                    @foreach($recoveryCodes as $code)
                        <li class="border border-line bg-ivory px-3 py-2 text-center">{{ $code }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($user->hasTwoFactorEnabled())
            <div class="panel p-8 sm:p-10">
                <p class="eyebrow !text-forest">Actief</p>
                <h2 class="mt-2 font-serif text-3xl">Uw account is extra beveiligd</h2>
                <p class="mt-4 text-ink-soft">
                    Aangezet op {{ $user->two_factor_confirmed_at->locale('nl')->translatedFormat('j F Y') }}.
                    U hebt nog {{ count($user->two_factor_recovery_codes ?? []) }} ongebruikte herstelcodes.
                </p>

                <div class="mt-10 grid gap-10 border-t border-line pt-8 sm:grid-cols-2">
                    <form method="POST" action="{{ route('two-factor.recovery-codes') }}">
                        @csrf
                        <h3 class="font-serif text-xl">Nieuwe herstelcodes</h3>
                        <p class="mt-2 text-sm text-ink-muted">De oude codes werken daarna niet meer.</p>
                        <label for="recovery_password" class="field-label mt-4">Wachtwoord</label>
                        <input type="password" name="password" id="recovery_password" required autocomplete="current-password" class="field">
                        @error('password', 'recovery')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="btn-outline mt-4">Aanmaken</button>
                    </form>

                    <form method="POST" action="{{ route('two-factor.destroy') }}"
                          data-confirm="Tweestapsverificatie uitzetten? Uw account is dan minder goed beveiligd.">
                        @csrf
                        @method('DELETE')
                        <h3 class="font-serif text-xl">Uitzetten</h3>
                        <p class="mt-2 text-sm text-ink-muted">
                            @if($required)
                                Als beheerder hebt u 2FA nodig voor het beheerpaneel.
                            @else
                                Inloggen kan dan weer met enkel uw wachtwoord.
                            @endif
                        </p>
                        <label for="disable_password" class="field-label mt-4">Wachtwoord</label>
                        <input type="password" name="password" id="disable_password" required autocomplete="current-password" class="field">
                        @error('password', 'disable')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="mt-4 inline-flex items-center border border-red-900 px-6 py-3 text-xs uppercase tracking-[0.2em] text-red-900 transition hover:bg-red-900 hover:text-ivory">
                            Uitzetten
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="panel p-8 sm:p-10">
                <p class="text-ink-soft">
                    Met tweestapsverificatie hebt u bij het inloggen naast uw wachtwoord ook een code nodig uit een
                    app op uw telefoon, zoals Google Authenticator, Microsoft Authenticator of 1Password.
                    Wie uw wachtwoord kent, kan dan nog steeds niet inloggen.
                    @if($required)
                        <strong class="font-medium text-ink">Voor beheerders is dit verplicht.</strong>
                    @endif
                </p>

                <ol class="mt-10 space-y-10">
                    <li class="grid gap-6 sm:grid-cols-[auto_1fr] sm:items-start">
                        <div class="mx-auto w-[200px] border border-line bg-white p-2 sm:mx-0 [&_svg]:h-auto [&_svg]:w-full">
                            {!! $qrCode !!}
                        </div>
                        <div>
                            <h2 class="font-serif text-2xl">1. Scan de QR-code</h2>
                            <p class="mt-2 text-ink-soft">Open uw authenticator-app, kies "account toevoegen" en scan deze code.</p>
                            <p class="mt-4 text-sm text-ink-muted">Scannen lukt niet? Geef dan deze sleutel manueel in:</p>
                            <p class="mt-1 break-all font-mono text-sm tracking-wider text-ink">{{ trim(chunk_split($secret, 4, ' ')) }}</p>
                        </div>
                    </li>
                    <li>
                        <h2 class="font-serif text-2xl">2. Bevestig met een code</h2>
                        <form method="POST" action="{{ route('two-factor.store') }}" class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end">
                            @csrf
                            <div class="sm:w-56">
                                <label for="code" class="field-label">Code uit de app</label>
                                <input type="text" name="code" id="code" required inputmode="numeric" pattern="[0-9 ]*" maxlength="7"
                                       autocomplete="one-time-code" class="field tracking-[0.4em]">
                            </div>
                            <button type="submit" class="btn-primary">Aanzetten</button>
                        </form>
                        @error('code')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </li>
                </ol>
            </div>
        @endif

        <p class="mt-8 text-center">
            <a href="{{ route('profile.edit') }}" class="link-gold">← Terug naar mijn profiel</a>
        </p>
    </div>
@endsection
