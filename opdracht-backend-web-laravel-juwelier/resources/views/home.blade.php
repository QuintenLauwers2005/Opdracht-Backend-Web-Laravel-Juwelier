@extends('layouts.app')

@section('title', 'Home - Juwelier Hendrickx')
@section('meta_description', 'Juwelier Hendrickx in Vilvoorde: familiezaak sinds 1973, gespecialiseerd in goud en diamant. Ontdek onze ringen, kettingen, oorbellen en horloges.')

@push('head')
    @include('partials.store-jsonld')
@endpush

@section('content')
    {{-- HERO met keurmerk-zegel --}}
    <section class="relative -mt-12 overflow-hidden bg-forest-deep text-ivory md:-mt-16">
        {{-- dun dubbel kader, zoals de binnenkant van een juwelenkistje --}}
        <div class="pointer-events-none absolute inset-4 border border-gold-500/25 md:inset-6"></div>
        <div class="pointer-events-none absolute inset-[22px] border border-gold-500/10 md:inset-[30px]"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-8 py-20 sm:px-12 md:grid-cols-[1.1fr_1fr] md:py-28 lg:px-16">
            <div>
                <p class="eyebrow reveal !text-gold-300">Juwelier in Vilvoorde · sinds 1973</p>
                <h1 class="reveal reveal-delay-1 mt-6 font-serif text-5xl font-normal leading-[1.05] !text-ivory md:text-6xl lg:text-7xl">
                    Tijdloze juwelen,<br>
                    <em class="text-gold-300">met zorg gekozen.</em>
                </h1>
                <p class="reveal reveal-delay-2 mt-8 max-w-md text-lg font-light leading-relaxed text-ivory/70">
                    Al meer dan vijftig jaar helpen we u het juiste stuk te vinden: een verlovingsring, een erfstuk in wording, of gewoon iets moois.
                </p>
                <div class="reveal reveal-delay-3 mt-10 flex flex-wrap gap-4">
                    <a href="{{ route('jewelry.index') }}" class="btn-gold">Bekijk de collectie</a>
                    <a href="{{ route('contact.create') }}" class="btn-outline-light">Maak een afspraak</a>
                </div>
            </div>

            <div class="reveal reveal-delay-2 flex justify-center md:justify-end">
                <x-hallmark />
            </div>
        </div>
    </section>

    {{-- Kernwaarden --}}
    <section class="border-b border-line">
        <div class="mx-auto grid max-w-7xl grid-cols-1 divide-y divide-line px-4 sm:px-6 md:grid-cols-3 md:divide-x md:divide-y-0 lg:px-8">
            @foreach([
                ['Goud & diamant', 'Gecertificeerde stenen en edelmetaal van blijvende kwaliteit.'],
                ['Persoonlijk advies', 'Rustig kiezen, met iemand die het vak kent.'],
                ['Herstelling & onderhoud', 'Uw juwelen blijven ook na aankoop in goede handen.'],
            ] as [$title, $text])
                <div class="px-6 py-10 text-center">
                    <h3 class="font-serif text-2xl">{{ $title }}</h3>
                    <p class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Uitgelichte juwelen --}}
        <section class="pt-24">
            <div class="mb-14 text-center">
                <p class="eyebrow">De collectie</p>
                <h2 class="page-title mt-3">Uitgelichte juwelen</h2>
                <div class="ornament mt-5"><span class="text-[0.6rem]">◆</span></div>
            </div>

            <div class="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($featuredProducts as $product)
                    <a href="{{ route('jewelry.show', $product) }}" class="jewel-card group">
                        <div class="jewel-card__frame">
                            @if($product->image && file_exists(public_path('storage/' . $product->image)))
                                <img loading="lazy" decoding="async" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <x-jewel-placeholder />
                            @endif
                        </div>
                        <div class="mt-5 text-center">
                            <p class="text-[0.65rem] uppercase tracking-[0.25em] text-ink-muted">{{ $product->category->name }}</p>
                            <h3 class="mt-1.5 font-serif text-xl transition group-hover:text-gold-700">{{ $product->name }}</h3>
                            <p class="mt-1 text-sm text-ink-soft">€ {{ number_format($product->price, 2, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-14 text-center">
                <a href="{{ route('jewelry.index') }}" class="btn-outline">Volledige collectie</a>
            </div>
        </section>
    </div>

    {{-- Erfgoed-band --}}
    <section class="mt-28 border-y border-line bg-paper">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-6 py-20 md:grid-cols-[auto_1fr] md:gap-20">
            <p class="foil text-center font-serif text-8xl leading-none md:text-[10rem]">1973</p>
            <div>
                <p class="eyebrow">Ons verhaal</p>
                <p class="mt-4 font-serif text-2xl leading-snug text-ink md:text-3xl">
                    “Een juweel draagt u niet één seizoen, maar een leven lang. Daarom verkopen we enkel wat we zelf met trots zouden doorgeven.”
                </p>
                <p class="mt-6 text-sm uppercase tracking-[0.2em] text-ink-muted">Familie Hendrickx</p>
            </div>
        </div>
    </section>

    {{-- Laatste nieuws --}}
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <section class="pt-24">
            <div class="mb-12 flex flex-col items-start justify-between gap-4 border-b border-line pb-6 sm:flex-row sm:items-end">
                <div>
                    <p class="eyebrow">Uit de winkel</p>
                    <h2 class="page-title mt-3">Laatste nieuws</h2>
                </div>
                <a href="{{ route('news.index') }}" class="link-gold">Al het nieuws</a>
            </div>

            <div class="grid grid-cols-1 gap-10 md:grid-cols-3">
                @foreach($latestNews as $news)
                    <a href="{{ route('news.show', $news) }}" class="jewel-card group">
                        <div class="jewel-card__frame !aspect-[3/2]">
                            @if($news->image && file_exists(public_path('storage/' . $news->image)))
                                <img loading="lazy" decoding="async" src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}">
                            @else
                                <x-jewel-placeholder icon="news" />
                            @endif
                        </div>
                        <p class="mt-5 text-[0.65rem] uppercase tracking-[0.25em] text-gold-600">{{ $news->publication_date->locale('nl')->translatedFormat('j F Y') }}</p>
                        <h3 class="mt-2 font-serif text-2xl leading-snug transition group-hover:text-gold-700">{{ $news->title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ Str::limit($news->content, 110) }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@endsection
