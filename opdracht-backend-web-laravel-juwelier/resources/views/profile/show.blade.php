@extends('layouts.app')

@section('title', ($user->username ?? $user->name) . ' - Profiel')
@section('noindex', true)

@section('content')
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="panel overflow-hidden">
            {{-- Donkergroene band met dun gouden kader --}}
            <div class="relative h-32 bg-forest">
                <div class="absolute inset-3 border border-gold-500/25"></div>
            </div>

            <div class="px-8 pb-10 text-center sm:px-12">
                <!-- Profielfoto -->
                <div class="relative -mt-16 mb-6 flex justify-center">
                    <div class="flex h-32 w-32 items-center justify-center overflow-hidden rounded-full border-4 border-paper bg-gold-50 ring-1 ring-gold-400">
                        @if($user->profile_photo)
                            <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            <span class="font-serif text-5xl text-gold-600">{{ Str::upper(Str::substr($user->username ?? $user->name, 0, 1)) }}</span>
                        @endif
                    </div>
                </div>

                <!-- Gebruikersinfo -->
                <h1 class="font-serif text-4xl font-normal">{{ $user->username ?? $user->name }}</h1>
                @if($user->username && $user->name !== $user->username)
                    <p class="mt-1 text-ink-soft">{{ $user->name }}</p>
                @endif

                @if($user->is_admin)
                    <span class="mt-3 inline-block border border-gold-500 px-3 py-0.5 text-[0.62rem] uppercase tracking-[0.25em] text-gold-700">
                        Beheerder
                    </span>
                @endif

                <!-- Profielgegevens -->
                @php($showBirthday = $user->birthdayVisibleTo(auth()->user()))
                <dl class="mx-auto mt-10 grid max-w-md grid-cols-1 gap-6 border-y border-line py-6 sm:grid-cols-2">
                    @if($showBirthday)
                        <div>
                            <dt class="text-[0.65rem] uppercase tracking-[0.22em] text-ink-muted">Verjaardag</dt>
                            <dd class="mt-1 font-serif text-lg">{{ $user->birthday->locale('nl')->translatedFormat('j F Y') }}</dd>
                        </div>
                    @endif
                    <div class="{{ $showBirthday ? '' : 'sm:col-span-2' }}">
                        <dt class="text-[0.65rem] uppercase tracking-[0.22em] text-ink-muted">Lid sinds</dt>
                        <dd class="mt-1 font-serif text-lg">{{ $user->created_at->locale('nl')->translatedFormat('j F Y') }}</dd>
                    </div>
                </dl>

                <!-- Over mij -->
                @if($user->about_me)
                    <div class="mt-10">
                        <h3 class="text-[0.65rem] font-sans uppercase tracking-[0.22em] !text-ink-muted">Over mij</h3>
                        <p class="mx-auto mt-3 max-w-lg font-serif text-xl italic leading-relaxed text-ink-soft">“{{ $user->about_me }}”</p>
                    </div>
                @endif

                <!-- Bewerken (alleen voor eigen profiel) -->
                @auth
                    @if(auth()->id() === $user->id)
                        <a href="{{ route('profile.edit') }}" class="btn-outline mt-10">Profiel bewerken</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
@endsection
