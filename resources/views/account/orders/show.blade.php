@php
    $statusSteps = [
        'pending' => 'Confirmée',
        'processing' => 'En préparation',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
    ];
    $currentStepIndex = array_search($order->status, array_keys($statusSteps), true);
    $currentStepIndex = $currentStepIndex === false ? 0 : $currentStepIndex;
@endphp

<x-layouts.store :title="'Commande '.$order->order_number">
    <div class="border-b border-stone-200/80 bg-sand-100/60">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <nav class="flex flex-wrap items-center gap-2 text-[11px] text-stone-500" aria-label="Fil d’Ariane">
                <a href="{{ route('home') }}" class="transition hover:text-brand-800">Accueil</a>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <a href="{{ route('account.index') }}" class="transition hover:text-brand-800">Mon compte</a>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <a href="{{ route('account.orders.index') }}" class="transition hover:text-brand-800">Mes commandes</a>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <span class="text-stone-800">{{ $order->order_number }}</span>
            </nav>
        </div>
    </div>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Commande</p>
                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px] font-medium ring-1 ring-inset {{ $order->status_color }}">
                        {{ $order->status_label }}
                    </span>
                </div>
                <h1 class="mt-2 font-display text-4xl font-medium tracking-tight text-stone-900 sm:text-5xl">{{ $order->order_number }}</h1>
                <p class="mt-2 text-sm text-stone-500">Passée le {{ $order->created_at->translatedFormat('d F Y à H:i') }}</p>
            </div>
            <a href="{{ route('account.orders.index') }}" class="inline-flex w-fit items-center gap-2 rounded-full border border-stone-200 bg-white px-5 py-2.5 text-xs font-semibold text-stone-700 transition hover:border-brand-400 hover:text-brand-800">
                <x-icon name="arrow-left" size="size-3.5" />
                Toutes mes commandes
            </a>
        </header>

        <div class="mt-8 grid gap-6 lg:grid-cols-[240px_1fr] lg:gap-8">
            <aside>
                <x-account.nav active="orders" class="lg:sticky lg:top-28" />
            </aside>

            <div class="space-y-5">
                <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card sm:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="font-display text-xl font-medium text-stone-900">Suivi de commande</h2>
                        @if ($order->status !== 'cancelled')
                            <p class="text-[11px] text-stone-400">
                                Livraison estimée le <span class="font-medium text-stone-700">{{ $order->created_at->copy()->addDays(3)->translatedFormat('d F Y') }}</span>
                            </p>
                        @endif
                    </div>

                    @if ($order->status === 'cancelled')
                        <div class="mt-5 flex items-start gap-3 rounded-xl bg-rose-50 p-4 text-xs text-rose-700">
                            <x-icon name="x" size="size-4" class="mt-0.5 shrink-0" />
                            <p>Cette commande a été annulée. Si vous avez été débité, le remboursement intervient sous 3 à 5 jours ouvrés. Contactez-nous pour toute question.</p>
                        </div>
                    @else
                        <ol class="mt-7 grid gap-4 sm:grid-cols-4 sm:gap-2">
                            @foreach ($statusSteps as $status => $label)
                                @php $isDone = $loop->index <= $currentStepIndex; @endphp
                                <li class="relative flex items-center gap-3 sm:flex-col sm:gap-2 sm:text-center">
                                    @if (! $loop->last)
                                        <span class="absolute left-3.5 top-7 h-full w-px bg-stone-200 sm:left-1/2 sm:top-4 sm:h-px sm:w-full {{ $isDone && $loop->index < $currentStepIndex ? 'bg-brand-600' : '' }}"></span>
                                    @endif
                                    <span class="relative z-10 flex size-7 shrink-0 items-center justify-center rounded-full text-[10px] font-bold {{ $isDone ? 'bg-brand-900 text-white' : 'bg-stone-100 text-stone-400' }}">
                                        @if ($isDone)
                                            <x-icon name="check" size="size-3.5" />
                                        @else
                                            {{ $loop->iteration }}
                                        @endif
                                    </span>
                                    <span class="text-[11px] font-medium {{ $isDone ? 'text-stone-900' : 'text-stone-400' }}">{{ $label }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                <div class="rounded-2xl border border-stone-200/80 bg-white shadow-card">
                    <div class="flex items-center justify-between border-b border-stone-100 px-6 py-4">
                        <h2 class="font-display text-xl font-medium text-stone-900">Articles commandés</h2>
                        <span class="text-[11px] text-stone-400">{{ $order->items->sum('quantity') }} {{ $order->items->sum('quantity') > 1 ? 'articles' : 'article' }}</span>
                    </div>
                    <div class="divide-y divide-stone-100">
                        @foreach ($order->items as $item)
                            <div class="flex items-center gap-4 p-4 sm:px-6">
                                @if ($item->product)
                                    <a href="{{ route('products.show', $item->product) }}" class="shrink-0 overflow-hidden rounded-xl bg-sand-100">
                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product_name }}" class="size-16 object-cover">
                                    </a>
                                @else
                                    <div class="flex size-16 shrink-0 items-center justify-center rounded-xl bg-sand-100 text-stone-400">
                                        <x-icon name="box" size="size-5" />
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-stone-900">{{ $item->product_name }}</p>
                                    <p class="mt-0.5 text-[11px] text-stone-400">Réf. {{ $item->product_sku }} · Quantité {{ $item->quantity }}</p>
                                    <p class="mt-1 text-[11px] text-stone-500">{{ number_format((float) $item->unit_price, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }} / unité</p>
                                </div>
                                <p class="text-sm font-semibold text-stone-900">{{ number_format((float) $item->line_total, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card">
                        <div class="flex items-center gap-2 text-brand-700">
                            <x-icon name="truck" size="size-4" />
                            <h3 class="text-xs font-semibold uppercase tracking-[0.14em]">Adresse de livraison</h3>
                        </div>
                        <address class="mt-3 text-sm not-italic leading-relaxed text-stone-600">
                            <span class="font-medium text-stone-900">{{ $order->customer_name }}</span><br>
                            {{ $order->shipping_address }}<br>
                            {{ $order->shipping_zip }} {{ $order->shipping_city }}<br>
                            {{ $order->shipping_country }}
                        </address>
                        @if ($order->customer_phone)
                            <p class="mt-2 text-xs text-stone-400">{{ $order->customer_phone }}</p>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card">
                        <div class="flex items-center gap-2 text-brand-700">
                            <x-icon name="credit-card" size="size-4" />
                            <h3 class="text-xs font-semibold uppercase tracking-[0.14em]">Paiement</h3>
                        </div>
                        <div class="mt-3 space-y-1.5 text-sm text-stone-600">
                            <p class="font-medium text-stone-900">{{ $order->payment_method_label }}</p>
                            <p>{{ $order->payment_status_label }}</p>
                            <p class="text-[11px] text-stone-400">Transaction simulée — aucun débit réel.</p>
                        </div>
                    </div>
                </div>

                @if ($order->notes)
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card">
                        <div class="flex items-center gap-2 text-brand-700">
                            <x-icon name="pencil" size="size-4" />
                            <h3 class="text-xs font-semibold uppercase tracking-[0.14em]">Instructions de livraison</h3>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-stone-600">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.store>
