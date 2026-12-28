@extends('layouts.app')

@section('title', $product->name . ' - Juwelier Hendrickx')
@section('meta_description', Str::limit(strip_tags((string) $product->description), 155))
@if($product->image)
    @section('og_image', asset('storage/' . $product->image))
@endif

@section('content')
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Kruimelpad --}}
        <nav class="mb-10 text-[0.68rem] uppercase tracking-[0.22em] text-ink-muted">
            <a href="{{ route('jewelry.index') }}" class="hover:text-gold-700">Collectie</a>
            <span class="mx-2 text-gold-500">/</span>
            <span>{{ $product->category->name }}</span>
        </nav>

        <div class="mb-24 grid grid-cols-1 gap-12 md:grid-cols-2 lg:gap-20">
            {{-- Foto --}}
            <div class="jewel-card__frame !aspect-square">
                @if($product->image && file_exists(public_path('storage/' . $product->image)))
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <x-jewel-placeholder />
                @endif
            </div>

            {{-- Details --}}
            <div class="flex flex-col justify-center">
                <p class="eyebrow">{{ $product->category->name }}</p>
                <h1 class="mt-3 font-serif text-4xl font-normal leading-tight md:text-5xl">{{ $product->name }}</h1>
                <p class="mt-5 font-serif text-3xl text-gold-700">€ {{ number_format($product->price, 2, ',', '.') }}</p>

                <div class="my-8 h-px w-16 bg-gold-400"></div>

                <p class="max-w-prose leading-relaxed text-ink-soft">{{ $product->description }}</p>

                <dl class="mt-10 grid grid-cols-2 border-y border-line py-5 text-sm">
                    <div>
                        <dt class="text-[0.65rem] uppercase tracking-[0.22em] text-ink-muted">Beschikbaarheid</dt>
                        <dd class="mt-1">
                            @if($product->stock > 0)
                                <span class="text-forest-light">Op voorraad · {{ $product->stock }} {{ $product->stock === 1 ? 'stuk' : 'stuks' }}</span>
                            @else
                                <span class="text-red-900">Uitverkocht</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[0.65rem] uppercase tracking-[0.22em] text-ink-muted">In de winkel</dt>
                        <dd class="mt-1">Leuvensestraat 3, Vilvoorde</dd>
                    </div>
                </dl>

                <div class="mt-10">
                    <a href="{{ route('contact.create') }}" class="btn-primary w-full sm:w-auto">Informeer naar dit juweel</a>
                </div>
            </div>
        </div>

        {{-- Vergelijkbare juwelen --}}
        @if($relatedProducts->count() > 0)
            <section>
                <div class="mb-12 text-center">
                    <p class="eyebrow">Misschien ook iets voor u</p>
                    <h2 class="page-title mt-3 !text-4xl">Vergelijkbare juwelen</h2>
                </div>
                <div class="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($relatedProducts as $related)
                        <a href="{{ route('jewelry.show', $related) }}" class="jewel-card group">
                            <div class="jewel-card__frame">
                                @if($related->image && file_exists(public_path('storage/' . $related->image)))
                                    <img loading="lazy" decoding="async" src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}">
                                @else
                                    <x-jewel-placeholder />
                                @endif
                            </div>
                            <div class="mt-5 text-center">
                                <h3 class="font-serif text-xl transition group-hover:text-gold-700">{{ $related->name }}</h3>
                                <p class="mt-1 text-sm text-ink-soft">€ {{ number_format($related->price, 2, ',', '.') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
