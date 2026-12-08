@php
    $inputClass = 'mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-800 placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15';
    $labelClass = 'text-xs font-medium text-stone-700';
    $errorClass = 'mt-1.5 text-[11px] text-rose-600';
@endphp

<x-layouts.store title="Finaliser ma commande">
    <div class="border-b border-stone-200/80 bg-sand-100/60">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-[11px] text-stone-500" aria-label="Fil d’Ariane">
                <a href="{{ route('home') }}" class="transition hover:text-brand-800">Accueil</a>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <a href="{{ route('cart.index') }}" class="transition hover:text-brand-800">Panier</a>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <span class="text-stone-800">Commande</span>
            </nav>
        </div>
    </div>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <header class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Dernière étape</p>
                <h1 class="mt-2 font-display text-4xl font-medium tracking-tight text-stone-900 sm:text-5xl">Finaliser ma commande</h1>
            </div>

            <ol class="flex items-center gap-2 text-[11px] text-stone-400">
                <li class="flex items-center gap-2">
                    <span class="flex size-5 items-center justify-center rounded-full bg-brand-100 text-[10px] font-bold text-brand-800">
                        <x-icon name="check" size="size-3" />
                    </span>
                    Panier
                </li>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <li class="flex items-center gap-2 font-semibold text-stone-900">
                    <span class="flex size-5 items-center justify-center rounded-full bg-brand-900 text-[10px] font-bold text-white">2</span>
                    Livraison & paiement
                </li>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <li class="flex items-center gap-2">
                    <span class="flex size-5 items-center justify-center rounded-full bg-stone-200 text-[10px] font-bold text-stone-500">3</span>
                    Confirmation
                </li>
            </ol>
        </header>

        @if ($errors->any())
            <div class="mt-8 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                <x-icon name="x" size="size-4" class="mt-0.5 shrink-0" />
                <div>
                    <p class="font-medium">Quelques informations sont à compléter.</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid gap-8 lg:grid-cols-[1fr_390px] lg:gap-10" x-data="{
            method: @js(old('payment_method', 'card')),
            city: @js(old('shipping_city', '')),
            country: @js(old('shipping_country', 'Togo')),
        }">
            @csrf

            <div class="space-y-5">
                <section class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card sm:p-7">
                    <div class="flex items-center gap-3">
                        <span class="flex size-8 items-center justify-center rounded-full bg-brand-50 text-xs font-bold text-brand-800">1</span>
                        <div>
                            <h2 class="font-display text-xl font-medium text-stone-900">Coordonnées</h2>
                            <p class="text-[11px] text-stone-400">Pour vous tenir informé de votre commande.</p>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="customer_name" class="{{ $labelClass }}">Nom complet <span class="text-rose-500">*</span></label>
                            <input
                                id="customer_name"
                                type="text"
                                name="customer_name"
                                value="{{ old('customer_name', auth()->user()?->name) }}"
                                autocomplete="name"
                                class="{{ $inputClass }}"
                                required
                            >
                            @error('customer_name') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="customer_email" class="{{ $labelClass }}">Adresse e-mail <span class="text-rose-500">*</span></label>
                            <input
                                id="customer_email"
                                type="email"
                                name="customer_email"
                                value="{{ old('customer_email', auth()->user()?->email) }}"
                                autocomplete="email"
                                class="{{ $inputClass }}"
                                required
                            >
                            @error('customer_email') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="{{ $labelClass }}">Téléphone</label>
                            <input
                                id="customer_phone"
                                type="tel"
                                name="customer_phone"
                                value="{{ old('customer_phone', auth()->user()?->phone) }}"
                                autocomplete="tel"
                                class="{{ $inputClass }}"
                                placeholder="06 12 34 56 78"
                            >
                            @error('customer_phone') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card sm:p-7">
                    <div class="flex items-center gap-3">
                        <span class="flex size-8 items-center justify-center rounded-full bg-brand-50 text-xs font-bold text-brand-800">2</span>
                        <div>
                            <h2 class="font-display text-xl font-medium text-stone-900">Livraison</h2>
                            <p class="text-[11px] text-stone-400">Expédition sous 24 h ouvrées.</p>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-6">
                        <div class="sm:col-span-6">
                            <label for="shipping_address" class="{{ $labelClass }}">Adresse <span class="text-rose-500">*</span></label>
                            <input
                                id="shipping_address"
                                type="text"
                                name="shipping_address"
                                value="{{ old('shipping_address') }}"
                                autocomplete="street-address"
                                class="{{ $inputClass }}"
                                placeholder="12 rue du Commerce"
                                required
                            >
                            @error('shipping_address') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="shipping_zip" class="{{ $labelClass }}">Code postal <span class="text-rose-500">*</span></label>
                            <input
                                id="shipping_zip"
                                type="text"
                                name="shipping_zip"
                                value="{{ old('shipping_zip') }}"
                                autocomplete="postal-code"
                                class="{{ $inputClass }}"
                                placeholder="75015"
                                required
                            >
                            @error('shipping_zip') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="shipping_city" class="{{ $labelClass }}">Ville <span class="text-rose-500">*</span></label>
                            <select
                                id="shipping_city"
                                name="shipping_city"
                                x-model="city"
                                @change="country = $event.target.selectedOptions[0]?.dataset.country || country"
                                class="{{ $inputClass }}"
                                required
                            >
                                <option value="">Choisir une ville</option>
                                @foreach ($citiesByCountry as $cityCountry => $cities)
                                    <optgroup label="{{ $cityCountry }}">
                                        @foreach ($cities as $city)
                                            <option value="{{ $city }}" data-country="{{ $cityCountry }}" @selected(old('shipping_city') === $city)>{{ $city }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('shipping_city') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-6">
                            <label for="shipping_country" class="{{ $labelClass }}">Pays <span class="text-rose-500">*</span></label>
                            <select id="shipping_country" name="shipping_country" x-model="country" class="{{ $inputClass }}" required>
                                @foreach ($countries as $country)
                                    <option value="{{ $country }}" @selected(old('shipping_country', 'Togo') === $country)>{{ $country }}</option>
                                @endforeach
                            </select>
                            @error('shipping_country') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card sm:p-7">
                    <div class="flex items-center gap-3">
                        <span class="flex size-8 items-center justify-center rounded-full bg-brand-50 text-xs font-bold text-brand-800">3</span>
                        <div>
                            <h2 class="font-display text-xl font-medium text-stone-900">Paiement</h2>
                            <p class="text-[11px] text-stone-400">Environnement de démonstration — aucun débit réel.</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-3">
                        <label
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                            x-bind:class="method === 'card' ? 'border-brand-600 bg-brand-50/40 ring-1 ring-brand-600' : 'border-stone-200 hover:border-stone-300'"
                        >
                            <input type="radio" name="payment_method" value="card" x-model="method" class="mt-1 text-brand-700 focus:ring-brand-600">
                            <span class="flex-1">
                                <span class="block text-sm font-medium text-stone-900">Carte bancaire</span>
                                <span class="mt-0.5 block text-[11px] text-stone-500">Visa, Mastercard, American Express</span>
                            </span>
                            <x-icon name="credit-card" size="size-5" class="mt-0.5 text-stone-400" />
                        </label>

                        <label
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                            x-bind:class="method === 'paypal' ? 'border-brand-600 bg-brand-50/40 ring-1 ring-brand-600' : 'border-stone-200 hover:border-stone-300'"
                        >
                            <input type="radio" name="payment_method" value="paypal" x-model="method" class="mt-1 text-brand-700 focus:ring-brand-600">
                            <span class="flex-1">
                                <span class="block text-sm font-medium text-stone-900">PayPal</span>
                                <span class="mt-0.5 block text-[11px] text-stone-500">Paiement en 4 fois sans frais disponible</span>
                            </span>
                            <span class="text-xs font-bold italic text-[#003087]">PayPal</span>
                        </label>

                        <label
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                            x-bind:class="method === 'mobile_money' ? 'border-brand-600 bg-brand-50/40 ring-1 ring-brand-600' : 'border-stone-200 hover:border-stone-300'"
                        >
                            <input type="radio" name="payment_method" value="mobile_money" x-model="method" class="mt-1 text-brand-700 focus:ring-brand-600">
                            <span class="flex-1">
                                <span class="block text-sm font-medium text-stone-900">Mobile Money</span>
                                <span class="mt-0.5 block text-[11px] text-stone-500">Paiement via Mobile Money — envoi au compte {{ \App\Support\Settings::get('store_phone') }}</span>
                            </span>
                            <x-icon name="phone" size="size-5" class="mt-0.5 text-stone-400" />
                        </label>

                        <label
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                            x-bind:class="method === 'cod' ? 'border-brand-600 bg-brand-50/40 ring-1 ring-brand-600' : 'border-stone-200 hover:border-stone-300'"
                        >
                            <input type="radio" name="payment_method" value="cod" x-model="method" class="mt-1 text-brand-700 focus:ring-brand-600">
                            <span class="flex-1">
                                <span class="block text-sm font-medium text-stone-900">Paiement à la livraison</span>
                                <span class="mt-0.5 block text-[11px] text-stone-500">Réglez en espèces ou par carte au livreur</span>
                            </span>
                            <x-icon name="banknotes" size="size-5" class="mt-0.5 text-stone-400" />
                        </label>
                    </div>

                    <div x-show="method === 'card'" x-cloak x-transition class="mt-5 rounded-xl border border-stone-200 bg-sand-50/70 p-4">
                        <p class="flex items-center gap-2 text-[11px] text-stone-500">
                            <x-icon name="shield" size="size-3.5" class="text-brand-700" />
                            Paiement simulé : aucune information bancaire n’est enregistrée ni débitée.
                        </p>
                        <div class="mt-3 grid gap-3 sm:grid-cols-6">
                            <div class="sm:col-span-6">
                                <label for="card_number" class="text-[11px] font-medium text-stone-600">Numéro de carte</label>
                                <input id="card_number" type="text" name="card_number" inputmode="numeric" placeholder="4242 4242 4242 4242" class="mt-1 w-full rounded-lg border border-stone-200 bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15">
                            </div>
                            <div class="sm:col-span-3">
                                <label for="card_expiry" class="text-[11px] font-medium text-stone-600">Expiration</label>
                                <input id="card_expiry" type="text" name="card_expiry" placeholder="12/28" class="mt-1 w-full rounded-lg border border-stone-200 bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15">
                            </div>
                            <div class="sm:col-span-3">
                                <label for="card_cvc" class="text-[11px] font-medium text-stone-600">CVC</label>
                                <input id="card_cvc" type="text" name="card_cvc" placeholder="123" class="mt-1 w-full rounded-lg border border-stone-200 bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15">
                            </div>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="notes" class="{{ $labelClass }}">Instructions de livraison (facultatif)</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                            class="{{ $inputClass }}"
                            placeholder="Code d’entrée, étage, préférence de livraison…"
                        >{{ old('notes') }}</textarea>
                        @error('notes') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>
                </section>

                <div class="flex flex-col gap-3 rounded-2xl border border-stone-200/80 bg-white/60 p-4 text-[11px] text-stone-500 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-2 font-medium text-stone-600 transition hover:text-brand-800">
                        <x-icon name="arrow-left" size="size-3.5" />
                        Retour au panier
                    </a>
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="shield" size="size-3.5" class="text-brand-700" />
                        Vos données sont protégées et cryptées
                    </span>
                </div>
            </div>

            <aside class="lg:sticky lg:top-28 lg:h-fit">
                <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display text-xl font-medium text-stone-900">Votre commande</h2>
                        <a href="{{ route('cart.index') }}" class="text-[11px] font-medium text-brand-800 underline-offset-2 hover:underline">Modifier</a>
                    </div>

                    <div class="mt-4 divide-y divide-stone-100">
                        @foreach ($items as $item)
                            <div class="flex items-center gap-3 py-3">
                                <div class="relative shrink-0">
                                    <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}" class="size-14 rounded-xl object-cover">
                                    <span class="absolute -right-1.5 -top-1.5 flex size-5 items-center justify-center rounded-full bg-brand-900 text-[10px] font-bold text-white">{{ $item['quantity'] }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-medium text-stone-800">{{ $item['product']->name }}</p>
                                    <p class="mt-0.5 text-[11px] text-stone-400">{{ number_format((float) $item['product']->price, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                                </div>
                                <p class="text-xs font-semibold text-stone-900">{{ number_format($item['line_total'], 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 space-y-2.5 border-t border-stone-100 pt-4 text-sm">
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
                                    {{ $summary['promo'] }}
                                </span>
                                <span class="font-medium">−{{ number_format($summary['discount'], 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 flex items-baseline justify-between border-t border-stone-200 pt-4">
                        <span class="text-sm font-medium text-stone-700">Total</span>
                        <div class="text-right">
                            <p class="font-display text-2xl font-semibold text-stone-900">{{ number_format($summary['total'], 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                            <p class="text-[10px] text-stone-400">TVA incluse</p>
                        </div>
                    </div>

                    <button type="submit" class="mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-full bg-brand-900 text-sm font-semibold text-white shadow-lg shadow-brand-900/15 transition hover:bg-brand-800">
                        Confirmer la commande
                        <x-icon name="arrow-right" size="size-4" />
                    </button>

                    <div class="mt-4 space-y-2 text-[10px] text-stone-400">
                        <p class="flex items-center gap-1.5">
                            <x-icon name="check-circle" size="size-3.5" class="text-brand-600" />
                            En confirmant, vous acceptez nos conditions de vente.
                        </p>
                        <p class="flex items-center gap-1.5">
                            <x-icon name="refresh" size="size-3.5" class="text-brand-600" />
                            Retours gratuits sous 30 jours.
                        </p>
                    </div>
                </div>
            </aside>
        </form>
    </section>
</x-layouts.store>
