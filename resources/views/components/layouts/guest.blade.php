@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title.' — '.$storeSettings['store_name'] : $storeSettings['store_name'] }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-sand-50 font-sans text-stone-800">
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <aside class="relative hidden overflow-hidden bg-brand-950 lg:block">
            <img src="{{ asset('images/hero/hero.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-55">
            <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/60 to-brand-950/20"></div>

            <div class="relative flex h-full flex-col justify-between p-12">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-sand-100 font-display text-xl font-semibold text-brand-950">E</span>
                    <span class="text-lg font-semibold tracking-tight text-white">E-<span class="font-normal text-sand-300">Commerce</span></span>
                </a>

                <div class="max-w-md">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-300">Depuis Lomé</p>
                    <blockquote class="mt-4 font-display text-4xl font-medium leading-[1.15] text-white">
                        « Le beau, l’utile, l’essentiel. »
                    </blockquote>
                    <p class="mt-5 max-w-sm text-sm leading-relaxed text-sand-200/70">
                        Des pièces choisies pour durer, des matières nobles et un service attentionné. Bienvenue chez E-Commerce.
                    </p>
                </div>

                <div class="flex items-center gap-8 text-white/80">
                    <div>
                        <p class="font-display text-2xl font-semibold text-white">18</p>
                        <p class="mt-1 text-[11px] uppercase tracking-[0.18em] text-sand-200/50">Pièces signature</p>
                    </div>
                    <div class="h-10 w-px bg-white/15"></div>
                    <div>
                        <p class="font-display text-2xl font-semibold text-white">4,9/5</p>
                        <p class="mt-1 text-[11px] uppercase tracking-[0.18em] text-sand-200/50">Satisfaction client</p>
                    </div>
                    <div class="h-10 w-px bg-white/15"></div>
                    <div>
                        <p class="font-display text-2xl font-semibold text-white">30 j</p>
                        <p class="mt-1 text-[11px] uppercase tracking-[0.18em] text-sand-200/50">Retours offerts</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex items-center justify-center px-5 py-12 sm:px-10">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-10 flex items-center gap-2.5 lg:hidden">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-brand-950 font-display text-xl font-semibold text-sand-100">E</span>
                    <span class="text-lg font-semibold tracking-tight text-stone-900">E-<span class="font-normal text-stone-500">Commerce</span></span>
                </a>

                {{ $slot }}

                <p class="mt-10 text-center text-xs text-stone-400">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 transition hover:text-brand-800">
                        <x-icon name="arrow-left" size="size-3.5" />
                        Retour à la boutique
                    </a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>
