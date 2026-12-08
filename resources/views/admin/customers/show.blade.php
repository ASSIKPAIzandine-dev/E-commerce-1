@php
    $lastOrderDate = $lastOrder?->created_at;
@endphp

<x-layouts.admin :title="$customer->name">
    <x-admin.page-header
        :title="$customer->name"
        subtitle="Fiche client, historique de commandes et coordonnées."
    >
        <a href="mailto:{{ $customer->email }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
            <x-icon name="mail" size="size-3.5" />
            Écrire
        </a>
        <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center gap-2 rounded-full bg-stone-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-stone-800">
            <x-icon name="arrow-left" size="size-3.5" />
            Clients
        </a>
    </x-admin.page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
            <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-stone-400">Commandes</p>
            <p class="mt-2 font-display text-3xl font-semibold text-stone-900">{{ $customer->orders_count }}</p>
            <p class="mt-1 text-[10px] text-stone-400">depuis l’inscription</p>
        </div>
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
            <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-stone-400">Total dépensé</p>
            <p class="mt-2 font-display text-3xl font-semibold text-stone-900">{{ number_format((float) ($customer->orders_sum_total ?? 0), 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
            <p class="mt-1 text-[10px] text-stone-400">toutes commandes</p>
        </div>
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
            <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-stone-400">Panier moyen</p>
            <p class="mt-2 font-display text-3xl font-semibold text-stone-900">{{ number_format($averageOrder, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
            <p class="mt-1 text-[10px] text-stone-400">hors annulations</p>
        </div>
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
            <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-stone-400">Dernière commande</p>
            <p class="mt-2 font-display text-2xl font-semibold text-stone-900">{{ $lastOrderDate ? $lastOrderDate->translatedFormat('d M Y') : '—' }}</p>
            <p class="mt-1 text-[10px] text-stone-400">{{ $lastOrderDate ? $lastOrderDate->diffForHumans() : 'aucune commande' }}</p>
        </div>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-[1fr_340px]">
        <section class="overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-card">
            <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="font-display text-xl font-medium text-stone-900">Historique des commandes</h2>
                    <p class="mt-0.5 text-[11px] text-stone-400">Toutes les commandes de ce client</p>
                </div>
                <span class="rounded-full bg-sand-50 px-2.5 py-1 text-[10px] font-medium text-stone-500">{{ $customer->orders_count }}</span>
            </div>

            @if ($orders->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
                    <span class="flex size-12 items-center justify-center rounded-full bg-sand-100 text-stone-400">
                        <x-icon name="box" size="size-5" />
                    </span>
                    <p class="mt-4 text-sm font-medium text-stone-800">Aucune commande</p>
                    <p class="mt-1 max-w-xs text-xs text-stone-500">Ce client n’a pas encore passé commande.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[620px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-stone-100 bg-sand-50/60 text-[10px] uppercase tracking-[0.12em] text-stone-400">
                                <th class="px-5 py-3 font-semibold sm:px-6">Commande</th>
                                <th class="px-4 py-3 font-semibold">Date</th>
                                <th class="px-4 py-3 font-semibold">Articles</th>
                                <th class="px-4 py-3 font-semibold">Total</th>
                                <th class="px-4 py-3 font-semibold">Statut</th>
                                <th class="px-5 py-3 sm:px-6"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($orders as $order)
                                <tr class="transition hover:bg-sand-50/50">
                                    <td class="px-5 py-3.5 sm:px-6">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-stone-800 underline-offset-2 hover:text-brand-800 hover:underline">{{ $order->order_number }}</a>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-stone-500">{{ $order->created_at->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3.5 text-xs text-stone-500">{{ $order->items_count }}</td>
                                    <td class="px-4 py-3.5 text-xs font-semibold text-stone-900">{{ number_format((float) $order->total, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium ring-1 ring-inset {{ $order->status_color }}">
                                            {{ $order->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right sm:px-6">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex size-7 items-center justify-center rounded-lg text-stone-400 transition hover:bg-stone-100 hover:text-brand-800" aria-label="Voir la commande">
                                            <x-icon name="chevron-right" size="size-3.5" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($orders->hasPages())
                    <div class="border-t border-stone-100 px-5 py-4 sm:px-6">
                        {{ $orders->links() }}
                    </div>
                @endif
            @endif
        </section>

        <aside class="space-y-5">
            <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                <div class="flex flex-col items-center text-center">
                    <span class="flex size-16 items-center justify-center rounded-2xl bg-brand-900 font-display text-xl font-semibold text-white shadow-lg shadow-brand-900/15">
                        {{ $customer->initials }}
                    </span>
                    <h2 class="mt-4 font-display text-xl font-medium text-stone-900">{{ $customer->name }}</h2>
                    <p class="mt-0.5 text-[11px] text-stone-400">Client depuis {{ $customer->created_at->translatedFormat('F Y') }}</p>
                    <span class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-[10px] font-medium text-brand-800">
                        <x-icon name="check-circle" size="size-3" />
                        Compte vérifié
                    </span>
                </div>

                <div class="mt-5 space-y-3 border-t border-stone-100 pt-4">
                    <a href="mailto:{{ $customer->email }}" class="flex items-start gap-3 rounded-xl px-2 py-2 transition hover:bg-sand-50">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-sand-100 text-stone-500">
                            <x-icon name="mail" size="size-4" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-[10px] uppercase tracking-[0.12em] text-stone-400">E-mail</p>
                            <p class="truncate text-xs font-medium text-stone-700">{{ $customer->email }}</p>
                        </div>
                    </a>

                    <div class="flex items-start gap-3 rounded-xl px-2 py-2">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-sand-100 text-stone-500">
                            <x-icon name="phone" size="size-4" />
                        </span>
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.12em] text-stone-400">Téléphone</p>
                            <p class="text-xs font-medium text-stone-700">{{ $customer->phone ?: 'Non renseigné' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 rounded-xl px-2 py-2">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-sand-100 text-stone-500">
                            <x-icon name="calendar" size="size-4" />
                        </span>
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.12em] text-stone-400">Inscription</p>
                            <p class="text-xs font-medium text-stone-700">{{ $customer->created_at->translatedFormat('d F Y') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl bg-brand-950 p-5 text-sand-100">
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-brand-300">Valeur client</p>
                <p class="mt-2 font-display text-3xl font-semibold text-white">{{ number_format((float) ($customer->orders_sum_total ?? 0), 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                <p class="mt-1 text-[11px] text-sand-200/60">chiffre d’affaires généré</p>
                <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-white/10">
                    @php
                        $loyalty = min(100, max(4, (int) round(((float) ($customer->orders_sum_total ?? 0) / 2000) * 100)));
                    @endphp
                    <div class="h-full rounded-full bg-brand-400" style="width: {{ $loyalty }}%"></div>
                </div>
                <p class="mt-2 text-[10px] text-sand-200/40">Seuil fidélité : 2 000 {{ \App\Support\Settings::get('currency_symbol') }}</p>
            </section>
        </aside>
    </div>
</x-layouts.admin>
