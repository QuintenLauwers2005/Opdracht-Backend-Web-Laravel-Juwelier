<!DOCTYPE html>
<html lang="nl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title','Juwelier Hendrickx')</title>

        {{-- Zoekmachines en delen op sociale media --}}
        <meta name="description" content="@yield('meta_description', 'Juwelier Hendrickx in Vilvoorde: familiezaak sinds 1973, gespecialiseerd in goud en diamant. Ringen, kettingen, oorbellen en horloges, met de hand gekozen.')">
        @hasSection('noindex')
            <meta name="robots" content="noindex">
        @endif
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Juwelier Hendrickx">
        <meta property="og:locale" content="nl_BE">
        <meta property="og:title" content="@yield('title', 'Juwelier Hendrickx')">
        <meta property="og:description" content="@yield('meta_description', 'Familiezaak sinds 1973, gespecialiseerd in goud en diamant.')">
        <meta property="og:url" content="{{ url()->current() }}">
        @hasSection('og_image')
            <meta property="og:image" content="@yield('og_image')">
        @endif
        @stack('head')

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,400i,500,500i,600|jost:300,400,500&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col">
        @php
            $navItems = [
                ['route' => 'home',           'label' => 'Home',    'active' => 'home'],
                ['route' => 'jewelry.index',  'label' => 'Juwelen', 'active' => 'jewelry.*'],
                ['route' => 'news.index',     'label' => 'Nieuws',  'active' => 'news.*'],
                ['route' => 'faq.index',      'label' => 'FAQ',     'active' => 'faq.*'],
                ['route' => 'contact.create', 'label' => 'Contact', 'active' => 'contact.*'],
            ];
        @endphp

        {{-- Bovenbalk --}}
        <div class="bg-forest text-ivory/70">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2 text-[0.65rem] uppercase tracking-[0.22em] sm:px-6 lg:px-8">
                <span>Familiezaak sinds 1973</span>
                <span class="hidden sm:inline">{{ $store['street'] }} · {{ $store['city'] }}</span>
            </div>
        </div>

        {{-- Navigatie --}}
        <header x-data="{ open: false }" class="border-b border-line bg-ivory/95 backdrop-blur">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-20 items-center justify-between">
                    {{-- Woordmerk --}}
                    <a href="{{ route('home') }}" class="group flex flex-col leading-none">
                        <span class="font-serif text-[1.7rem] tracking-wide text-ink">Hendrickx</span>
                        <span class="mt-1 text-[0.58rem] uppercase tracking-[0.45em] text-gold-600">Juwelier · 1973</span>
                    </a>

                    <nav class="hidden items-center gap-9 md:flex">
                        @foreach($navItems as $item)
                            <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>

                    <div class="hidden items-center gap-6 md:flex">
                        @auth
                            @if(auth()->user()->is_admin ?? false)
                                <a href="{{ route('admin.dashboard') }}" class="nav-link">Beheer</a>
                            @endif
                            <a href="{{ route('profile.show', auth()->user()) }}" class="nav-link">
                                {{ auth()->user()->name ?? 'Gebruiker' }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="nav-link">Uitloggen</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="nav-link">Inloggen</a>
                            <a href="{{ route('register') }}" class="btn-outline !px-5 !py-2.5">Registreren</a>
                        @endauth
                    </div>

                    {{-- Mobiel menu-knop --}}
                    <button @click="open = !open" class="p-2 text-ink md:hidden" aria-label="Menu">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                            <path x-show="!open" d="M4 7h16M4 12h16M4 17h16" />
                            <path x-show="open" x-cloak d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobiel menu --}}
            <div x-show="open" x-cloak x-transition.opacity class="border-t border-line md:hidden">
                <div class="space-y-1 px-4 py-4">
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}" class="block py-2 text-sm uppercase tracking-[0.2em] {{ request()->routeIs($item['active']) ? 'text-gold-700' : 'text-ink-soft' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <div class="mt-3 border-t border-line pt-3">
                        @auth
                            @if(auth()->user()->is_admin ?? false)
                                <a href="{{ route('admin.dashboard') }}" class="block py-2 text-sm uppercase tracking-[0.2em] text-ink-soft">Beheer</a>
                            @endif
                            <a href="{{ route('profile.show', auth()->user()) }}" class="block py-2 text-sm uppercase tracking-[0.2em] text-ink-soft">Mijn profiel</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block py-2 text-sm uppercase tracking-[0.2em] text-ink-soft">Uitloggen</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="block py-2 text-sm uppercase tracking-[0.2em] text-ink-soft">Inloggen</a>
                            <a href="{{ route('register') }}" class="block py-2 text-sm uppercase tracking-[0.2em] text-ink-soft">Registreren</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        @if(session('success'))
            <div class="mx-auto mt-6 w-full max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="border-l-2 border-gold-500 bg-paper px-5 py-3 text-sm text-ink">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mx-auto mt-6 w-full max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="border-l-2 border-red-800 bg-red-50/60 px-5 py-3 text-sm text-red-900">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mx-auto mt-6 w-full max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="border-l-2 border-red-800 bg-red-50/60 px-5 py-3 text-sm text-red-900">
                    <ul class="space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <main class="flex-1 py-12 md:py-16">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="mt-16 bg-forest text-ivory/75">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-12 md:grid-cols-4">
                    <div class="md:col-span-2">
                        <p class="font-serif text-3xl text-ivory">Hendrickx</p>
                        <p class="mt-1 text-[0.6rem] uppercase tracking-[0.45em] text-gold-300">Juwelier · 1973</p>
                        <p class="mt-6 max-w-sm font-serif text-lg italic leading-relaxed text-ivory/70">
                            Gespecialiseerd in goud &amp; diamant. Al meer dan vijftig jaar kiezen we elk stuk met de hand en werken we het met zorg af.
                        </p>
                    </div>
                    <div>
                        <h3 class="mb-5 font-sans text-[0.68rem] font-medium uppercase tracking-[0.25em] text-gold-300">Bezoek ons</h3>
                        <p>{{ $store['street'] }}</p>
                        <p>{{ $store['postal_code'] }} {{ $store['city'] }}</p>
                        <p class="mt-3"><a href="tel:{{ preg_replace('/\D/', '', $store['phone']) }}" class="hover:text-ivory">Tel. {{ $store['phone'] }}</a></p>
                        <p><a href="mailto:{{ $store['email'] }}" class="hover:text-ivory">{{ $store['email'] }}</a></p>
                    </div>
                    <div>
                        <h3 class="mb-5 font-sans text-[0.68rem] font-medium uppercase tracking-[0.25em] text-gold-300">Openingsuren</h3>
                        <dl class="space-y-1">
                            @foreach($store['hours'] as $row)
                                <div class="flex justify-between gap-4"><dt>{{ $row['label'] }}</dt><dd>{{ $row['time'] }}</dd></div>
                            @endforeach
                        </dl>
                    </div>
                </div>
                <div class="mt-14 flex flex-col items-center justify-between gap-3 border-t border-ivory/10 pt-8 text-xs text-ivory/50 sm:flex-row">
                    <p>
                        &copy; {{ date('Y') }} {{ $store['legal_name'] }}@if($store['vat']) · BTW {{ $store['vat'] }}@endif
                        · <a href="{{ route('privacy') }}" class="underline-offset-4 hover:text-ivory hover:underline">Privacyverklaring</a>
                    </p>
                    <p class="uppercase tracking-[0.3em]">Est. 1973</p>
                </div>
            </div>
        </footer>
    </body>
</html>
