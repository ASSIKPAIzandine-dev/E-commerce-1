@php
    $statusSteps = [
        'pending' => 'Commande confirmée',
        'processing' => 'En préparation',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
    ];
    $currentStepIndex = array_search($order->status, array_keys($statusSteps), true);
    $currentStepIndex = $currentStepIndex === false ? 0 : $currentStepIndex;
@endphp

<x-layouts.store :title="'Commande '.$order->order_number">
    <section class="relative overflow-hidden border-b border-stone-200/80 bg-gradient-to-b from-brand-50 to-sand-50">
        <div class="pointer-events-none absolute -right-24 -top-24 size-72 rounded-full bg-brand-200/40 blur-3xl"></div>

        <div class="relative mx-auto max-w-4xl px-4 py-16 text-center sm:px-6 lg:py-20">
            <span class="mx-auto flex size-16 items-center justify-center rounded-full bg-brand-900 text-white shadow-lg shadow-brand-900/20">
                <x-icon name="check" size="size-8" />
            </span>
            <p class="mt-6 text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Merci pour votre confiance</p>
            <h1 class="mt-3 font-display text-4xl font-medium tracking-tight text-stone-900 sm:text-5xl">Votre commande est confirmée</h1>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-stone-600">
                Un e-mail de confirmation vient d’être envoyé à <span class="font-medium text-stone-900">{{ $order->customer_email }}</span>.
                Nous préparons votre colis avec soin.
            </p>

            <div class="mx-auto mt-8 inline-flex flex-wrap items-center justify-center gap-4 rounded-2xl border border-stone-200/80 bg-white/80 px-6 py-4 shadow-sm backdrop-blur">
                <div class="text-left">
                    <p class="text-[10px] uppercase tracking-[0.16em] text-stone-400">Numéro de commande</p>
                    <p class="text-sm font-semibold text-stone-900">{{ $order->order_number }}</p>
                </div>
                <span class="hidden h-8 w-px bg-stone-200 sm:block"></span>
                <div class="text-left">
                    <p class="text-[10px] uppercase tracking-[0.16em] text-stone-400">Date</p>
                    <p class="text-sm font-semibold text-stone-900">{{ $order->created_at->translatedFormat('d F Y') }}</p>
                </div>
                <span class="hidden h-8 w-px bg-stone-200 sm:block"></span>
                <div class="text-left">
                    <p class="text-[10px] uppercase tracking-[0.16em] text-stone-400">Total</p>
                    <p class="text-sm font-semibold text-stone-900">{{ number_format((float) $order->total, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <div class="grid gap-8 lg:grid-cols-[1fr_360px] lg:gap-10">
            <div class="space-y-5">
                <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card sm:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="font-display text-xl font-medium text-stone-900">Suivi de commande</h2>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-medium ring-1 ring-inset {{ $order->status_color }}">
                            {{ $order->status_label }}
                        </span>
                    </div>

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

                    @if ($order->status === 'cancelled')
                        <p class="mt-5 rounded-xl bg-rose-50 p-3 text-xs text-rose-700">Cette commande a été annulée. Contactez-nous si vous avez la moindre question.</p>
                    @else
                        <p class="mt-5 rounded-xl bg-sand-50 p-3 text-xs text-stone-500">
                            Livraison estimée : <span class="font-medium text-stone-800">{{ $order->created_at->copy()->addDays(3)->translatedFormat('d F') }}</span> · Expédition depuis Lomé.
                        </p>
                    @endif
                </div>

                <div class="rounded-2xl border border-stone-200/80 bg-white shadow-card">
                    <div class="border-b border-stone-100 px-6 py-4">
                        <h2 class="font-display text-xl font-medium text-stone-900">Vos articles</h2>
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
                            <h3 class="text-xs font-semibold uppercase tracking-[0.14em]">Livraison</h3>
                        </div>
                        <address class="mt-3 text-sm not-italic leading-relaxed text-stone-600">
                            <span class="font-medium text-stone-900">{{ $order->customer_name }}</span><br>
                            {{ $order->shipping_address }}<br>
                            {{ $order->shipping_zip }} {{ $order->shipping_city }}<br>
                            {{ $order->shipping_country }}
                        </address>
                    </div>

                    <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card">
                        <div class="flex items-center gap-2 text-brand-700">
                            <x-icon name="credit-card" size="size-4" />
                            <h3 class="text-xs font-semibold uppercase tracking-[0.14em]">Paiement</h3>
                        </div>
                        <div class="mt-3 space-y-1.5 text-sm text-stone-600">
                            <p class="font-medium text-stone-900">{{ $order->payment_method_label }}</p>
                            @if ($order->payment_method === 'mobile_money')
                                <p>Envoyé au compte Mobile Money : {{ \App\Support\Settings::get('store_phone') }}</p>
                            @endif
                            <p>{{ $order->payment_status_label }}</p>
                            <p class="text-[11px] text-stone-400">Transaction simulée — aucun débit réel.</p>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-28 lg:h-fit">
                <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card">
                    <h2 class="font-display text-xl font-medium text-stone-900">Récapitulatif</h2>
                    <div class="mt-4 space-y-2.5 text-sm">
                        <div class="flex items-center justify-between text-stone-600">
                            <span>Sous-total</span>
                            <span class="font-medium text-stone-900">{{ number_format((float) $order->subtotal, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-stone-600">
                            <span>Livraison</span>
                            @if ((float) $order->shipping_fee > 0)
                                <span class="font-medium text-stone-900">{{ number_format((float) $order->shipping_fee, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                            @else
                                <span class="font-medium text-emerald-700">Offerte</span>
                            @endif
                        </div>
                        @if ((float) $order->discount > 0)
                            <div class="flex items-center justify-between text-brand-700">
                                <span>Remise</span>
                                <span class="font-medium">−{{ number_format((float) $order->discount, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="mt-4 flex items-baseline justify-between border-t border-stone-200 pt-4">
                        <span class="text-sm font-medium text-stone-700">Total</span>
                        <p class="font-display text-2xl font-semibold text-stone-900">{{ number_format((float) $order->total, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                    </div>

                    <a href="{{ route('shop.index') }}" class="mt-5 flex h-11 w-full items-center justify-center gap-2 rounded-full bg-brand-900 text-sm font-semibold text-white transition hover:bg-brand-800">
                        Continuer mes achats
                        <x-icon name="arrow-right" size="size-4" />
                    </a>

                    @auth
                        @if ($order->user_id === auth()->id())
                            <a href="{{ route('account.orders.show', $order) }}" class="mt-2 flex h-11 w-full items-center justify-center gap-2 rounded-full border border-stone-200 text-sm font-medium text-stone-700 transition hover:border-brand-400 hover:text-brand-800">
                                Voir dans mon compte
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="rounded-2xl bg-brand-950 p-6 text-sand-100">
                    <x-icon name="phone" size="size-5" class="text-brand-300" />
                    <p class="mt-3 text-sm font-medium text-white">Une question ?</p>
                    <p class="mt-1.5 text-xs leading-relaxed text-sand-200/65">Notre service client vous répond sous 24 heures ouvrées.</p>
                    <a href="{{ route('pages.contact') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-brand-300 transition hover:text-white">
                        Contacter l’équipe
                        <x-icon name="arrow-right" size="size-3.5" />
                    </a>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.store>
