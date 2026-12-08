@php
    $shippingThreshold = (float) $storeSettings['free_shipping_threshold'];
    $remainingForFreeShipping = max(0, $shippingThreshold - $summary['subtotal']);
    $shippingProgress = $shippingThreshold > 0 ? min(100, (int) round(($summary['subtotal'] / $shippingThreshold) * 100)) : 100;
@endphp
    <section id="cart-content" class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Votre sélection</p>
                <h1 class="mt-2 font-display text-4xl font-medium tracking-tight text-stone-900 sm:text-5xl">Mon panier</h1>
            </div>
            @if ($items->isNotEmpty())
                <p class="text-sm text-stone-500">{{ $summary['count'] }} {{ $summary['count'] > 1 ? 'articles' : 'article' }}</p>
            @endif
        </header>

        @if ($items->isEmpty())
            <div class="mt-10 flex flex-col items-center justify-center rounded-[2rem] border border-dashed border-stone-300 bg-white/60 px-6 py-20 text-center">
                <span class="flex size-16 items-center justify-center rounded-full bg-sand-100 text-stone-400">
                    <x-icon name="shopping-bag" size="size-7" />
                </span>
                <h2 class="mt-6 font-display text-3xl font-medium text-stone-900">Votre panier est vide</h2>
                <p class="mt-2 max-w-sm text-sm leading-relaxed text-stone-500">
                    Explorez notre sélection de pièces essentielles et trouvez celles qui vous accompagneront longtemps.
                </p>
                <a href="{{ route('shop.index') }}" class="mt-7 inline-flex items-center gap-2 rounded-full bg-brand-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-800">
                    Découvrir la boutique
                    <x-icon name="arrow-right" size="size-4" />
                </a>
            </div>
        @else
            <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px] lg:gap-10">
                <div class="space-y-4">
                    <div class="rounded-2xl border border-stone-200/80 bg-white shadow-card">
                        @foreach ($items as $item)
                            @php $product = $item['product']; @endphp
                            <div class="flex gap-4 border-b border-stone-100 p-4 last:border-0 sm:gap-5 sm:p-5">
                                <a href="{{ route('products.show', $product) }}" class="shrink-0 overflow-hidden rounded-xl bg-sand-100">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="size-24 object-cover sm:size-28">
                                </a>

                                <div class="flex min-w-0 flex-1 flex-col">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-[10px] font-medium uppercase tracking-[0.14em] text-stone-400">{{ $product->category?->name }}</p>
                                            <h2 class="mt-1 truncate text-sm font-medium text-stone-900 sm:text-base">
                                                <a href="{{ route('products.show', $product) }}" class="transition hover:text-brand-800">{{ $product->name }}</a>
                                            </h2>
                                            <p class="mt-1 text-[11px] text-stone-400">Réf. {{ $product->sku }}</p>
                                        </div>

                                        <form method="POST" action="{{ route('cart.remove', $product) }}" data-cart-form>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex size-8 items-center justify-center rounded-full text-stone-400 transition hover:bg-rose-50 hover:text-rose-600" aria-label="Retirer {{ $product->name }}">
                                                <x-icon name="trash" size="size-4" />
                                            </button>
                                        </form>
                                    </div>

                                    <div class="mt-auto flex flex-wrap items-end justify-between gap-3 pt-3">
                                        <form method="POST" action="{{ route('cart.update', $product) }}" class="flex items-center gap-2" data-cart-form data-cart-auto-submit>
                                            @csrf
                                            @method('PATCH')
                                            <label for="quantity-{{ $product->id }}" class="sr-only">Quantité</label>
                                            <select
                                                id="quantity-{{ $product->id }}"
                                                name="quantity"
                                                class="rounded-full border border-stone-200 bg-white py-1.5 pl-3 pr-7 text-xs font-medium text-stone-700 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                            >
                                                @for ($quantity = 1; $quantity <= min(10, max(1, $product->stock)); $quantity++)
                                                    <option value="{{ $quantity }}" @selected($quantity === $item['quantity'])>{{ $quantity }}</option>
                                                @endfor
                                            </select>
                                            <span class="text-[11px] text-stone-400">{{ number_format((float) $product->price, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }} / unité</span>
                                        </form>

                                        <p class="text-sm font-semibold text-stone-900">{{ number_format($item['line_total'], 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex flex-col gap-3 rounded-2xl border border-stone-200/80 bg-white/60 p-4 text-xs text-stone-500 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 font-medium text-stone-600 transition hover:text-brand-800">
                            <x-icon name="arrow-left" size="size-3.5" />
                            Continuer mes achats
                        </a>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="shield" size="size-3.5" class="text-brand-700" />
                            Paiement 100 % sécurisé
                        </span>
                    </div>
                </div>

                <aside class="lg:sticky lg:top-28 lg:h-fit">
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card">
                        <h2 class="font-display text-xl font-medium text-stone-900">Récapitulatif</h2>

                        <div class="mt-4 rounded-xl bg-sand-50 p-4">
                            @if ($remainingForFreeShipping > 0)
                                <p class="text-xs text-stone-600">
                                    Plus que <span class="font-semibold text-brand-800">{{ number_format($remainingForFreeShipping, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span> pour la livraison offerte.
                                </p>
                            @else
                                <p class="flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                                    <x-icon name="check-circle" size="size-4" />
                                    Votre livraison est offerte.
                                </p>
                            @endif
                            <div class="mt-2.5 h-1.5 overflow-hidden rounded-full bg-stone-200">
                                <div class="h-full rounded-full bg-brand-600 transition-all" style="width: {{ $shippingProgress }}%"></div>
                            </div>
                        </div>

                        <div class="mt-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between text-stone-600">
                                <span>Sous-total</span>
                                <span class="font-medium text-stone-900">{{ number_format($summary['subtotal'], 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-stone-600">
                                <span>Livraison</span>
                                @if ($summary['shipping'] > 0)
                                    <span class="font-medium text-stone-900">{{ number_format($summary['shipping'], 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                                @else
                                    <span class="font-medium text-emerald-700">Offerte</span>
                                @endif
                            </div>
                            @if ($summary['discount'] > 0)
                                <div class="flex items-center justify-between text-brand-700">
                                    <span class="inline-flex items-center gap-1.5">
                                        <x-icon name="tag" size="size-3.5" />
                                        Remise {{ $summary['promo'] }}
                                    </span>
                                    <span class="font-medium">−{{ number_format($summary['discount'], 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="mt-5 border-t border-stone-200 pt-4">
                            <div class="flex items-baseline justify-between">
                                <span class="text-sm font-medium text-stone-700">Total</span>
                                <div class="text-right">
                                    <p class="font-display text-2xl font-semibold text-stone-900">{{ number_format($summary['total'], 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                                    <p class="text-[10px] text-stone-400">TVA incluse</p>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-full bg-brand-900 text-sm font-semibold text-white shadow-lg shadow-brand-900/15 transition hover:bg-brand-800">
                            Passer commande
                            <x-icon name="arrow-right" size="size-4" />
                        </a>

                        <div class="mt-5 border-t border-stone-100 pt-5">
                            @if ($summary['promo'])
                                <div class="flex items-center justify-between rounded-xl bg-brand-50 px-3 py-2.5">
                                    <span class="inline-flex items-center gap-2 text-xs font-medium text-brand-800">
                                        <x-icon name="tag" size="size-3.5" />
                                        {{ $summary['promo'] }} appliqué
                                    </span>
                                    <form method="POST" action="{{ route('cart.promo.remove') }}" data-cart-form>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[11px] text-stone-500 underline-offset-2 transition hover:text-rose-600 hover:underline">Retirer</button>
                                    </form>
                                </div>
                            @else
                                <form method="POST" action="{{ route('cart.promo') }}" class="space-y-2" data-cart-form>
                                    @csrf
                                    <label for="promo-code" class="text-[11px] font-medium text-stone-500">Un code promotionnel ?</label>
                                    <div class="flex gap-2">
                                        <input
                                            id="promo-code"
                                            type="text"
                                            name="code"
                                            placeholder="BIENVENUE10"
                                            class="min-w-0 flex-1 rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs uppercase placeholder:normal-case placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                        >
                                        <button type="submit" class="rounded-xl border border-stone-200 px-3 py-2 text-xs font-semibold text-stone-700 transition hover:border-brand-400 hover:text-brand-800">Appliquer</button>
                                    </div>
                                    @error('code')
                                        <p class="text-[11px] text-rose-600">{{ $message }}</p>
                                    @enderror
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 space-y-2.5 rounded-2xl border border-stone-200/80 bg-white/60 p-4 text-[11px] text-stone-500">
                        <p class="flex items-center gap-2">
                            <x-icon name="truck" size="size-4" class="text-brand-700" />
                            Expédition sous 24 h ouvrées
                        </p>
                        <p class="flex items-center gap-2">
                            <x-icon name="refresh" size="size-4" class="text-brand-700" />
                            Retours gratuits sous 30 jours
                        </p>
                        <p class="flex items-center gap-2">
                            <x-icon name="phone" size="size-4" class="text-brand-700" />
                            Service client à votre écoute
                        </p>
                    </div>
                </aside>
            </div>
        @endif
    </section>
