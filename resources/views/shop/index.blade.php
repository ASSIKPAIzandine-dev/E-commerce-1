@php
    $pageTitle = $category?->name ?? 'Toute la boutique';
    $activeFiltersCount = collect($filters)->filter(fn ($value) => filled($value))->count();
    $currentRoute = $category ? route('shop.category', $category) : route('shop.index');
@endphp

<x-layouts.store :title="$pageTitle" :description="$category?->description">
    <div class="border-b border-stone-200/80 bg-sand-100/60">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-[11px] text-stone-500" aria-label="Fil d’Ariane">
                <a href="{{ route('home') }}" class="transition hover:text-brand-800">Accueil</a>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <a href="{{ route('shop.index') }}" class="transition hover:text-brand-800">Boutique</a>
                @if ($category)
                    <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                    <span class="text-stone-800">{{ $category->name }}</span>
                @endif
            </nav>
        </div>
    </div>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14" x-data="{ filtersOpen: false }">
        <header class="max-w-3xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">La boutique</p>
            <h1 class="mt-2 font-display text-4xl font-medium tracking-tight text-stone-900 sm:text-5xl">{{ $pageTitle }}</h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-stone-500">
                {{ $category?->description ?? 'Des pièces choisies pour leur qualité, leur justesse et leur capacité à vous accompagner longtemps.' }}
            </p>
        </header>

        <div class="mt-10 grid gap-10 lg:grid-cols-[230px_1fr] lg:gap-12">
            <aside :class="filtersOpen ? 'block' : 'hidden lg:block'">
                <div class="space-y-8 lg:sticky lg:top-28">
                    <div>
                        <h2 class="text-[11px] font-semibold uppercase tracking-[0.18em] text-stone-400">Catégories</h2>
                        <nav class="mt-4 space-y-1">
                            <a
                                href="{{ route('shop.index', array_filter(['q' => $filters['q'] ?? null])) }}"
                                class="flex items-center justify-between rounded-xl px-3 py-2 text-sm transition {{ ! $category ? 'bg-brand-50 font-medium text-brand-900' : 'text-stone-600 hover:bg-white hover:text-brand-800' }}"
                            >
                                <span>Toutes les pièces</span>
                            </a>
                            @foreach ($categories as $sidebarCategory)
                                <a
                                    href="{{ route('shop.category', $sidebarCategory) }}"
                                    class="flex items-center justify-between rounded-xl px-3 py-2 text-sm transition {{ $category?->id === $sidebarCategory->id ? 'bg-brand-50 font-medium text-brand-900' : 'text-stone-600 hover:bg-white hover:text-brand-800' }}"
                                >
                                    <span>{{ $sidebarCategory->name }}</span>
                                    <span class="text-[11px] text-stone-400">{{ $sidebarCategory->products_count }}</span>
                                </a>
                            @endforeach
                        </nav>
                    </div>

                    <div class="border-t border-stone-200/80 pt-7">
                        <h2 class="text-[11px] font-semibold uppercase tracking-[0.18em] text-stone-400">Prix</h2>
                        <form method="GET" action="{{ $currentRoute }}" class="mt-4 space-y-3">
                            @if (! empty($filters['q']))
                                <input type="hidden" name="q" value="{{ $filters['q'] }}">
                            @endif
                            <div class="flex items-center gap-2">
                                <div class="flex-1">
                                    <label for="min-price" class="sr-only">Prix minimum</label>
                                    <input
                                        id="min-price"
                                        type="number"
                                        name="min"
                                        min="0"
                                        value="{{ $filters['min'] ?? '' }}"
                                        placeholder="{{ number_format((float) ($priceBounds->min_price ?? 0), 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}"
                                        class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                    >
                                </div>
                                <span class="text-stone-300">—</span>
                                <div class="flex-1">
                                    <label for="max-price" class="sr-only">Prix maximum</label>
                                    <input
                                        id="max-price"
                                        type="number"
                                        name="max"
                                        min="0"
                                        value="{{ $filters['max'] ?? '' }}"
                                        placeholder="{{ number_format((float) ($priceBounds->max_price ?? 0), 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}"
                                        class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                    >
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="flex-1 rounded-xl bg-brand-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-brand-800">Filtrer</button>
                                <a href="{{ $currentRoute }}" class="rounded-xl border border-stone-200 px-3 py-2 text-xs font-medium text-stone-500 transition hover:border-stone-300 hover:text-stone-800">Effacer</a>
                            </div>
                        </form>
                    </div>

                    <div class="rounded-2xl bg-brand-950 p-5 text-sand-100">
                        <x-icon name="phone" size="size-5" class="text-brand-300" />
                        <p class="mt-3 text-sm font-medium text-white">Un doute sur une taille ?</p>
                        <p class="mt-1.5 text-xs leading-relaxed text-sand-200/65">Notre équipe vous conseille du lundi au vendredi, de 9h à 18h.</p>
                        <a href="{{ route('pages.contact') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-brand-300 transition hover:text-white">
                            Nous écrire
                            <x-icon name="arrow-right" size="size-3.5" />
                        </a>
                    </div>
                </div>
            </aside>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-200/80 pb-5">
                    <p class="text-sm text-stone-500">
                        <span class="font-semibold text-stone-900">{{ $products->total() }}</span>
                        {{ $products->total() > 1 ? 'pièces' : 'pièce' }}
                        @if (! empty($filters['q']))
                            pour « <span class="font-medium text-stone-700">{{ $filters['q'] }}</span> »
                        @endif
                    </p>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2 text-xs font-medium text-stone-600 lg:hidden"
                            @click="filtersOpen = ! filtersOpen"
                        >
                            <x-icon name="filter" size="size-3.5" />
                            Filtres
                            @if ($activeFiltersCount > 0)
                                <span class="flex size-4 items-center justify-center rounded-full bg-brand-800 text-[9px] font-bold text-white">{{ $activeFiltersCount }}</span>
                            @endif
                        </button>

                        <form method="GET" action="{{ $currentRoute }}" class="flex items-center gap-2">
                            @foreach (['q', 'min', 'max'] as $hiddenFilter)
                                @if (! empty($filters[$hiddenFilter]))
                                    <input type="hidden" name="{{ $hiddenFilter }}" value="{{ $filters[$hiddenFilter] }}">
                                @endif
                            @endforeach
                            <label for="sort" class="hidden text-xs text-stone-500 sm:block">Trier par</label>
                            <select
                                id="sort"
                                name="sort"
                                onchange="this.form.submit()"
                                class="rounded-full border border-stone-200 bg-white py-2 pl-3 pr-8 text-xs text-stone-700 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                            >
                                <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Nouveautés</option>
                                <option value="popular" @selected(($filters['sort'] ?? '') === 'popular')>Les plus aimés</option>
                                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Prix croissant</option>
                                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Prix décroissant</option>
                                <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Nom (A–Z)</option>
                            </select>
                        </form>
                    </div>
                </div>

                @if ($products->isEmpty())
                    <div class="mt-14 flex flex-col items-center justify-center rounded-3xl border border-dashed border-stone-300 bg-white/50 px-6 py-20 text-center">
                        <span class="flex size-14 items-center justify-center rounded-full bg-sand-100 text-stone-400">
                            <x-icon name="search" size="size-6" />
                        </span>
                        <h2 class="mt-5 font-display text-2xl font-medium text-stone-900">Aucune pièce ne correspond</h2>
                        <p class="mt-2 max-w-sm text-sm text-stone-500">Essayez d’élargir vos filtres ou explorez l’ensemble de la collection.</p>
                        <a href="{{ route('shop.index') }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-brand-900 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-800">
                            Voir toute la boutique
                            <x-icon name="arrow-right" size="size-3.5" />
                        </a>
                    </div>
                @else
                    <div class="mt-7 grid grid-cols-2 gap-x-4 gap-y-9 sm:grid-cols-3 sm:gap-x-5">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-12">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.store>
