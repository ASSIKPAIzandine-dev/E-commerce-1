@php
    $filtersActive = collect($filters)->filter(fn ($value) => filled($value))->count();
@endphp

<x-layouts.admin title="Produits">
    <x-admin.page-header
        title="Produits"
        subtitle="Gérez votre catalogue, les stocks, les prix et la visibilité de chaque pièce."
    >
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-800">
            <x-icon name="plus" size="size-3.5" />
            Nouveau produit
        </a>
    </x-admin.page-header>

    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-card sm:p-5">
        <form method="GET" action="{{ route('admin.products.index') }}" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[1.5fr_1fr_1fr_1fr_auto]">
            <div class="relative">
                <label for="q" class="sr-only">Rechercher un produit</label>
                <x-icon name="search" size="size-4" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400" />
                <input
                    id="q"
                    type="search"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Nom, SKU, description…"
                    class="w-full rounded-xl border border-stone-200 bg-stone-50/60 py-2.5 pl-10 pr-4 text-xs text-stone-700 placeholder:text-stone-400 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                >
            </div>

            <div>
                <label for="category" class="sr-only">Catégorie</label>
                <select id="category" name="category" class="w-full rounded-xl border border-stone-200 bg-stone-50/60 px-3 py-2.5 text-xs text-stone-700 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/15">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="sr-only">Statut</label>
                <select id="status" name="status" class="w-full rounded-xl border border-stone-200 bg-stone-50/60 px-3 py-2.5 text-xs text-stone-700 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/15">
                    <option value="">Tous les statuts</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>En ligne</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Brouillon</option>
                </select>
            </div>

            <div>
                <label for="stock" class="sr-only">Stock</label>
                <select id="stock" name="stock" class="w-full rounded-xl border border-stone-200 bg-stone-50/60 px-3 py-2.5 text-xs text-stone-700 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/15">
                    <option value="">Tout le stock</option>
                    <option value="low" @selected(($filters['stock'] ?? '') === 'low')>Stock faible (1–10)</option>
                    <option value="out" @selected(($filters['stock'] ?? '') === 'out')>Épuisé</option>
                </select>
            </div>

            <div class="flex items-center gap-2 sm:col-span-2 xl:col-span-1">
                <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-stone-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-stone-800 xl:flex-none">
                    <x-icon name="filter" size="size-3.5" />
                    Filtrer
                </button>
                @if ($filtersActive > 0)
                    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center rounded-xl border border-stone-200 px-3 py-2.5 text-xs font-medium text-stone-500 transition hover:border-stone-300 hover:text-stone-800">
                        Effacer
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs text-stone-500">
            <span class="font-semibold text-stone-900">{{ $products->total() }}</span>
            {{ $products->total() > 1 ? 'produits' : 'produit' }}
            @if ($filtersActive > 0)
                <span class="text-stone-400">· filtres actifs</span>
            @endif
        </p>
        <p class="text-[11px] text-stone-400">Dernière mise à jour : {{ now()->translatedFormat('d F Y à H:i') }}</p>
    </div>

    <div class="mt-3 overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-card">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead>
                    <tr class="border-b border-stone-100 bg-sand-50/60 text-[10px] uppercase tracking-[0.12em] text-stone-400">
                        <th class="px-5 py-3.5 font-semibold sm:px-6">Produit</th>
                        <th class="px-4 py-3.5 font-semibold">Catégorie</th>
                        <th class="px-4 py-3.5 font-semibold">Prix</th>
                        <th class="px-4 py-3.5 font-semibold">Stock</th>
                        <th class="px-4 py-3.5 font-semibold">Statut</th>
                        <th class="px-4 py-3.5 font-semibold">Avis</th>
                        <th class="px-5 py-3.5 text-right font-semibold sm:px-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($products as $product)
                        <tr class="transition hover:bg-sand-50/50">
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->image_url }}" alt="" class="size-11 shrink-0 rounded-xl object-cover">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="truncate text-xs font-semibold text-stone-800 transition hover:text-brand-800">{{ $product->name }}</a>
                                            @if ($product->is_featured)
                                                <x-icon name="star" size="size-3" class="shrink-0 fill-amber-400 text-amber-400" />
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-[10px] text-stone-400">{{ $product->sku }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center rounded-full bg-stone-100 px-2 py-0.5 text-[10px] font-medium text-stone-600">
                                    {{ $product->category?->name ?? '—' }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <p class="text-xs font-semibold text-stone-900">{{ number_format((float) $product->price, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                                @if ($product->compare_price)
                                    <p class="text-[10px] text-stone-400 line-through">{{ number_format((float) $product->compare_price, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $product->stock === 0 ? 'bg-rose-50 text-rose-700' : ($product->stock <= 10 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                    <span class="size-1.5 rounded-full {{ $product->stock === 0 ? 'bg-rose-500' : ($product->stock <= 10 ? 'bg-amber-500' : 'bg-emerald-500') }}"></span>
                                    {{ $product->stock === 0 ? 'Épuisé' : $product->stock }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium {{ $product->is_active ? 'text-emerald-700' : 'text-stone-400' }}">
                                    <span class="size-1.5 rounded-full {{ $product->is_active ? 'bg-emerald-500' : 'bg-stone-300' }}"></span>
                                    {{ $product->is_active ? 'En ligne' : 'Brouillon' }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-1.5 text-[11px] text-stone-500">
                                    <x-icon name="star" size="size-3" class="fill-amber-400 text-amber-400" />
                                    {{ number_format((float) ($product->reviews_avg_rating ?? 0), 1, ',', ' ') }}
                                    <span class="text-stone-300">·</span>
                                    <span class="text-stone-400">{{ $product->reviews_count }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-right sm:px-6">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('products.show', $product) }}" target="_blank" class="inline-flex size-8 items-center justify-center rounded-lg text-stone-400 transition hover:bg-stone-100 hover:text-stone-700" title="Voir en boutique">
                                        <x-icon name="eye" size="size-4" />
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-stone-400 transition hover:bg-brand-50 hover:text-brand-800" title="Modifier">
                                        <x-icon name="pencil" size="size-4" />
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Supprimer ce produit ? Cette action est irréversible.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex size-8 items-center justify-center rounded-lg text-stone-400 transition hover:bg-rose-50 hover:text-rose-600" title="Supprimer">
                                            <x-icon name="trash" size="size-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16">
                                <div class="flex flex-col items-center text-center">
                                    <span class="flex size-12 items-center justify-center rounded-full bg-sand-100 text-stone-400">
                                        <x-icon name="box" size="size-5" />
                                    </span>
                                    <p class="mt-4 text-sm font-medium text-stone-800">Aucun produit trouvé</p>
                                    <p class="mt-1 max-w-xs text-xs text-stone-500">Ajustez vos filtres ou créez une nouvelle référence.</p>
                                    <a href="{{ route('admin.products.create') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-brand-900 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-800">
                                        <x-icon name="plus" size="size-3.5" />
                                        Nouveau produit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($products->hasPages())
        <div class="mt-6">
            {{ $products->links() }}
        </div>
    @endif
</x-layouts.admin>
