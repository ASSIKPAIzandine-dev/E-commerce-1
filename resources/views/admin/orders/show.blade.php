@php
    $statusSteps = [
        'pending' => 'Confirmée',
        'processing' => 'En préparation',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
    ];
    $currentStepIndex = array_search($order->status, array_keys($statusSteps), true);
    $currentStepIndex = $currentStepIndex === false ? 0 : $currentStepIndex;

    $paymentColor = match ($order->payment_status) {
        'paid' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'refunded' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        default => 'bg-amber-50 text-amber-700 ring-amber-600/20',
    };
@endphp

<x-layouts.admin :title="'Commande '.$order->order_number">
    <x-admin.page-header
        :title="'Commande '.$order->order_number"
        :subtitle="'Passée le '.$order->created_at->translatedFormat('d F Y à H:i')"
    >
        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-medium ring-1 ring-inset {{ $order->status_color }}">
            {{ $order->status_label }}
        </span>
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
            <x-icon name="credit-card" size="size-3.5" />
            Imprimer
        </button>
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 rounded-full bg-stone-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-stone-800">
            <x-icon name="arrow-left" size="size-3.5" />
            Commandes
        </a>
    </x-admin.page-header>

    <div class="grid gap-5 xl:grid-cols-[1fr_360px]">
        <div class="space-y-5">
            @if ($order->status !== 'cancelled')
                <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-sm font-semibold text-stone-900">Suivi de la commande</h2>
                        <p class="text-[11px] text-stone-400">Dernière mise à jour : {{ $order->updated_at->translatedFormat('d M Y · H:i') }}</p>
                    </div>

                    <ol class="mt-6 grid gap-4 sm:grid-cols-4 sm:gap-2">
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
                </section>
            @else
                <div class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                    <x-icon name="x" size="size-4" class="mt-0.5 shrink-0" />
                    <p>Cette commande est annulée. Si un paiement a été encaissé, pensez à mettre à jour le statut du paiement en « Remboursée ».</p>
                </div>
            @endif

            <section class="overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-card">
                <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4 sm:px-6">
                    <div>
                        <h2 class="text-sm font-semibold text-stone-900">Articles commandés</h2>
                        <p class="mt-0.5 text-[11px] text-stone-400">{{ $order->items->sum('quantity') }} {{ $order->items->sum('quantity') > 1 ? 'articles' : 'article' }}</p>
                    </div>
                    <span class="rounded-full bg-sand-50 px-2.5 py-1 text-[10px] font-medium text-stone-500">Réf. {{ $order->order_number }}</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-stone-100 bg-sand-50/60 text-[10px] uppercase tracking-[0.12em] text-stone-400">
                                <th class="px-5 py-3 font-semibold sm:px-6">Produit</th>
                                <th class="px-4 py-3 font-semibold">Prix unitaire</th>
                                <th class="px-4 py-3 font-semibold">Qté</th>
                                <th class="px-5 py-3 text-right font-semibold sm:px-6">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-5 py-3.5 sm:px-6">
                                        <div class="flex items-center gap-3">
                                            @if ($item->product)
                                                <img src="{{ $item->product->image_url }}" alt="" class="size-10 shrink-0 rounded-lg object-cover">
                                            @else
                                                <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-sand-100 text-stone-400">
                                                    <x-icon name="box" size="size-4" />
                                                </span>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="truncate text-xs font-medium text-stone-800">{{ $item->product_name }}</p>
                                                <p class="text-[10px] text-stone-400">{{ $item->product_sku }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-stone-600">{{ number_format((float) $item->unit_price, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</td>
                                    <td class="px-4 py-3.5 text-xs text-stone-600">× {{ $item->quantity }}</td>
                                    <td class="px-5 py-3.5 text-right text-xs font-semibold text-stone-900 sm:px-6">{{ number_format((float) $item->line_total, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-stone-100 bg-sand-50/40 px-5 py-4 sm:px-6">
                    <div class="ml-auto max-w-xs space-y-2 text-xs">
                        <div class="flex items-center justify-between text-stone-500">
                            <span>Sous-total</span>
                            <span class="font-medium text-stone-800">{{ number_format((float) $order->subtotal, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-stone-500">
                            <span>Livraison</span>
                            @if ((float) $order->shipping_fee > 0)
                                <span class="font-medium text-stone-800">{{ number_format((float) $order->shipping_fee, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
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
                        <div class="flex items-baseline justify-between border-t border-stone-200 pt-2.5">
                            <span class="text-sm font-medium text-stone-700">Total</span>
                            <span class="font-display text-xl font-semibold text-stone-900">{{ number_format((float) $order->total, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                        </div>
                    </div>
                </div>
            </section>

            @if ($order->notes)
                <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card sm:p-6">
                    <div class="flex items-center gap-2 text-brand-700">
                        <x-icon name="pencil" size="size-4" />
                        <h2 class="text-xs font-semibold uppercase tracking-[0.14em]">Instructions de livraison</h2>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-stone-600">{{ $order->notes }}</p>
                </section>
            @endif
        </div>

        <aside class="space-y-5">
            <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                <h2 class="text-sm font-semibold text-stone-900">Mettre à jour</h2>
                <p class="mt-0.5 text-[11px] text-stone-400">Statut de la commande et du paiement.</p>

                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status" class="text-xs font-medium text-stone-700">Statut de la commande</label>
                        <select id="status" name="status" class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5 text-xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15">
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $order->status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="payment_status" class="text-xs font-medium text-stone-700">Statut du paiement</label>
                        <select id="payment_status" name="payment_status" class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5 text-xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15">
                            @foreach ($paymentStatuses as $value => $label)
                                <option value="{{ $value }}" @selected(old('payment_status', $order->payment_status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('payment_status') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-800">
                        <x-icon name="check" size="size-3.5" />
                        Enregistrer
                    </button>
                </form>
            </section>

            <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-stone-900">Client</h2>
                    @if ($order->user)
                        <a href="{{ route('admin.customers.show', $order->user) }}" class="text-[11px] font-semibold text-brand-800 underline-offset-2 hover:underline">Profil</a>
                    @endif
                </div>

                <div class="mt-4 flex items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-bold text-brand-800">
                        {{ $order->user?->initials ?? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($order->customer_name, 0, 2)) }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-semibold text-stone-800">{{ $order->customer_name }}</p>
                        <p class="truncate text-[10px] text-stone-400">{{ $order->user ? 'Compte client' : 'Commande invitée' }}</p>
                    </div>
                </div>

                <div class="mt-4 space-y-2.5 border-t border-stone-100 pt-4 text-[11px]">
                    <a href="mailto:{{ $order->customer_email }}" class="flex items-center gap-2 text-stone-600 transition hover:text-brand-800">
                        <x-icon name="mail" size="size-3.5" class="text-stone-400" />
                        <span class="truncate">{{ $order->customer_email }}</span>
                    </a>
                    @if ($order->customer_phone)
                        <a href="tel:{{ str_replace(' ', '', $order->customer_phone) }}" class="flex items-center gap-2 text-stone-600 transition hover:text-brand-800">
                            <x-icon name="phone" size="size-3.5" class="text-stone-400" />
                            {{ $order->customer_phone }}
                        </a>
                    @endif
                </div>
            </section>

            <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                <div class="flex items-center gap-2 text-brand-700">
                    <x-icon name="truck" size="size-4" />
                    <h2 class="text-xs font-semibold uppercase tracking-[0.14em]">Livraison</h2>
                </div>
                <address class="mt-3 text-xs not-italic leading-relaxed text-stone-600">
                    <span class="font-medium text-stone-900">{{ $order->customer_name }}</span><br>
                    {{ $order->shipping_address }}<br>
                    {{ $order->shipping_zip }} {{ $order->shipping_city }}<br>
                    {{ $order->shipping_country }}
                </address>
            </section>

            <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                <div class="flex items-center gap-2 text-brand-700">
                    <x-icon name="credit-card" size="size-4" />
                    <h2 class="text-xs font-semibold uppercase tracking-[0.14em]">Paiement</h2>
                </div>
                <div class="mt-3 space-y-2 text-xs text-stone-600">
                    <p class="font-medium text-stone-900">{{ $order->payment_method_label }}</p>
                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium ring-1 ring-inset {{ $paymentColor }}">
                        {{ $order->payment_status_label }}
                    </span>
                    <p class="text-[10px] text-stone-400">Transaction simulée — aucun débit réel.</p>
                </div>
            </section>
        </aside>
    </div>
</x-layouts.admin>
