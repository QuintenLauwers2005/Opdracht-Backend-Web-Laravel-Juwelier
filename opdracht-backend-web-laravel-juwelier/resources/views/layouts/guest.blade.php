<!DOCTYPE html>
<html lang="nl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="robots" content="noindex">

        <title>Juwelier Hendrickx</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,400i,500,500i,600|jost:300,400,500&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="flex min-h-screen flex-col items-center justify-center bg-ivory px-4 py-12">
            <a href="/" class="flex flex-col items-center leading-none">
                <span class="font-serif text-4xl tracking-wide text-ink">Hendrickx</span>
                <span class="mt-2 text-[0.6rem] uppercase tracking-[0.45em] text-gold-600">Juwelier · 1973</span>
            </a>

            <div class="ornament mt-6"><span class="text-[0.6rem]">◆</span></div>

            <div class="panel mt-8 w-full p-8 sm:max-w-md sm:p-10">
                {{ $slot }}
            </div>

            <a href="/" class="mt-8 text-[0.68rem] uppercase tracking-[0.22em] text-ink-muted hover:text-gold-700">← Terug naar de winkel</a>
        </div>
    </body>
</html>
