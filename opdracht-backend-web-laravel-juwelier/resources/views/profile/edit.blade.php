@extends('layouts.app')

@section('title', 'Profiel Bewerken - Juwelier Hendrickx')
@section('noindex', true)

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="mb-12 text-center">
            <p class="eyebrow">Mijn account</p>
            <h1 class="page-title mt-3">Profiel bewerken</h1>
        </header>

        <div class="panel mb-8 p-8 sm:p-10">
            <h2 class="mb-8 font-serif text-3xl">Persoonlijke Informatie</h2>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="username" class="field-label">Gebruikersnaam</label>
                    <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}"
                           class="field">
                    <p class="mt-2 text-xs text-ink-muted">Dit is de naam die anderen op je profiel zien</p>
                </div>

                <div class="mb-6">
                    <label for="birthday" class="field-label">Verjaardag</label>
                    <input type="date" name="birthday" id="birthday" value="{{ old('birthday', $user->birthday?->format('Y-m-d')) }}"
                           class="field">
                    <input type="hidden" name="show_birthday" value="0">
                    <label class="mt-3 inline-flex items-center gap-2 text-sm text-ink-soft">
                        <input type="checkbox" name="show_birthday" value="1" class="rounded-none border-line text-gold-600 focus:ring-gold-500"
                               @checked(old('show_birthday', $user->show_birthday))>
                        Toon mijn verjaardag aan andere leden
                    </label>
                    <p class="mt-1 text-xs text-ink-muted">Staat dit uit, dan zien enkel u en de beheerders uw verjaardag.</p>
                </div>

                <div class="mb-6">
                    <label for="about_me" class="field-label">Over mij</label>
                    <textarea name="about_me" id="about_me" rows="4"
                              class="field">{{ old('about_me', $user->about_me) }}</textarea>
                    <p class="mt-2 text-xs text-ink-muted">Maximaal 500 karakters</p>
                </div>

                <div class="mb-6">
                    <label for="profile_photo" class="field-label">Profielfoto</label>

                    @if($user->profile_photo)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Huidige profielfoto" class="h-32 w-32 rounded-full object-cover ring-1 ring-gold-400">
                            <p class="mt-2 text-xs text-ink-muted">Huidige foto</p>
                        </div>
                    @endif

                    <input type="file" name="profile_photo" id="profile_photo" accept="image/jpeg,image/png,image/webp"
                           class="field">
                    <p class="mt-2 text-xs text-ink-muted">JPG, PNG of WEBP, max. 2 MB. Verborgen gegevens zoals GPS-locatie worden automatisch verwijderd.</p>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="btn-primary">
                        Profiel Opslaan
                    </button>
                    <a href="{{ route('profile.show', $user) }}" class="btn-outline">
                        Annuleren
                    </a>
                </div>
            </form>
        </div>

        <!-- NIEUW: Wachtwoord wijzigen sectie -->
        <div class="panel p-8 sm:p-10">
            <h2 class="mb-8 font-serif text-3xl">Wachtwoord Wijzigen</h2>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="current_password" class="field-label">Huidig Wachtwoord *</label>
                    <input type="password" name="current_password" id="current_password"
                           class="field">
                    @error('current_password')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password" class="field-label">Nieuw Wachtwoord *</label>
                    <input type="password" name="password" id="password"
                           class="field">
                    <p class="mt-2 text-xs text-ink-muted">
                        {{ app()->isProduction() ? 'Minstens 10 tekens, met hoofdletters, kleine letters en cijfers' : 'Minstens 8 tekens' }}
                    </p>
                    @error('password')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="field-label">Bevestig Nieuw Wachtwoord *</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="field">
                    @error('password_confirmation')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary">
                    Wachtwoord Wijzigen
                </button>
            </form>
        </div>

        {{-- Tweestapsverificatie --}}
        <div class="panel mt-8 p-8 sm:p-10">
            <h2 class="font-serif text-3xl">Tweestapsverificatie</h2>
            <p class="mt-4 text-ink-soft">
                @if($user->hasTwoFactorEnabled())
                    <span class="font-medium text-forest">Staat aan.</span> Bij het inloggen vragen we naast uw wachtwoord ook een code uit uw authenticator-app.
                @else
                    Staat uit. Met een authenticator-app op uw telefoon kan niemand inloggen met enkel uw wachtwoord.
                @endif
            </p>
            <a href="{{ route('two-factor.show') }}" class="btn-outline mt-6">
                {{ $user->hasTwoFactorEnabled() ? 'Beheren' : 'Instellen' }}
            </a>
        </div>

        {{-- Account verwijderen (GDPR: recht op wissing) --}}
        <div class="panel mt-8 border-red-900/20 p-8 sm:p-10">
            <h2 class="font-serif text-3xl">Account verwijderen</h2>
            <p class="mt-4 text-ink-soft">
                Uw account, profielfoto en reacties worden definitief verwijderd. Dit kan niet ongedaan gemaakt worden.
            </p>

            <form action="{{ route('profile.destroy') }}" method="POST" class="mt-6"
                  data-confirm="Weet u zeker dat u uw account definitief wilt verwijderen?">
                @csrf
                @method('DELETE')

                <label for="delete_password" class="field-label">Bevestig met uw wachtwoord</label>
                <input type="password" name="password" id="delete_password" required autocomplete="current-password" class="field">
                @error('password', 'userDeletion')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror

                <button type="submit" class="mt-6 inline-flex items-center border border-red-900 px-6 py-3 text-xs uppercase tracking-[0.2em] text-red-900 transition hover:bg-red-900 hover:text-ivory">
                    Account verwijderen
                </button>
            </form>
        </div>
    </div>
@endsection
