<x-layouts.store title="Mes commandes">
    <div class="border-b border-stone-200/80 bg-sand-100/60">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-[11px] text-stone-500" aria-label="Fil d’Ariane">
                <a href="{{ route('home') }}" class="transition hover:text-brand-800">Accueil</a>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <a href="{{ route('account.index') }}" class="transition hover:text-brand-800">Mon compte</a>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <span class="text-stone-800">Mes commandes</span>
            </nav>
        </div>
    </div>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Historique</p>
                <h1 class="mt-2 font-display text-4xl font-medium tracking-tight text-stone-900 sm:text-5xl">Mes commandes</h1>
                <p class="mt-2 text-sm text-stone-500">Retrouvez vos achats, leurs statuts et vos factures.</p>
            </div>
            <a href="{{ route('shop.index') }}" class="inline-flex w-fit items-center gap-2 rounded-full border border-stone-200 bg-white px-5 py-2.5 text-xs font-semibold text-stone-700 transition hover:border-brand-400 hover:text-brand-800">
                Nouvelle commande
                <x-icon name="arrow-right" size="size-3.5" />
            </a>
        </header>

        <div class="mt-8 grid gap-6 lg:grid-cols-[240px_1fr] lg:gap-8">
            <aside>
                <x-account.nav active="orders" class="lg:sticky lg:top-28" />
            </aside>

            <div>
                @if ($orders->isEmpty())
                    <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-stone-300 bg-white/60 px-6 py-16 text-center">
                        <span class="flex size-14 items-center justify-center rounded-full bg-sand-100 text-stone-400">
                            <x-icon name="box" size="size-6" />
                        </span>
                        <h2 class="mt-5 font-display text-2xl font-medium text-stone-900">Aucune commande pour l’instant</h2>
                        <p class="mt-2 max-w-sm text-sm leading-relaxed text-stone-500">
                            Lorsque vous passerez commande, elle apparaîtra ici avec son suivi détaillé.
                        </p>
                        <a href="{{ route('shop.index') }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-brand-900 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-800">
                            Découvrir la boutique
                            <x-icon name="arrow-right" size="size-3.5" />
                        </a>
                    </div>
                @else
                    <div class="overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-card">
                        <div class="hidden grid-cols-[1.2fr_1fr_0.8fr_0.8fr_auto] gap-4 border-b border-stone-100 bg-sand-50/70 px-6 py-3 text-[10px] font-semibold uppercase tracking-[0.14em] text-stone-400 sm:grid">
                            <span>Commande</span>
                            <span>Date</span>
                            <span>Articles</span>
                            <span>Total</span>
                            <span>Statut</span>
                        </div>

                        <div class="divide-y divide-stone-100">
                            @foreach ($orders as $order)
                                <a href="{{ route('account.orders.show', $order) }}" class="group block px-5 py-4 transition hover:bg-sand-50/70 sm:px-6">
                                    <div class="flex flex-wrap items-center justify-between gap-3 sm:grid sm:grid-cols-[1.2fr_1fr_0.8fr_0.8fr_auto] sm:items-center sm:gap-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex size-9 items-center justify-center rounded-full bg-brand-50 text-brand-700">
                                                <x-icon name="box" size="size-4" />
                                            </span>
                                            <div>
                                                <p class="text-sm font-semibold text-stone-900">{{ $order->order_number }}</p>
                                                <p class="text-[11px] text-stone-400 sm:hidden">{{ $order->created_at->translatedFormat('d F Y') }}</p>
                                            </div>
                                        </div>

                                        <p class="hidden text-xs text-stone-500 sm:block">{{ $order->created_at->translatedFormat('d F Y') }}</p>
                                        <p class="text-xs text-stone-500">{{ $order->items_count }} {{ $order->items_count > 1 ? 'articles' : 'article' }}</p>
                                        <p class="text-sm font-semibold text-stone-900">{{ number_format((float) $order->total, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>

                                        <div class="flex items-center gap-3">
                                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px] font-medium ring-1 ring-inset {{ $order->status_color }}">
                                                {{ $order->status_label }}
                                            </span>
                                            <x-icon name="chevron-right" size="size-4" class="text-stone-300 transition group-hover:translate-x-0.5 group-hover:text-brand-700" />
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-8">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.store>
