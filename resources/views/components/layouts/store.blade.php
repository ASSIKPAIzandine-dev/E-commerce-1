@props(['title' => null, 'description' => null])

@php
    $pageTitle = $title
        ? $title.' — '.$storeSettings['store_name']
        : $storeSettings['store_name'].' — '.$storeSettings['store_tagline'];
    $pageDescription = $description ?? 'E-Commerce, la boutique en ligne de l’essentiel : mode, maison, tech et accessoires sélectionnés avec soin.';
    $navLinkClass = fn (string $pattern) => request()->routeIs($pattern)
        ? 'text-brand-900'
        : 'text-stone-600 hover:text-brand-800';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $pageDescription }}">

    <title>{{ $pageTitle }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-sand-50 font-sans text-stone-800">
    <div x-data="{ mobileOpen: false }">
        <div class="bg-brand-950 text-sand-100">
            <div class="mx-auto flex h-9 max-w-7xl items-center justify-between gap-6 px-4 text-[11px] tracking-wide sm:px-6 lg:px-8">
                <p class="truncate">{{ $storeSettings['announcement'] }}</p>
                <div class="hidden items-center gap-5 text-sand-200/80 sm:flex">
                    <a href="tel:{{ str_replace(' ', '', $storeSettings['store_phone']) }}" class="transition hover:text-white">
                        {{ $storeSettings['store_phone'] }}
                    </a>
                    <a href="{{ route('pages.contact') }}" class="transition hover:text-white">Aide & contact</a>
                </div>
            </div>
        </div>

        <header class="sticky top-0 z-40 border-b border-stone-200/80 bg-sand-50/90 backdrop-blur-xl">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-20 items-center gap-4 lg:gap-8">
                    <button
                        type="button"
                        class="inline-flex size-10 items-center justify-center rounded-full border border-stone-200 bg-white text-stone-700 lg:hidden"
                        @click="mobileOpen = ! mobileOpen"
                        :aria-expanded="mobileOpen"
                        aria-label="Ouvrir le menu"
                    >
                        <x-icon name="menu" />
                    </button>

                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <span class="flex size-10 items-center justify-center rounded-xl bg-brand-950 font-display text-xl font-semibold text-sand-100">E</span>
                        <span class="text-lg font-semibold tracking-tight text-stone-900">
                            E-<span class="font-normal text-stone-500">Commerce</span>
                        </span>
                    </a>

                    <nav class="hidden items-center gap-6 text-[13px] font-medium lg:flex">
                        <a href="{{ route('shop.index') }}" class="{{ $navLinkClass('shop.*') }} transition">Boutique</a>
                        @foreach ($storeCategories->take(4) as $navCategory)
                            <a
                                href="{{ route('shop.category', $navCategory) }}"
                                class="{{ request()->routeIs('shop.category') && request()->route('category')?->is($navCategory) ? 'text-brand-900' : 'text-stone-600 hover:text-brand-800' }} transition"
                            >
                                {{ $navCategory->name }}
                            </a>
                        @endforeach
                        <a href="{{ route('pages.about') }}" class="{{ $navLinkClass('pages.about') }} transition">La maison</a>
                    </nav>

                    <div class="ml-auto flex items-center gap-1.5 sm:gap-2.5">
                        <form action="{{ route('shop.index') }}" method="GET" class="relative hidden w-56 xl:block">
                            <label for="header-search" class="sr-only">Rechercher un produit</label>
                            <x-icon name="search" size="size-4" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400" />
                            <input
                                id="header-search"
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Rechercher…"
                                class="w-full rounded-full border border-stone-200 bg-white py-2.5 pl-10 pr-4 text-sm text-stone-800 placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                            >
                        </form>

                        <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
                            <button
                                type="button"
                                class="inline-flex size-10 items-center justify-center rounded-full text-stone-600 transition hover:bg-white hover:text-brand-800"
                                @click="open = ! open"
                                aria-label="Mon compte"
                            >
                                <x-icon name="user" />
                            </button>

                            <div
                                x-show="open"
                                x-cloak
                                x-transition.origin.top.right
                                @click.outside="open = false"
                                class="absolute right-0 mt-3 w-60 overflow-hidden rounded-2xl border border-stone-200 bg-white p-2 shadow-xl"
                            >
                                @auth
                                    <div class="border-b border-stone-100 px-3 py-2.5">
                                        <p class="text-sm font-semibold text-stone-900">{{ auth()->user()->name }}</p>
                                        <p class="truncate text-xs text-stone-500">{{ auth()->user()->email }}</p>
                                    </div>
                                    <a href="{{ route('account.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm text-stone-600 transition hover:bg-sand-100 hover:text-brand-900">
                                        <x-icon name="user" size="size-4" /> Mon espace
                                    </a>
                                    <a href="{{ route('account.orders.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm text-stone-600 transition hover:bg-sand-100 hover:text-brand-900">
                                        <x-icon name="box" size="size-4" /> Mes commandes
                                    </a>
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm text-stone-600 transition hover:bg-sand-100 hover:text-brand-900">
                                            <x-icon name="chart" size="size-4" /> Administration
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-left text-sm text-stone-600 transition hover:bg-rose-50 hover:text-rose-700">
                                            <x-icon name="logout" size="size-4" /> Se déconnecter
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-sand-100 hover:text-brand-900">
                                        <x-icon name="logout" size="size-4" /> Se connecter
                                    </a>
                                    <a href="{{ route('register') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm text-stone-600 transition hover:bg-sand-100 hover:text-brand-900">
                                        <x-icon name="user" size="size-4" /> Créer un compte
                                    </a>
                                @endauth
                            </div>
                        </div>

                        <a
                            href="{{ route('cart.index') }}"
                            class="relative inline-flex size-10 items-center justify-center rounded-full text-stone-600 transition hover:bg-white hover:text-brand-800"
                            aria-label="Voir le panier"
                        >
                            <x-icon name="shopping-bag" />
                            <span
                                data-cart-count
                                @if ($cartCount === 0) hidden @endif
                                class="absolute -right-0.5 -top-0.5 flex size-5 items-center justify-center rounded-full bg-brand-800 text-[10px] font-bold text-white"
                            >
                                {{ $cartCount > 9 ? '9+' : $cartCount }}
                            </span>
                        </a>
                    </div>
                </div>
            </div>

            <div x-show="mobileOpen" x-cloak x-transition class="border-t border-stone-200 bg-sand-50 lg:hidden">
                <div class="mx-auto max-w-7xl space-y-5 px-4 py-5 sm:px-6">
                    <form action="{{ route('shop.index') }}" method="GET" class="relative">
                        <x-icon name="search" size="size-4" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400" />
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Rechercher un produit…"
                            class="w-full rounded-full border border-stone-200 bg-white py-3 pl-10 pr-4 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        >
                    </form>

                    <div class="grid gap-1">
                        <a href="{{ route('shop.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-stone-700 hover:bg-white">Toute la boutique</a>
                        @foreach ($storeCategories as $mobileCategory)
                            <a href="{{ route('shop.category', $mobileCategory) }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm text-stone-600 hover:bg-white">
                                <span>{{ $mobileCategory->name }}</span>
                                <span class="text-xs text-stone-400">{{ $mobileCategory->products_count }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-3 border-t border-stone-200 pt-4 text-sm">
                        <a href="{{ route('pages.about') }}" class="text-stone-600">La maison</a>
                        <span class="text-stone-300">·</span>
                        <a href="{{ route('pages.contact') }}" class="text-stone-600">Contact</a>
                        <span class="text-stone-300">·</span>
                        @auth
                            <a href="{{ route('account.index') }}" class="font-medium text-brand-800">Mon compte</a>
                        @else
                            <a href="{{ route('login') }}" class="font-medium text-brand-800">Se connecter</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>
    </div>

    <main>
        {{ $slot }}
    </main>

    <footer class="mt-24 bg-brand-950 text-sand-200">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 border-b border-white/10 py-14 lg:grid-cols-[1.2fr_2fr] lg:gap-20">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-300">La lettre E-Commerce</p>
                    <h2 class="mt-3 max-w-md font-display text-3xl font-medium leading-tight text-white">
                        Nouvelles pièces, histoires d’atelier et offres privées.
                    </h2>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-sand-200/70">
                        Une sélection soignée, une fois par mois. Pas de bruit, juste l’essentiel.
                    </p>
                </div>

                <div class="flex flex-col justify-center">
                    <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex flex-col gap-3 sm:flex-row">
                        @csrf
                        <label for="newsletter-email" class="sr-only">Votre adresse e-mail</label>
                        <input
                            id="newsletter-email"
                            type="email"
                            name="email"
                            required
                            placeholder="votre@email.fr"
                            class="h-12 flex-1 rounded-full border border-white/15 bg-white/5 px-5 text-sm text-white placeholder:text-sand-200/40 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-300/20"
                        >
                        <button type="submit" class="inline-flex h-12 items-center justify-center gap-2 rounded-full bg-sand-100 px-6 text-sm font-semibold text-brand-950 transition hover:bg-white">
                            S’inscrire
                            <x-icon name="arrow-right" size="size-4" />
                        </button>
                    </form>
                    <p class="mt-3 text-[11px] text-sand-200/50">En vous inscrivant, vous acceptez notre politique de confidentialité.</p>
                </div>
            </div>

            <div class="grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">
                <div>
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <span class="flex size-9 items-center justify-center rounded-xl bg-sand-100 font-display text-lg font-semibold text-brand-950">E</span>
                        <span class="text-lg font-semibold tracking-tight text-white">E-<span class="font-normal text-sand-300">Commerce</span></span>
                    </a>
                    <p class="mt-4 max-w-xs text-sm leading-relaxed text-sand-200/60">
                        Le beau, l’utile, l’essentiel. Des objets et des pièces choisis pour durer, depuis Lomé.
                    </p>
                    <div class="mt-5 flex items-center gap-2">
                        <a href="{{ $storeSettings['instagram_url'] }}" target="_blank" rel="noopener" class="flex size-9 items-center justify-center rounded-full border border-white/10 text-sand-200/70 transition hover:border-white/30 hover:text-white" aria-label="Instagram">
                            <x-icon name="instagram" size="size-4" />
                        </a>
                        <a href="{{ $storeSettings['facebook_url'] }}" target="_blank" rel="noopener" class="flex size-9 items-center justify-center rounded-full border border-white/10 text-sand-200/70 transition hover:border-white/30 hover:text-white" aria-label="Facebook">
                            <x-icon name="facebook" size="size-4" />
                        </a>
                        <a href="mailto:{{ $storeSettings['store_email'] }}" class="flex size-9 items-center justify-center rounded-full border border-white/10 text-sand-200/70 transition hover:border-white/30 hover:text-white" aria-label="E-mail">
                            <x-icon name="mail" size="size-4" />
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-sand-200/50">Boutique</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('shop.index') }}" class="text-sand-200/75 transition hover:text-white">Tous les produits</a></li>
                        @foreach ($storeCategories->take(4) as $footerCategory)
                            <li><a href="{{ route('shop.category', $footerCategory) }}" class="text-sand-200/75 transition hover:text-white">{{ $footerCategory->name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-sand-200/50">Informations</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('pages.about') }}" class="text-sand-200/75 transition hover:text-white">La maison</a></li>
                        <li><a href="{{ route('pages.contact') }}" class="text-sand-200/75 transition hover:text-white">Nous contacter</a></li>
                        <li><a href="{{ route('account.orders.index') }}" class="text-sand-200/75 transition hover:text-white">Suivre ma commande</a></li>
                        <li><a href="{{ route('pages.about') }}#engagements" class="text-sand-200/75 transition hover:text-white">Nos engagements</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-sand-200/50">Service client</h3>
                    <ul class="mt-4 space-y-3 text-sm text-sand-200/75">
                        <li class="flex items-start gap-2.5">
                            <x-icon name="map-pin" size="size-4" class="mt-0.5 text-brand-300" />
                            <span>{{ $storeSettings['store_address'] }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <x-icon name="phone" size="size-4" class="text-brand-300" />
                            <a href="tel:{{ str_replace(' ', '', $storeSettings['store_phone']) }}" class="hover:text-white">{{ $storeSettings['store_phone'] }}</a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <x-icon name="clock" size="size-4" class="text-brand-300" />
                            <span>{{ $storeSettings['support_hours'] }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col gap-4 border-t border-white/10 py-6 text-[11px] text-sand-200/50 sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ now()->year }} {{ $storeSettings['store_name'] }}. Tous droits réservés.</p>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-md border border-white/10 px-2 py-1">VISA</span>
                    <span class="rounded-md border border-white/10 px-2 py-1">Mastercard</span>
                    <span class="rounded-md border border-white/10 px-2 py-1">PayPal</span>
                    <span class="rounded-md border border-white/10 px-2 py-1">Apple Pay</span>
                </div>
            </div>
        </div>
    </footer>

    @if (session('success') || session('error'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 6000)"
            x-show="show"
            x-transition
            class="fixed right-4 top-24 z-[60] w-[calc(100%-2rem)] max-w-sm"
        >
            <div class="flex items-start gap-3 rounded-2xl border border-stone-200 bg-white p-4 shadow-xl">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full {{ session('error') ? 'bg-rose-50 text-rose-600' : 'bg-brand-50 text-brand-700' }}">
                    <x-icon :name="session('error') ? 'x' : 'check'" size="size-4" />
                </span>
                <p class="flex-1 pt-1.5 text-sm text-stone-700">{{ session('error') ?? session('success') }}</p>
                <button type="button" @click="show = false" class="text-stone-400 transition hover:text-stone-700" aria-label="Fermer">
                    <x-icon name="x" size="size-4" />
                </button>
            </div>
        </div>
    @endif

    <div
        id="ajax-toast"
        class="fixed right-4 top-24 z-[60] hidden w-[calc(100%-2rem)] max-w-sm"
        role="status"
        aria-live="polite"
    >
        <div class="flex items-start gap-3 rounded-2xl border border-stone-200 bg-white p-4 shadow-xl">
            <span data-toast-icon class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-700">
                <span data-toast-success><x-icon name="check" size="size-4" /></span>
                <span data-toast-error class="hidden"><x-icon name="x" size="size-4" /></span>
            </span>
            <p data-toast-message class="flex-1 pt-1.5 text-sm text-stone-700"></p>
            <button type="button" data-toast-close class="text-stone-400 transition hover:text-stone-700" aria-label="Fermer">
                <x-icon name="x" size="size-4" />
            </button>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
