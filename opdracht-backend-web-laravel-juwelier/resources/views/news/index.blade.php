@extends('layouts.app')

@section('title', 'Nieuws - Juwelier Hendrickx')
@section('meta_description', 'Nieuws van Juwelier Hendrickx in Vilvoorde: nieuwe collecties, acties en verhalen uit ons atelier.')

@section('content')
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <header class="mb-14 text-center">
            <p class="eyebrow">Uit de winkel</p>
            <h1 class="page-title mt-3">Nieuws</h1>
            <div class="ornament mt-5"><span class="text-[0.6rem]">◆</span></div>
        </header>

        <div class="grid grid-cols-1 gap-x-10 gap-y-16 md:grid-cols-2 lg:grid-cols-3">
            @foreach($newsItems as $news)
                <a href="{{ route('news.show', $news) }}" class="jewel-card group">
                    <div class="jewel-card__frame !aspect-[3/2]">
                        @if($news->image && file_exists(public_path('storage/' . $news->image)))
                            <img loading="lazy" decoding="async" src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}">
                        @else
                            <x-jewel-placeholder icon="news" />
                        @endif
                    </div>
                    <p class="mt-5 text-[0.65rem] uppercase tracking-[0.25em] text-ink-muted">
                        <span class="text-gold-600">{{ $news->publication_date->locale('nl')->translatedFormat('j F Y') }}</span>
                        <span class="mx-2">·</span>
                        {{ $news->user->name }}
                    </p>
                    <h2 class="mt-2 font-serif text-2xl leading-snug transition group-hover:text-gold-700">{{ $news->title }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink-soft">{{ Str::limit($news->content, 150) }}</p>
                    <span class="link-gold mt-5 inline-block">Lees meer</span>
                </a>
            @endforeach
        </div>

        <div class="mt-16">
            {{ $newsItems->links() }}
        </div>
    </div>
@endsection
