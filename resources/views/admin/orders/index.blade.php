@php
    $filtersActive = collect($filters)->filter(fn ($value) => filled($value))->count();
@endphp

<x-layouts.admin title="Commandes">
    <x-admin.page-header
        title="Commandes"
        subtitle="Suivez, filtrez et mettez à jour les commandes de votre boutique."
    >
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-4 py-2.5 text-xs font-semibold text-amber-800 transition hover:border-amber-300">
            <x-icon name="clock" size="size-3.5" />
            En attente
        </a>
    </x-admin.page-header>

    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-card sm:p-5">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[1.6fr_1fr_1fr_auto]">
            <div class="relative">
                <label for="q" class="sr-only">Rechercher une commande</label>
                <x-icon name="search" size="size-4" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400" />
                <input
                    id="q"
                    type="search"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Numéro, nom ou e-mail du client…"
                    class="w-full rounded-xl border border-stone-200 bg-stone-50/60 py-2.5 pl-10 pr-4 text-xs text-stone-700 placeholder:text-stone-400 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                >
            </div>

            <div>
                <label for="status" class="sr-only">Statut de la commande</label>
                <select id="status" name="status" class="w-full rounded-xl border border-stone-200 bg-stone-50/60 px-3 py-2.5 text-xs text-stone-700 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/15">
                    <option value="">Tous les statuts</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="payment_status" class="sr-only">Statut du paiement</label>
                <select id="payment_status" name="payment_status" class="w-full rounded-xl border border-stone-200 bg-stone-50/60 px-3 py-2.5 text-xs text-stone-700 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/15">
                    <option value="">Tous les paiements</option>
                    @foreach ($paymentStatuses as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['payment_status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2 sm:col-span-2 xl:col-span-1">
                <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-stone-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-stone-800 xl:flex-none">
                    <x-icon name="filter" size="size-3.5" />
                    Filtrer
                </button>
                @if ($filtersActive > 0)
                    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center rounded-xl border border-stone-200 px-3 py-2.5 text-xs font-medium text-stone-500 transition hover:border-stone-300 hover:text-stone-800">
                        Effacer
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs text-stone-500">
            <span class="font-semibold text-stone-900">{{ $orders->total() }}</span>
            {{ $orders->total() > 1 ? 'commandes' : 'commande' }}
            @if ($filtersActive > 0)
                <span class="text-stone-400">· filtres actifs</span>
            @endif
        </p>
        <p class="text-[11px] text-stone-400">Mise à jour en temps réel</p>
    </div>

    <div class="mt-3 overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-card">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left text-sm">
                <thead>
                    <tr class="border-b border-stone-100 bg-sand-50/60 text-[10px] uppercase tracking-[0.12em] text-stone-400">
                        <th class="px-5 py-3.5 font-semibold sm:px-6">Commande</th>
                        <th class="px-4 py-3.5 font-semibold">Client</th>
                        <th class="px-4 py-3.5 font-semibold">Articles</th>
                        <th class="px-4 py-3.5 font-semibold">Total</th>
                        <th class="px-4 py-3.5 font-semibold">Paiement</th>
                        <th class="px-4 py-3.5 font-semibold">Statut</th>
                        <th class="px-5 py-3.5 text-right font-semibold sm:px-6"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($orders as $order)
                        @php
                            $paymentColor = match ($order->payment_status) {
                                'paid' => 'bg-emerald-50 text-emerald-700',
                                'refunded' => 'bg-rose-50 text-rose-700',
                                default => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <tr class="transition hover:bg-sand-50/50">
                            <td class="px-5 py-4 sm:px-6">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-stone-900 underline-offset-2 hover:text-brand-800 hover:underline">{{ $order->order_number }}</a>
                                <p class="mt-0.5 text-[10px] text-stone-400">{{ $order->created_at->translatedFormat('d M Y · H:i') }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-50 text-[10px] font-bold text-brand-800">
                                        {{ $order->user?->initials ?? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($order->customer_name, 0, 2)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-medium text-stone-800">{{ $order->customer_name }}</p>
                                        <p class="truncate text-[10px] text-stone-400">{{ $order->customer_email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-xs text-stone-600">{{ $order->items_count }}</span>
                                <span class="text-[10px] text-stone-400">{{ $order->items_count > 1 ? 'articles' : 'article' }}</span>
                            </td>
                            <td class="px-4 py-4 text-xs font-semibold text-stone-900">{{ number_format((float) $order->total, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium {{ $paymentColor }}">
                                    {{ $order->payment_status_label }}
                                </span>
                                <p class="mt-1 text-[10px] text-stone-400">{{ $order->payment_method_label }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium ring-1 ring-inset {{ $order->status_color }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right sm:px-6">
                                <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-[11px] font-medium text-stone-500 transition hover:bg-stone-100 hover:text-brand-800">
                                    Détails
                                    <x-icon name="chevron-right" size="size-3" />
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16">
                                <div class="flex flex-col items-center text-center">
                                    <span class="flex size-12 items-center justify-center rounded-full bg-sand-100 text-stone-400">
                                        <x-icon name="shopping-bag" size="size-5" />
                                    </span>
                                    <p class="mt-4 text-sm font-medium text-stone-800">Aucune commande trouvée</p>
                                    <p class="mt-1 max-w-xs text-xs text-stone-500">Ajustez vos filtres ou attendez la prochaine vente.</p>
                                    @if ($filtersActive > 0)
                                        <a href="{{ route('admin.orders.index') }}" class="mt-5 inline-flex items-center gap-2 rounded-full border border-stone-200 px-4 py-2 text-xs font-medium text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
                                            Réinitialiser les filtres
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($orders->hasPages())
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</x-layouts.admin>
