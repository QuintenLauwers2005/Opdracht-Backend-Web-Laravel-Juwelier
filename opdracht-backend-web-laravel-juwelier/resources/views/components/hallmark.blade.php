{{-- Keurmerk-zegel: draaiende ring met tekst rond een gouden "H" monogram --}}
@props(['static' => false])

<div {{ $attributes->merge(['class' => 'hallmark']) }} aria-hidden="true">
    <div class="hallmark__glow"></div>

    {{-- Draaiende ring met tekst --}}
    <svg class="{{ $static ? '' : 'hallmark__ring' }} absolute inset-0 h-full w-full" viewBox="0 0 400 400">
        <defs>
            <path id="hallmark-circle" d="M200,200 m-158,0 a158,158 0 1,1 316,0 a158,158 0 1,1 -316,0" />
        </defs>
        <circle cx="200" cy="200" r="190" fill="none" stroke="#A9874E" stroke-opacity=".55" stroke-width="1" />
        <circle cx="200" cy="200" r="184" fill="none" stroke="#A9874E" stroke-opacity=".25" stroke-width="1" />
        <circle cx="200" cy="200" r="132" fill="none" stroke="#A9874E" stroke-opacity=".55" stroke-width="1" />
        <text fill="#D9C08A" font-family="Jost, sans-serif" font-size="15" font-weight="400" letter-spacing="7.4">
            <textPath href="#hallmark-circle">JUWELIER HENDRICKX ◆ VILVOORDE ◆ SINDS 1973 ◆ GOUD &amp; DIAMANT ◆</textPath>
        </text>
    </svg>

    {{-- Stilstaand monogram met lichtglans --}}
    <svg class="absolute inset-0 h-full w-full" viewBox="0 0 400 400">
        <defs>
            <linearGradient id="hallmark-gold" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#E9D6A6" />
                <stop offset=".45" stop-color="#B8955A" />
                <stop offset=".7" stop-color="#8F703D" />
                <stop offset="1" stop-color="#D9C08A" />
            </linearGradient>
            <linearGradient id="hallmark-shine" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0" stop-color="#fff" stop-opacity="0" />
                <stop offset=".5" stop-color="#FFF6DE" stop-opacity=".85" />
                <stop offset="1" stop-color="#fff" stop-opacity="0" />
            </linearGradient>
            <clipPath id="hallmark-letter">
                <text x="200" y="252" text-anchor="middle" font-family="'Cormorant Garamond', serif" font-size="150" font-weight="500">H</text>
            </clipPath>
        </defs>

        {{-- ruitjes op de binnenring --}}
        <g fill="#A9874E">
            <path d="M200 62 l4 6 -4 6 -4 -6z" />
            <path d="M200 326 l4 6 -4 6 -4 -6z" />
        </g>

        <text x="200" y="252" text-anchor="middle" font-family="'Cormorant Garamond', serif" font-size="150" font-weight="500" fill="url(#hallmark-gold)">H</text>

        <g clip-path="url(#hallmark-letter)">
            <rect class="{{ $static ? 'hidden' : 'hallmark__sheen' }}" x="0" y="100" width="70" height="180" fill="url(#hallmark-shine)" />
        </g>

        <text x="200" y="290" text-anchor="middle" fill="#A9874E" font-family="Jost, sans-serif" font-size="11" letter-spacing="5">MCMLXXIII</text>
    </svg>
</div>
