{{-- Fijne lijntekening als plaatsvervanger wanneer er geen foto is --}}
@props(['icon' => 'ring'])

<div {{ $attributes->merge(['class' => 'flex h-full w-full items-center justify-center bg-gradient-to-b from-paper to-gold-50']) }}>
    <svg class="h-1/3 max-h-28 w-auto text-gold-400" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="0.9" aria-hidden="true">
        @if($icon === 'news')
            <rect x="14" y="12" width="36" height="40" />
            <path d="M20 22h24M20 28h24M20 34h16M20 40h20" />
        @else
            {{-- ring met diamant --}}
            <path d="M25 10h14l5 6-12 12-12-12z" />
            <path d="M20 16h24M28 10l-2 6 6 12 6-12-2-6" />
            <circle cx="32" cy="44" r="13" />
            <circle cx="32" cy="44" r="10.5" />
        @endif
    </svg>
</div>
