<x-layouts.admin title="Clients">
    <x-admin.page-header
        title="Clients"
        subtitle="Retrouvez vos clients, leur historique d’achat et leurs coordonnées."
    >
        <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
            <x-icon name="users" size="size-3.5" />
            Tous les clients
        </a>
    </x-admin.page-header>

    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-card sm:p-5">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex flex-col gap-3 sm:flex-row">
            <div class="relative flex-1">
                <label for="q" class="sr-only">Rechercher un client</label>
                <x-icon name="search" size="size-4" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400" />
                <input
                    id="q"
                    type="search"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Nom, e-mail ou téléphone…"
                    class="w-full rounded-xl border border-stone-200 bg-stone-50/60 py-2.5 pl-10 pr-4 text-xs text-stone-700 placeholder:text-stone-400 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                >
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-stone-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-stone-800">
                    <x-icon name="search" size="size-3.5" />
                    Rechercher
                </button>
                @if (! empty($filters['q']))
                    <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center justify-center rounded-xl border border-stone-200 px-3 py-2.5 text-xs font-medium text-stone-500 transition hover:border-stone-300 hover:text-stone-800">
                        Effacer
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs text-stone-500">
            <span class="font-semibold text-stone-900">{{ $customers->total() }}</span>
            {{ $customers->total() > 1 ? 'clients' : 'client' }}
            @if (! empty($filters['q']))
                <span class="text-stone-400">· recherche « {{ $filters['q'] }} »</span>
            @endif
        </p>
        <p class="text-[11px] text-stone-400">Les comptes administrateurs sont exclus</p>
    </div>

    <div class="mt-3 overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-card">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-sm">
                <thead>
                    <tr class="border-b border-stone-100 bg-sand-50/60 text-[10px] uppercase tracking-[0.12em] text-stone-400">
                        <th class="px-5 py-3.5 font-semibold sm:px-6">Client</th>
                        <th class="px-4 py-3.5 font-semibold">Téléphone</th>
                        <th class="px-4 py-3.5 font-semibold">Commandes</th>
                        <th class="px-4 py-3.5 font-semibold">Total dépensé</th>
                        <th class="px-4 py-3.5 font-semibold">Inscription</th>
                        <th class="px-5 py-3.5 text-right font-semibold sm:px-6"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($customers as $customer)
                        <tr class="transition hover:bg-sand-50/50">
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-50 text-[10px] font-bold text-brand-800">
                                        {{ $customer->initials }}
                                    </span>
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="truncate text-xs font-semibold text-stone-800 transition hover:text-brand-800">{{ $customer->name }}</a>
                                        <p class="truncate text-[10px] text-stone-400">{{ $customer->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-xs text-stone-500">{{ $customer->phone ?: '—' }}</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center rounded-full bg-stone-100 px-2 py-0.5 text-[10px] font-semibold text-stone-600">{{ $customer->orders_count }}</span>
                            </td>
                            <td class="px-4 py-4 text-xs font-semibold text-stone-900">{{ number_format((float) ($customer->orders_sum_total ?? 0), 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</td>
                            <td class="px-4 py-4 text-xs text-stone-500">{{ $customer->created_at->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-4 text-right sm:px-6">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-[11px] font-medium text-stone-500 transition hover:bg-stone-100 hover:text-brand-800">
                                    Voir
                                    <x-icon name="chevron-right" size="size-3" />
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16">
                                <div class="flex flex-col items-center text-center">
                                    <span class="flex size-12 items-center justify-center rounded-full bg-sand-100 text-stone-400">
                                        <x-icon name="users" size="size-5" />
                                    </span>
                                    <p class="mt-4 text-sm font-medium text-stone-800">Aucun client trouvé</p>
                                    <p class="mt-1 max-w-xs text-xs text-stone-500">Essayez un autre terme de recherche.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($customers->hasPages())
        <div class="mt-6">
            {{ $customers->links() }}
        </div>
    @endif
</x-layouts.admin>
