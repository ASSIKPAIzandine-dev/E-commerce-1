@php
    $discount = $product->discount_percentage;
@endphp

<x-layouts.store :title="$product->name" :description="$product->short_description">
    <div class="border-b border-stone-200/80 bg-sand-100/60">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <nav class="flex flex-wrap items-center gap-2 text-[11px] text-stone-500" aria-label="Fil d’Ariane">
                <a href="{{ route('home') }}" class="transition hover:text-brand-800">Accueil</a>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <a href="{{ route('shop.index') }}" class="transition hover:text-brand-800">Boutique</a>
                @if ($product->category)
                    <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                    <a href="{{ route('shop.category', $product->category) }}" class="transition hover:text-brand-800">{{ $product->category->name }}</a>
                @endif
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <span class="text-stone-800">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <div class="grid gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="relative">
                <div class="relative overflow-hidden rounded-[2rem] bg-sand-100 shadow-card">
                    <img
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        class="aspect-square w-full object-cover"
                    >
                    <div class="absolute left-4 top-4 flex flex-col gap-2">
                        @if ($product->badge)
                            <span class="rounded-full bg-white/95 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-brand-900 shadow-sm backdrop-blur">
                                {{ $product->badge }}
                            </span>
                        @endif
                        @if ($discount)
                            <span class="w-fit rounded-full bg-brand-900 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-white shadow-sm">
                                -{{ $discount }} %
                            </span>
                        @endif
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-3 text-[11px] text-stone-500">
                    <div class="flex items-center gap-2 rounded-xl border border-stone-200/80 bg-white/60 px-3 py-2.5">
                        <x-icon name="truck" size="size-4" class="text-brand-700" />
                        <span>Expédié sous 24 h</span>
                    </div>
                    <div class="flex items-center gap-2 rounded-xl border border-stone-200/80 bg-white/60 px-3 py-2.5">
                        <x-icon name="refresh" size="size-4" class="text-brand-700" />
                        <span>Retours 30 jours</span>
                    </div>
                    <div class="flex items-center gap-2 rounded-xl border border-stone-200/80 bg-white/60 px-3 py-2.5">
                        <x-icon name="shield" size="size-4" class="text-brand-700" />
                        <span>2 ans de garantie</span>
                    </div>
                </div>
            </div>

            <div class="lg:pt-2">
                @if ($product->category)
                    <a href="{{ route('shop.category', $product->category) }}" class="text-[11px] font-semibold uppercase tracking-[0.2em] text-brand-700 transition hover:text-brand-900">
                        {{ $product->category->name }}
                    </a>
                @endif

                <h1 class="mt-3 font-display text-3xl font-medium leading-tight tracking-tight text-stone-900 sm:text-4xl lg:text-[2.75rem]">
                    {{ $product->name }}
                </h1>

                <div class="mt-4 flex flex-wrap items-center gap-4">
                    <a href="#avis" class="flex items-center gap-2">
                        <x-rating-stars :rating="$averageRating" size="size-4" />
                        <span class="text-xs text-stone-500">
                            {{ number_format($averageRating, 1, ',', ' ') }}/5 · {{ $reviewsCount }} {{ $reviewsCount > 1 ? 'avis' : 'avis' }}
                        </span>
                    </a>
                    <span class="h-4 w-px bg-stone-200"></span>
                    <span class="text-xs text-stone-400">Réf. {{ $product->sku }}</span>
                </div>

                <div class="mt-6 flex flex-wrap items-end gap-3">
                    <x-price :amount="$product->price" :compare="$product->compare_price" size="text-3xl" />
                    @if ($discount)
                        <span class="mb-1 rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-semibold text-brand-800">
                            Économisez {{ number_format((float) $product->compare_price - (float) $product->price, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}
                        </span>
                    @endif
                </div>

                <p class="mt-5 max-w-lg text-sm leading-relaxed text-stone-600">
                    {{ $product->short_description }}
                </p>

                <div class="mt-6">
                    @if ($product->is_in_stock)
                        <span class="inline-flex items-center gap-2 text-xs font-medium text-emerald-700">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>
                            En stock
                            @if ($product->stock <= 5)
                                <span class="text-amber-600">— plus que {{ $product->stock }} exemplaires</span>
                            @endif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 text-xs font-medium text-rose-600">
                            <span class="size-1.5 rounded-full bg-rose-500"></span>
                            Momentanément épuisé
                        </span>
                    @endif
                </div>

                <form
                    method="POST"
                    action="{{ route('cart.add', $product) }}"
                    class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center"
                    x-data="{ qty: 1, max: {{ max(1, $product->stock) }} }"
                    data-cart-form
                >
                    @csrf
                    <div class="flex h-12 w-fit items-center rounded-full border border-stone-300 bg-white">
                        <button type="button" class="flex size-11 items-center justify-center rounded-full text-stone-500 transition hover:text-brand-800" @click="qty = Math.max(1, qty - 1)" aria-label="Diminuer la quantité">
                            <x-icon name="minus" size="size-4" />
                        </button>
                        <input
                            type="number"
                            name="quantity"
                            x-model.number="qty"
                            min="1"
                            max="{{ max(1, $product->stock) }}"
                            class="w-10 border-0 bg-transparent p-0 text-center text-sm font-semibold text-stone-900 focus:outline-none focus:ring-0"
                            aria-label="Quantité"
                        >
                        <button type="button" class="flex size-11 items-center justify-center rounded-full text-stone-500 transition hover:text-brand-800" @click="qty = Math.min(max, qty + 1)" aria-label="Augmenter la quantité">
                            <x-icon name="plus" size="size-4" />
                        </button>
                    </div>

                    <button
                        type="submit"
                        @disabled(! $product->is_in_stock)
                        class="inline-flex h-12 flex-1 items-center justify-center gap-2 rounded-full bg-brand-900 px-7 text-sm font-semibold text-white shadow-lg shadow-brand-900/15 transition hover:bg-brand-800 disabled:cursor-not-allowed disabled:bg-stone-300 disabled:shadow-none"
                    >
                        <x-icon name="shopping-bag" size="size-4" />
                        {{ $product->is_in_stock ? 'Ajouter au panier' : 'Indisponible' }}
                    </button>
                </form>

                <div class="mt-4 flex items-center gap-2 text-[11px] text-stone-400">
                    <x-icon name="credit-card" size="size-3.5" />
                    Paiement sécurisé · Livraison offerte dès {{ number_format((float) \App\Support\Settings::get('free_shipping_threshold', '50000'), 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }} · Retours gratuits sous 30 jours
                </div>

                <div class="mt-8 divide-y divide-stone-200/80 border-y border-stone-200/80">
                    <details class="group py-4" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium text-stone-800">
                            Description
                            <x-icon name="chevron-down" size="size-4" class="text-stone-400 transition group-open:rotate-180" />
                        </summary>
                        <div class="pt-3 text-sm leading-relaxed text-stone-600">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </details>

                    <details class="group py-4">
                        <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium text-stone-800">
                            Livraison & retours
                            <x-icon name="chevron-down" size="size-4" class="text-stone-400 transition group-open:rotate-180" />
                        </summary>
                        <div class="space-y-2 pt-3 text-sm leading-relaxed text-stone-600">
                            <p>Expédition sous 24 heures ouvrées depuis notre atelier de Lomé. Livraison offerte dès {{ number_format((float) \App\Support\Settings::get('free_shipping_threshold', '50000'), 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }} d’achat.</p>
                            <p>Vous disposez de 30 jours pour nous retourner votre pièce, dans son emballage d’origine. Les retours sont gratuits en France métropolitaine.</p>
                        </div>
                    </details>

                    <details class="group py-4">
                        <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium text-stone-800">
                            Matières & entretien
                            <x-icon name="chevron-down" size="size-4" class="text-stone-400 transition group-open:rotate-180" />
                        </summary>
                        <div class="space-y-2 pt-3 text-sm leading-relaxed text-stone-600">
                            <p>Nous sélectionnons des matières durables et traçables. Chaque produit est contrôlé à la main avant expédition.</p>
                            <p>Pour préserver votre pièce, suivez les instructions de l’étiquette et privilégiez un entretien doux.</p>
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </section>

    <section id="avis" class="border-t border-stone-200/80 bg-white/50">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="grid gap-12 lg:grid-cols-[320px_1fr] lg:gap-16">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Avis clients</p>
                    <h2 class="mt-2 font-display text-3xl font-medium tracking-tight text-stone-900">Vos impressions</h2>

                    <div class="mt-6 rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card">
                        <div class="flex items-end gap-3">
                            <p class="font-display text-5xl font-semibold text-stone-900">{{ number_format($averageRating, 1, ',', ' ') }}</p>
                            <div class="pb-1">
                                <x-rating-stars :rating="$averageRating" size="size-4" />
                                <p class="mt-1 text-[11px] text-stone-400">{{ $reviewsCount }} avis vérifiés</p>
                            </div>
                        </div>
                        <p class="mt-4 text-xs leading-relaxed text-stone-500">
                            Les avis sont publiés par des clients ayant acheté ce produit.
                        </p>
                    </div>

                    <div class="mt-6 rounded-2xl bg-brand-950 p-6 text-sand-100">
                        <x-icon name="pencil" size="size-5" class="text-brand-300" />
                        <p class="mt-3 text-sm font-medium text-white">Vous avez acheté cette pièce ?</p>
                        <p class="mt-1.5 text-xs leading-relaxed text-sand-200/65">Partagez votre expérience avec la communauté E-Commerce.</p>
                        @auth
                            <a href="#donner-un-avis" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-brand-300 transition hover:text-white">
                                Écrire un avis
                                <x-icon name="arrow-right" size="size-3.5" />
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-brand-300 transition hover:text-white">
                                Se connecter pour donner un avis
                                <x-icon name="arrow-right" size="size-3.5" />
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="space-y-8">
                    @if ($reviews->isEmpty())
                        <div class="rounded-2xl border border-dashed border-stone-300 p-10 text-center text-sm text-stone-500">
                            Aucun avis pour le moment. Soyez le premier à partager votre expérience.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($reviews as $review)
                                <article class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card">
                                    <div class="flex items-start gap-4">
                                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-bold text-brand-800">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($review->author_name, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <p class="text-sm font-semibold text-stone-900">{{ $review->author_name }}</p>
                                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-medium text-emerald-700">
                                                    <x-icon name="check" size="size-2.5" />
                                                    Achat vérifié
                                                </span>
                                                <span class="ml-auto text-[11px] text-stone-400">{{ $review->created_at->format('d/m/Y') }}</span>
                                            </div>
                                            <x-rating-stars :rating="$review->rating" size="size-3.5" class="mt-1.5" />
                                            <p class="mt-3 text-sm leading-relaxed text-stone-600">{{ $review->comment }}</p>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    @auth
                        <div id="donner-un-avis" class="rounded-2xl border border-stone-200/80 bg-sand-50 p-6 sm:p-8">
                            <h3 class="font-display text-2xl font-medium text-stone-900">Donner mon avis</h3>
                            <p class="mt-1.5 text-sm text-stone-500">Votre retour aide les autres clients à choisir.</p>

                            <form method="POST" action="{{ route('reviews.store', $product) }}" class="mt-6 space-y-5">
                                @csrf

                                <div x-data="{ rating: {{ (int) old('rating', 5) }} }">
                                    <label class="text-xs font-medium text-stone-700">Votre note</label>
                                    <div class="mt-2 flex items-center gap-1">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <button
                                                type="button"
                                                @click="rating = {{ $star }}"
                                                class="rounded-md p-0.5 transition hover:scale-110"
                                                aria-label="Noter {{ $star }} sur 5"
                                            >
                                                <x-icon
                                                    name="star"
                                                    size="size-7"
                                                    x-bind:class="rating >= {{ $star }} ? 'fill-amber-400 text-amber-400' : 'text-stone-300'"
                                                />
                                            </button>
                                        @endfor
                                        <span class="ml-2 text-xs font-medium text-stone-500" x-text="rating + '/5'"></span>
                                    </div>
                                    <input type="hidden" name="rating" :value="rating">
                                    @error('rating')
                                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="comment" class="text-xs font-medium text-stone-700">Votre commentaire</label>
                                    <textarea
                                        id="comment"
                                        name="comment"
                                        rows="4"
                                        class="mt-2 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                        placeholder="Qu’avez-vous pensé de la matière, de la coupe, du confort ?"
                                    >{{ old('comment') }}</textarea>
                                    @error('comment')
                                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-brand-900 px-6 py-3 text-xs font-semibold text-white transition hover:bg-brand-800">
                                    Publier mon avis
                                    <x-icon name="arrow-right" size="size-3.5" />
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    @if ($relatedProducts->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Compléter la sélection</p>
                    <h2 class="mt-2 font-display text-3xl font-medium tracking-tight text-stone-900">Vous aimerez aussi</h2>
                </div>
                @if ($product->category)
                    <a href="{{ route('shop.category', $product->category) }}" class="inline-flex items-center gap-2 text-sm font-medium text-stone-600 transition hover:text-brand-800">
                        Tout l’univers {{ $product->category->name }}
                        <x-icon name="arrow-right" size="size-4" />
                    </a>
                @endif
            </div>

            <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-9 sm:gap-x-6 lg:grid-cols-4">
                @foreach ($relatedProducts as $relatedProduct)
                    <x-product-card :product="$relatedProduct" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.store>
