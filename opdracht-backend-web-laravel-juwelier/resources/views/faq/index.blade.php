@extends('layouts.app')

@section('title', 'Veelgestelde Vragen - Juwelier Hendrickx')
@section('meta_description', 'Antwoorden op veelgestelde vragen over onze juwelen, herstellingen, garantie en betalen bij Juwelier Hendrickx in Vilvoorde.')

@section('content')
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <header class="mb-14 text-center">
            <p class="eyebrow">Goed om te weten</p>
            <h1 class="page-title mt-3">Veelgestelde vragen</h1>
            <div class="ornament mt-5"><span class="text-[0.6rem]">◆</span></div>
        </header>

        @foreach($categories as $category)
            <section class="mb-14">
                <h2 class="mb-2 text-[0.7rem] font-sans font-medium uppercase tracking-[0.28em] !text-gold-600">
                    {{ $category->name }}
                </h2>

                {{-- Uitklapbare vragen (native <details>, werkt zonder JavaScript) --}}
                <div class="divide-y divide-line border-y border-line">
                    @foreach($category->faqs as $faq)
                        <details class="group py-5">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-6 font-serif text-xl text-ink transition hover:text-gold-700 [&::-webkit-details-marker]:hidden">
                                {{ $faq->question }}
                                <span class="shrink-0 text-2xl font-light leading-none text-gold-500 transition duration-300 group-open:rotate-45">+</span>
                            </summary>
                            <p class="mt-3 pr-10 leading-relaxed text-ink-soft">
                                {{ $faq->answer }}
                            </p>
                        </details>
                    @endforeach
                </div>
            </section>
        @endforeach

        <div class="mt-20 bg-forest px-8 py-12 text-center text-ivory">
            <h3 class="font-serif text-3xl !text-ivory">Vraag niet gevonden?</h3>
            <p class="mx-auto mt-3 max-w-md text-ivory/70">Neem gerust contact met ons op of kom langs in de winkel. We helpen u graag verder.</p>
            <a href="{{ route('contact.create') }}" class="btn-gold mt-8">Contacteer ons</a>
        </div>
    </div>
@endsection
