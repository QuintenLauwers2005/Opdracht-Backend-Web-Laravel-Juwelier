<x-guest-layout>
    <div x-data="{ recovery: {{ $errors->has('recovery_code') ? 'true' : 'false' }} }">
        <h1 class="font-serif text-3xl text-ink">Tweestapsverificatie</h1>

        <p class="mt-3 text-sm leading-relaxed text-ink-soft" x-show="!recovery">
            Open uw authenticator-app en geef de code van 6 cijfers in.
        </p>
        <p class="mt-3 text-sm leading-relaxed text-ink-soft" x-show="recovery" x-cloak>
            Geen toegang tot uw telefoon? Gebruik dan een van uw herstelcodes. Elke code werkt één keer.
        </p>

        <form method="POST" action="{{ route('two-factor.challenge') }}" class="mt-6">
            @csrf

            <div x-show="!recovery">
                <x-input-label for="code" value="Code" />
                <x-text-input id="code" class="mt-1 block w-full tracking-[0.4em]" type="text" name="code"
                              inputmode="numeric" pattern="[0-9 ]*" maxlength="7" autocomplete="one-time-code" autofocus
                              x-bind:disabled="recovery" />
                <x-input-error :messages="$errors->get('code')" class="mt-2" />
            </div>

            <div x-show="recovery" x-cloak>
                <x-input-label for="recovery_code" value="Herstelcode" />
                <x-text-input id="recovery_code" class="mt-1 block w-full" type="text" name="recovery_code"
                              autocomplete="off" x-bind:disabled="!recovery" />
                <x-input-error :messages="$errors->get('recovery_code')" class="mt-2" />
            </div>

            <div class="mt-6 flex items-center justify-between gap-4">
                <button type="button" class="text-sm text-ink-muted underline-offset-4 hover:text-gold-700 hover:underline"
                        x-on:click="recovery = !recovery">
                    <span x-show="!recovery">Herstelcode gebruiken</span>
                    <span x-show="recovery" x-cloak>Code uit de app gebruiken</span>
                </button>

                <x-primary-button>Inloggen</x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
