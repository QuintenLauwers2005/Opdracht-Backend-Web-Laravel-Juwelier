{{-- Eenvoudige foutpagina-layout: bewust zonder database, login of menu, --}}
{{-- zodat ze ook werkt als de rest van de site in de problemen zit. --}}
<!DOCTYPE html>
<html lang="nl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <title>@yield('title') - Juwelier Hendrickx</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,400i,500|jost:400,500&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css'])
    </head>
    <body>
        <main class="flex min-h-screen flex-col items-center justify-center px-6 text-center">
            <a href="/" class="flex flex-col items-center leading-none">
                <span class="font-serif text-3xl tracking-wide text-ink">Hendrickx</span>
                <span class="mt-2 text-[0.6rem] uppercase tracking-[0.45em] text-gold-600">Juwelier · 1973</span>
            </a>

            <p class="foil mt-16 font-serif text-8xl leading-none md:text-9xl">@yield('code')</p>
            <h1 class="mt-6 font-serif text-3xl font-normal md:text-4xl">@yield('title')</h1>
            <div class="ornament mt-5"><span class="text-[0.6rem]">◆</span></div>
            <p class="mx-auto mt-5 max-w-md leading-relaxed text-ink-soft">@yield('message')</p>

            <a href="/" class="btn-primary mt-10">Terug naar de winkel</a>
        </main>
    </body>
</html>
