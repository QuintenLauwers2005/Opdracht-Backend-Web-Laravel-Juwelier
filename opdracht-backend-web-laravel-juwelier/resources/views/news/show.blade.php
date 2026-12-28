{{-- Dit view-bestand toont de detailpagina van één nieuwsbericht --}}

{{-- Gebruik de basis layout 'app' --}}
@extends('layouts.app')

{{-- Stel de paginatitel in (verschijnt in browsertab) --}}
@section('title', $newsItem->title . ' - Juwelier Hendrickx')
@section('meta_description', Str::limit(strip_tags((string) $newsItem->content), 155))
@if($newsItem->image)
    @section('og_image', asset('storage/' . $newsItem->image))
@endif

{{-- Hier begint de hoofdinhoud van de pagina --}}
@section('content')
    <article class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

        {{-- SECTIE 1: NIEUWSBERICHT --}}
        <header class="mb-10 text-center">
            {{-- Metadata: datum en auteur (via relatie met User model) --}}
            <p class="text-[0.68rem] uppercase tracking-[0.25em] text-ink-muted">
                <span class="text-gold-600">{{ $newsItem->publication_date->locale('nl')->translatedFormat('j F Y') }}</span>
                <span class="mx-2">·</span>
                Door {{ $newsItem->user->name }}
            </p>
            <h1 class="mt-4 font-serif text-4xl font-normal leading-tight md:text-5xl">{{ $newsItem->title }}</h1>
            <div class="ornament mt-6"><span class="text-[0.6rem]">◆</span></div>
        </header>

        {{-- Afbeelding: alleen tonen als die bestaat EN het bestand echt op de server staat --}}
        @if($newsItem->image && file_exists(public_path('storage/' . $newsItem->image)))
            <div class="jewel-card__frame !aspect-[16/9] mb-12">
                <img src="{{ asset('storage/' . $newsItem->image) }}" alt="{{ $newsItem->title }}">
            </div>
        @endif

        {{-- Inhoud van het nieuwsbericht (whitespace-pre-line behoudt enters) --}}
        <div class="whitespace-pre-line text-lg leading-loose text-ink-soft first-letter:float-left first-letter:mr-3 first-letter:font-serif first-letter:text-7xl first-letter:leading-[0.8] first-letter:text-gold-600">{{ $newsItem->content }}</div>

        {{-- SECTIE 2: REACTIES --}}
        <section class="mt-20 border-t border-line pt-12">
            {{-- Titel met aantal reacties --}}
            <h2 class="font-serif text-3xl">
                Reacties <span class="text-gold-600">({{ $newsItem->comments->count() }})</span>
            </h2>

            {{-- Formulier alleen voor ingelogde gebruikers --}}
            @auth
                @unless(auth()->user()->hasVerifiedEmail())
                    <p class="panel mt-8 p-6 text-ink-soft">
                        Bevestig eerst uw e-mailadres om te kunnen reageren.
                        <a href="{{ route('verification.notice') }}" class="link-gold">Bevestigingsmail opnieuw versturen</a>
                    </p>
                @else
                <form action="{{ route('comments.store', $newsItem) }}" method="POST" class="panel mt-8 p-6 sm:p-8">
                    {{-- CSRF token voor beveiliging (Laravel vereist dit bij POST requests) --}}
                    @csrf

                    <label for="content" class="field-label">Plaats een reactie</label>
                    {{-- old('content') behoudt input bij validatie errors --}}
                    <textarea name="content" id="content" rows="4" required class="field resize-y">{{ old('content') }}</textarea>

                    <div class="mt-6 text-right">
                        <button type="submit" class="btn-primary">Plaats reactie</button>
                    </div>
                </form>
                @endunless
            @else
                <p class="mt-6 text-ink-soft">
                    <a href="{{ route('login') }}" class="link-gold">Log in</a>
                    <span class="ml-2">om een reactie te plaatsen.</span>
                </p>
            @endauth

            {{-- Lijst van alle reacties (via relatie in NewsItem model) --}}
            <div class="mt-10 divide-y divide-line">
                @forelse($newsItem->comments as $comment)
                    <div class="py-6">
                        <div class="flex items-baseline gap-3">
                            <span class="font-serif text-lg text-ink">{{ $comment->user->name }}</span>
                            <span class="text-xs uppercase tracking-[0.15em] text-ink-muted">{{ $comment->created_at->format('d/m/Y · H:i') }}</span>
                        </div>
                        <p class="mt-2 leading-relaxed text-ink-soft">{{ $comment->content }}</p>
                    </div>
                @empty
                    {{-- @empty wordt uitgevoerd als er GEEN reacties zijn --}}
                    <p class="py-6 font-serif text-lg italic text-ink-muted">Nog geen reacties. Wees de eerste.</p>
                @endforelse
            </div>
        </section>

        <div class="mt-16 text-center">
            <a href="{{ route('news.index') }}" class="link-gold">Terug naar het nieuws</a>
        </div>
    </article>
@endsection
