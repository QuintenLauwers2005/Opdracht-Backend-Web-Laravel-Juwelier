@extends('layouts.app')

@section('title', 'Profiel Bewerken - Juwelier Hendrickx')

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

                    <input type="file" name="profile_photo" id="profile_photo" accept="image/*"
                           class="field">
                    <p class="mt-2 text-xs text-ink-muted">JPG, PNG of GIF. Max 2MB</p>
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
                    <p class="mt-2 text-xs text-ink-muted">Minimaal 8 karakters</p>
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
    </div>
@endsection
