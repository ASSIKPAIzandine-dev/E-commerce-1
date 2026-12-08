@php
    $sparkline = function (array $values): array {
        $values = array_values(array_map('floatval', $values));
        $count = count($values);

        if ($count < 2) {
            return ['points' => '0,22 100,22', 'area' => '0,40 0,22 100,22 100,40'];
        }

        $max = max($values);
        $min = min($values);
        $range = $max - $min;

        if ($range <= 0) {
            $range = 1;
        }

        $points = [];

        foreach ($values as $index => $value) {
            $x = round(($index / ($count - 1)) * 100, 2);
            $y = round(36 - (($value - $min) / $range) * 32, 2);
            $points[] = $x.','.$y;
        }

        return [
            'points' => implode(' ', $points),
            'area' => '0,40 '.implode(' ', $points).' 100,40',
        ];
    };

    $kpis = [
        [
            'label' => 'Chiffre d’affaires',
            'value' => number_format($stats['revenue']['value'], 0, ',', ' ').' '.\App\Support\Settings::get('currency_symbol'),
            'trend' => $stats['revenue']['trend'],
            'icon' => 'chart',
            'accent' => 'brand',
            'sparkline' => $sparkline($stats['revenue']['sparkline']),
            'caption' => 'ce mois-ci',
        ],
        [
            'label' => 'Commandes',
            'value' => number_format($stats['orders']['value'], 0, ',', ' '),
            'trend' => $stats['orders']['trend'],
            'icon' => 'shopping-bag',
            'accent' => 'sky',
            'sparkline' => $sparkline($stats['orders']['sparkline']),
            'caption' => 'ce mois-ci',
        ],
        [
            'label' => 'Nouveaux clients',
            'value' => number_format($stats['customers']['value'], 0, ',', ' '),
            'trend' => $stats['customers']['trend'],
            'icon' => 'users',
            'accent' => 'amber',
            'sparkline' => $sparkline($stats['customers']['sparkline']),
            'caption' => 'ce mois-ci',
        ],
        [
            'label' => 'Panier moyen',
            'value' => number_format($stats['average_order']['value'], 0, ',', ' ').' '.\App\Support\Settings::get('currency_symbol'),
            'trend' => $stats['average_order']['trend'],
            'icon' => 'credit-card',
            'accent' => 'indigo',
            'sparkline' => $sparkline($stats['average_order']['sparkline']),
            'caption' => 'par commande',
        ],
    ];

    $accentClasses = [
        'brand' => ['bg' => 'bg-brand-50', 'text' => 'text-brand-700', 'stroke' => 'text-brand-500'],
        'sky' => ['bg' => 'bg-sky-50', 'text' => 'text-sky-700', 'stroke' => 'text-sky-500'],
        'amber' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'stroke' => 'text-amber-500'],
        'indigo' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'stroke' => 'text-indigo-500'],
    ];

    $totalStatusOrders = $ordersByStatus->sum('count');
    $maxSold = max(1, (int) $topProducts->max('sold'));
    $goalRemaining = max(0, $monthlyGoal - $revenueThisMonth);
    $ordersStatusChart = [
        'labels' => $ordersByStatus->pluck('label')->all(),
        'values' => $ordersByStatus->pluck('count')->all(),
        'statuses' => $ordersByStatus->pluck('status')->all(),
    ];
@endphp

<x-layouts.admin title="Tableau de bord">
    <x-admin.page-header
        title="Tableau de bord"
        subtitle="Vue d’ensemble de votre boutique — suivez les ventes, les clients et l’activité en temps réel."
    >
        <span class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2.5 text-xs font-medium text-stone-600">
            <x-icon name="calendar" size="size-3.5" class="text-brand-700" />
            {{ now()->translatedFormat('F Y') }}
        </span>
        <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-2 rounded-full bg-brand-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-800">
            Voir la boutique
            <x-icon name="arrow-up-right" size="size-3.5" />
        </a>
    </x-admin.page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($kpis as $kpi)
            @php $accent = $accentClasses[$kpi['accent']]; @endphp
            <article class="relative overflow-hidden rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-medium uppercase tracking-[0.12em] text-stone-400">{{ $kpi['label'] }}</p>
                        <p class="mt-2 font-display text-[28px] font-semibold leading-none tracking-tight text-stone-900">{{ $kpi['value'] }}</p>
                    </div>
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl {{ $accent['bg'] }} {{ $accent['text'] }}">
                        <x-icon :name="$kpi['icon']" size="size-5" />
                    </span>
                </div>

                <div class="mt-4 flex items-end justify-between gap-3">
                    <div>
                        <p class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $kpi['trend'] >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                            <x-icon
                                name="arrow-up-right"
                                size="size-3"
                                class="{{ $kpi['trend'] >= 0 ? '' : 'rotate-90' }}"
                            />
                            {{ $kpi['trend'] > 0 ? '+' : '' }}{{ number_format($kpi['trend'], 1, ',', ' ') }} %
                        </p>
                        <p class="mt-1.5 text-[10px] text-stone-400">{{ $kpi['caption'] }} · vs mois dernier</p>
                    </div>

                    <svg viewBox="0 0 100 40" preserveAspectRatio="none" class="h-9 w-20 {{ $accent['stroke'] }}" aria-hidden="true">
                        <polygon points="{{ $kpi['sparkline']['area'] }}" fill="currentColor" opacity="0.1" />
                        <polyline
                            points="{{ $kpi['sparkline']['points'] }}"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            vector-effect="non-scaling-stroke"
                        />
                    </svg>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-12">
        <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card sm:p-6 xl:col-span-8">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-display text-xl font-medium text-stone-900">Chiffre d’affaires</h2>
                    <p class="mt-0.5 text-[11px] text-stone-400">Évolution sur les 12 derniers mois</p>
                </div>
                <div class="flex items-center gap-4 text-[11px]">
                    <span class="inline-flex items-center gap-1.5 text-stone-500">
                        <span class="size-2 rounded-full bg-brand-600"></span>
                        Revenus
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-stone-500">
                        <span class="size-2 rounded-full bg-stone-300"></span>
                        Commandes
                    </span>
                </div>
            </div>

            <div class="mt-5 h-72">
                <canvas id="revenueChart" aria-label="Graphique du chiffre d’affaires" role="img"></canvas>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-stone-100 pt-4 text-[11px] text-stone-500">
                <span>
                    Total 12 mois :
                    <span class="font-semibold text-stone-900">{{ number_format(array_sum($chart['revenue']), 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                </span>
                <span>
                    Commandes :
                    <span class="font-semibold text-stone-900">{{ number_format(array_sum($chart['orders']), 0, ',', ' ') }}</span>
                </span>
                <span class="ml-auto inline-flex items-center gap-1 text-emerald-700">
                    <x-icon name="arrow-up-right" size="size-3" />
                    {{ number_format($stats['revenue']['trend'], 1, ',', ' ') }} % ce mois
                </span>
            </div>
        </section>

        <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card sm:p-6 xl:col-span-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-display text-xl font-medium text-stone-900">Statuts</h2>
                    <p class="mt-0.5 text-[11px] text-stone-400">Répartition des commandes</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-[11px] font-semibold text-brand-800 underline-offset-2 hover:underline">Tout voir</a>
            </div>

            <div class="relative mt-4 h-60">
                <canvas id="statusChart" aria-label="Répartition des commandes par statut" role="img"></canvas>
                <div class="pointer-events-none absolute left-1/2 top-[38%] -translate-x-1/2 -translate-y-1/2 text-center">
                    <p class="font-display text-3xl font-semibold text-stone-900">{{ $totalStatusOrders }}</p>
                    <p class="text-[10px] uppercase tracking-[0.14em] text-stone-400">commandes</p>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2 border-t border-stone-100 pt-4">
                <div class="rounded-xl bg-sand-50 px-3 py-2.5">
                    <p class="text-[10px] uppercase tracking-[0.12em] text-stone-400">En attente</p>
                    <p class="mt-0.5 text-sm font-semibold text-amber-700">{{ $ordersByStatus->firstWhere('status', 'pending')['count'] ?? 0 }}</p>
                </div>
                <div class="rounded-xl bg-sand-50 px-3 py-2.5">
                    <p class="text-[10px] uppercase tracking-[0.12em] text-stone-400">Livrées</p>
                    <p class="mt-0.5 text-sm font-semibold text-emerald-700">{{ $ordersByStatus->firstWhere('status', 'delivered')['count'] ?? 0 }}</p>
                </div>
            </div>
        </section>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-12">
        <section class="overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-card xl:col-span-8">
            <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="font-display text-xl font-medium text-stone-900">Commandes récentes</h2>
                    <p class="mt-0.5 text-[11px] text-stone-400">Les dernières transactions de la boutique</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-brand-800 transition hover:text-brand-900">
                    Tout voir
                    <x-icon name="arrow-right" size="size-3" />
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-stone-100 bg-sand-50/60 text-[10px] uppercase tracking-[0.12em] text-stone-400">
                            <th class="px-5 py-3 font-semibold sm:px-6">Client</th>
                            <th class="px-4 py-3 font-semibold">Commande</th>
                            <th class="px-4 py-3 font-semibold">Date</th>
                            <th class="px-4 py-3 font-semibold">Total</th>
                            <th class="px-4 py-3 font-semibold">Statut</th>
                            <th class="px-5 py-3 sm:px-6"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($recentOrders as $order)
                            <tr class="transition hover:bg-sand-50/60">
                                <td class="px-5 py-3.5 sm:px-6">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-50 text-[10px] font-bold text-brand-800">
                                            {{ $order->user?->initials ?? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($order->customer_name, 0, 2)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-semibold text-stone-800">{{ $order->customer_name }}</p>
                                            <p class="truncate text-[10px] text-stone-400">{{ $order->customer_email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-medium text-stone-700 underline-offset-2 hover:text-brand-800 hover:underline">{{ $order->order_number }}</a>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-stone-500">{{ $order->created_at->translatedFormat('d M Y') }}</td>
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
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-xs text-stone-400">Aucune commande pour le moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="space-y-5 xl:col-span-4">
            <section class="relative overflow-hidden rounded-2xl bg-brand-950 p-6 text-sand-100 shadow-card">
                <div class="pointer-events-none absolute -right-12 -top-12 size-40 rounded-full bg-brand-700/40 blur-2xl"></div>
                <div class="relative">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-brand-300">Objectif du mois</p>
                            <p class="mt-1 font-display text-3xl font-semibold text-white">{{ number_format($revenueThisMonth, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                        </div>
                        <span class="rounded-full bg-white/10 px-2.5 py-1 text-[11px] font-semibold text-brand-200">{{ $goalProgress }} %</span>
                    </div>

                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">
                        <div class="h-full rounded-full bg-brand-400 transition-all" style="width: {{ $goalProgress }}%"></div>
                    </div>

                    <div class="mt-3 flex items-center justify-between text-[11px] text-sand-200/60">
                        <span>Objectif : {{ number_format($monthlyGoal, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                        <span>Reste {{ number_format($goalRemaining, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-3 border-t border-white/10 pt-4">
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.14em] text-sand-200/40">Commandes</p>
                            <p class="mt-1 text-lg font-semibold text-white">{{ number_format($totalOrders, 0, ',', ' ') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.14em] text-sand-200/40">Clients</p>
                            <p class="mt-1 text-lg font-semibold text-white">{{ number_format($totalCustomers, 0, ',', ' ') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display text-lg font-medium text-stone-900">Stock faible</h2>
                        <p class="text-[11px] text-stone-400">À réapprovisionner</p>
                    </div>
                    <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="text-[11px] font-semibold text-brand-800 underline-offset-2 hover:underline">Gérer</a>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($lowStockProducts as $product)
                        <div class="flex items-center gap-3">
                            <img src="{{ $product->image_url }}" alt="" class="size-9 shrink-0 rounded-lg object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-medium text-stone-800">{{ $product->name }}</p>
                                <p class="text-[10px] text-stone-400">{{ $product->sku }}</p>
                            </div>
                            <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $product->stock === 0 ? 'bg-rose-50 text-rose-700' : ($product->stock <= 5 ? 'bg-amber-50 text-amber-700' : 'bg-stone-100 text-stone-600') }}">
                                {{ $product->stock === 0 ? 'Épuisé' : $product->stock.' restants' }}
                            </span>
                        </div>
                    @empty
                        <div class="flex items-center gap-2 rounded-xl bg-emerald-50 p-3 text-[11px] text-emerald-700">
                            <x-icon name="check-circle" size="size-4" />
                            Tous les produits sont bien approvisionnés.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-12">
        <section class="overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-card xl:col-span-7">
            <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="font-display text-xl font-medium text-stone-900">Meilleures ventes</h2>
                    <p class="mt-0.5 text-[11px] text-stone-400">Top 5 des produits les plus vendus</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-brand-800 transition hover:text-brand-900">
                    Catalogue
                    <x-icon name="arrow-right" size="size-3" />
                </a>
            </div>

            <div class="divide-y divide-stone-100">
                @forelse ($topProducts as $index => $topProduct)
                    @php
                        $rawImage = $productImages[$topProduct->product_id] ?? null;
                        $imageUrl = $rawImage
                            ? (\Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://']) ? $rawImage : asset($rawImage))
                            : asset('images/product-placeholder.svg');
                        $sold = (int) $topProduct->sold;
                    @endphp
                    <div class="flex items-center gap-3 px-5 py-3.5 sm:px-6">
                        <span class="flex size-7 shrink-0 items-center justify-center rounded-lg text-[10px] font-bold {{ $index === 0 ? 'bg-amber-100 text-amber-800' : 'bg-stone-100 text-stone-500' }}">
                            {{ $index + 1 }}
                        </span>
                        <img src="{{ $imageUrl }}" alt="" class="size-10 shrink-0 rounded-lg object-cover">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-medium text-stone-800">{{ $topProduct->product_name }}</p>
                            <div class="mt-1.5 h-1 overflow-hidden rounded-full bg-stone-100">
                                <div class="h-full rounded-full bg-brand-500" style="width: {{ round(($sold / $maxSold) * 100) }}%"></div>
                            </div>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-xs font-semibold text-stone-900">{{ $sold }} vendus</p>
                            <p class="text-[10px] text-stone-400">{{ number_format((float) $topProduct->revenue, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-12 text-center text-xs text-stone-400">Aucune vente enregistrée pour le moment.</div>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-card xl:col-span-5">
            <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="font-display text-xl font-medium text-stone-900">Nouveaux clients</h2>
                    <p class="mt-0.5 text-[11px] text-stone-400">Dernières inscriptions</p>
                </div>
                <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-brand-800 transition hover:text-brand-900">
                    Tout voir
                    <x-icon name="arrow-right" size="size-3" />
                </a>
            </div>

            <div class="divide-y divide-stone-100">
                @forelse ($recentCustomers as $customer)
                    <a href="{{ route('admin.customers.show', $customer) }}" class="group flex items-center gap-3 px-5 py-3.5 transition hover:bg-sand-50/60 sm:px-6">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-50 text-[10px] font-bold text-brand-800">
                            {{ $customer->initials }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-semibold text-stone-800">{{ $customer->name }}</p>
                            <p class="truncate text-[10px] text-stone-400">{{ $customer->email }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-[11px] font-medium text-stone-700">{{ $customer->orders_count }} {{ $customer->orders_count > 1 ? 'commandes' : 'commande' }}</p>
                            <p class="text-[10px] text-stone-400">{{ $customer->created_at->translatedFormat('d M Y') }}</p>
                        </div>
                        <x-icon name="chevron-right" size="size-3.5" class="shrink-0 text-stone-300 transition group-hover:text-brand-700" />
                    </a>
                @empty
                    <div class="px-6 py-12 text-center text-xs text-stone-400">Aucun client inscrit pour le moment.</div>
                @endforelse
            </div>

            <div class="border-t border-stone-100 px-5 py-4 sm:px-6">
                <a href="{{ route('admin.customers.index') }}" class="flex items-center justify-between rounded-xl bg-sand-50 px-4 py-3 text-[11px] font-medium text-stone-600 transition hover:bg-sand-100 hover:text-brand-800">
                    <span>Gérer la base clients</span>
                    <x-icon name="arrow-right" size="size-3.5" />
                </a>
            </div>
        </section>
    </div>

    <script type="application/json" id="revenueChartData">@json($chart)</script>
    <script type="application/json" id="ordersStatusData">@json($ordersStatusChart)</script>
</x-layouts.admin>
