@extends('layouts.app')

@section('title', 'Juwelen Collectie - Juwelier Hendrickx')
@section('meta_description', 'De collectie van Juwelier Hendrickx: ringen, kettingen, armbanden, oorbellen en horloges in goud en diamant. Kom ze bekijken in onze winkel in Vilvoorde.')

@section('content')
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <header class="mb-12 text-center">
            <p class="eyebrow">Juwelier Hendrickx</p>
            <h1 class="page-title mt-3">Onze collectie</h1>
            <div class="ornament mt-5"><span class="text-[0.6rem]">◆</span></div>
        </header>

        {{-- Filter op categorie --}}
        <form method="GET" action="{{ route('jewelry.index') }}" class="mb-14 flex flex-col items-center justify-center gap-4 border-y border-line py-5 sm:flex-row sm:gap-6">
            <label for="category" class="text-[0.7rem] uppercase tracking-[0.22em] text-ink-soft">Categorie</label>
            <select name="category" id="category" data-autosubmit
                    class="min-w-[14rem] border-0 border-b border-ink/20 bg-transparent py-1.5 pl-0 pr-8 font-serif text-lg text-ink focus:border-gold-500 focus:ring-0">
                <option value="">Alle categorieën</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <noscript><button type="submit" class="btn-outline !py-2">Filter</button></noscript>
        </form>

        {{-- Producten --}}
        <div class="mb-16 grid grid-cols-1 gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($products as $product)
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
                        <p class="mx-auto mt-2 max-w-[16rem] text-sm leading-relaxed text-ink-soft">{{ Str::limit($product->description, 70) }}</p>
                        <p class="mt-3 text-sm tracking-wide text-ink">€ {{ number_format($product->price, 2, ',', '.') }}</p>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-16 text-center">
                    <p class="font-serif text-2xl italic text-ink-soft">Geen juwelen gevonden in deze categorie.</p>
                    <a href="{{ route('jewelry.index') }}" class="link-gold mt-6 inline-block">Toon alles</a>
                </div>
            @endforelse
        </div>

        <div>
            {{ $products->links() }}
        </div>
    </div>
@endsection
