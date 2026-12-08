@props(['title' => 'Administration'])

@php
    $admin = auth()->user();
    $pending = $pendingOrdersCount ?? 0;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ $title }} — Administration {{ $storeSettings['store_name'] }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100/70 font-sans text-stone-800">
    <div x-data="{ sidebarOpen: false, accountOpen: false }">
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-40 bg-stone-950/40 backdrop-blur-sm lg:hidden"
            @click="sidebarOpen = false"
        ></div>

        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-brand-950 text-sand-100 transition-transform duration-300 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex h-20 shrink-0 items-center gap-2.5 border-b border-white/10 px-6">
                <span class="flex size-9 items-center justify-center rounded-xl bg-sand-100 font-display text-lg font-semibold text-brand-950">E</span>
                <div>
                    <p class="text-sm font-semibold tracking-tight text-white">E-<span class="font-normal text-sand-300">Commerce</span></p>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-brand-300/60">Administration</p>
                </div>
            </div>

            <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-6">
                <div class="space-y-1">
                    <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.2em] text-brand-300/40">Vue d’ensemble</p>
                    <x-admin.nav-link :href="route('admin.dashboard')" icon="chart" :active="request()->routeIs('admin.dashboard')">
                        Tableau de bord
                    </x-admin.nav-link>
                </div>

                <div class="space-y-1">
                    <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.2em] text-brand-300/40">Catalogue</p>
                    <x-admin.nav-link :href="route('admin.products.index')" icon="box" :active="request()->routeIs('admin.products.*')">
                        Produits
                    </x-admin.nav-link>
                    <x-admin.nav-link :href="route('admin.categories.index')" icon="tag" :active="request()->routeIs('admin.categories.*')">
                        Catégories
                    </x-admin.nav-link>
                </div>

                <div class="space-y-1">
                    <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.2em] text-brand-300/40">Ventes</p>
                    <x-admin.nav-link
                        :href="route('admin.orders.index')"
                        icon="shopping-bag"
                        :active="request()->routeIs('admin.orders.*')"
                        :badge="$pending > 0 ? $pending : null"
                    >
                        Commandes
                    </x-admin.nav-link>
                    <x-admin.nav-link :href="route('admin.customers.index')" icon="users" :active="request()->routeIs('admin.customers.*')">
                        Clients
                    </x-admin.nav-link>
                </div>

                <div class="space-y-1">
                    <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.2em] text-brand-300/40">Configuration</p>
                    <x-admin.nav-link :href="route('admin.settings.edit')" icon="settings" :active="request()->routeIs('admin.settings.*')">
                        Paramètres
                    </x-admin.nav-link>
                </div>
            </nav>

            <div class="shrink-0 border-t border-white/10 p-4">
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    class="mb-3 flex items-center justify-between rounded-xl bg-white/5 px-3 py-2.5 text-xs text-sand-200/70 transition hover:bg-white/10 hover:text-white"
                >
                    <span>Voir la boutique</span>
                    <x-icon name="arrow-up-right" size="size-3.5" />
                </a>

                <div class="flex items-center gap-3 rounded-xl px-1 py-1">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">
                        {{ $admin?->initials }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-white">{{ $admin?->name }}</p>
                        <p class="truncate text-[10px] text-brand-300/60">{{ $admin?->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex size-8 items-center justify-center rounded-lg text-brand-200/60 transition hover:bg-white/10 hover:text-white" title="Se déconnecter">
                            <x-icon name="logout" size="size-4" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="lg:pl-64">
            <header class="sticky top-0 z-30 border-b border-stone-200/80 bg-white/85 backdrop-blur-xl">
                <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
                    <button
                        type="button"
                        class="inline-flex size-9 items-center justify-center rounded-lg border border-stone-200 bg-white text-stone-600 lg:hidden"
                        @click="sidebarOpen = true"
                        aria-label="Ouvrir le menu"
                    >
                        <x-icon name="menu" size="size-[18px]" />
                    </button>

                    <p class="text-sm font-semibold text-stone-800">{{ $title }}</p>

                    <div class="ml-auto flex items-center gap-1.5 sm:gap-2">
                        <form action="{{ route('admin.products.index') }}" method="GET" class="relative hidden md:block">
                            <x-icon name="search" size="size-4" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-stone-400" />
                            <input
                                type="search"
                                name="q"
                                placeholder="Rechercher un produit…"
                                class="w-52 rounded-full border border-stone-200 bg-stone-50 py-2 pl-9 pr-4 text-xs text-stone-700 placeholder:text-stone-400 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/15 lg:w-64"
                            >
                        </form>

                        <a
                            href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                            class="relative inline-flex size-9 items-center justify-center rounded-full text-stone-500 transition hover:bg-stone-100 hover:text-stone-800"
                            title="Commandes en attente"
                        >
                            <x-icon name="bell" size="size-[18px]" />
                            @if ($pending > 0)
                                <span class="absolute right-0 top-0 flex size-4 items-center justify-center rounded-full bg-amber-400 text-[9px] font-bold text-amber-950">{{ $pending }}</span>
                            @endif
                        </a>

                        <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
                            <button
                                type="button"
                                class="flex items-center gap-2 rounded-full p-0.5 pr-2 transition hover:bg-stone-100"
                                @click="open = ! open"
                            >
                                <span class="flex size-8 items-center justify-center rounded-full bg-brand-800 text-[11px] font-bold text-white">{{ $admin?->initials }}</span>
                                <span class="hidden text-xs font-medium text-stone-700 sm:block">{{ $admin?->name }}</span>
                                <x-icon name="chevron-down" size="size-3.5" class="text-stone-400" />
                            </button>

                            <div
                                x-show="open"
                                x-cloak
                                x-transition.origin.top.right
                                @click.outside="open = false"
                                class="absolute right-0 mt-2 w-52 rounded-2xl border border-stone-200 bg-white p-2 shadow-xl"
                            >
                                <div class="border-b border-stone-100 px-3 py-2">
                                    <p class="text-xs font-semibold text-stone-900">{{ $admin?->name }}</p>
                                    <p class="truncate text-[11px] text-stone-500">{{ $admin?->email }}</p>
                                </div>
                                <a href="{{ route('home') }}" target="_blank" class="mt-1 flex items-center gap-2 rounded-xl px-3 py-2 text-xs text-stone-600 hover:bg-stone-50">
                                    <x-icon name="arrow-up-right" size="size-3.5" /> Voir la boutique
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-xs text-stone-600 hover:bg-rose-50 hover:text-rose-700">
                                        <x-icon name="logout" size="size-3.5" /> Se déconnecter
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </main>
        </div>

        @if (session('success') || session('error'))
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 6000)"
                x-show="show"
                x-transition
                class="fixed right-4 top-20 z-[60] w-[calc(100%-2rem)] max-w-sm"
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
    </div>
</body>
</html>
