<x-layouts.store
    title="La boutique de l’essentiel"
    description="E-Commerce sélectionne des pièces et objets durables : mode, maison, tech et accessoires. Livraison offerte dès 50 000 FCFA."
>
    <section class="relative overflow-hidden bg-gradient-to-b from-sand-100 via-sand-50 to-sand-50">
        <div class="pointer-events-none absolute -left-40 top-10 size-[28rem] rounded-full bg-brand-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 size-80 rounded-full bg-sand-300/40 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-4 py-16 sm:px-6 lg:grid-cols-[1.05fr_1fr] lg:px-8 lg:py-24">
            <div class="animate-reveal">
                <div class="flex items-center gap-3">
                    <span class="h-px w-10 bg-brand-700"></span>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Collection Automne — Hiver 2026</p>
                </div>

                <h1 class="mt-6 max-w-xl font-display text-5xl font-medium leading-[1.05] tracking-tight text-stone-900 sm:text-6xl lg:text-[4.4rem]">
                    Le beau, l’utile,
                    <span class="italic text-brand-700">l’essentiel.</span>
                </h1>

                <p class="mt-6 max-w-lg text-base leading-relaxed text-stone-600">
                    Des pièces choisies pour traverser les saisons, des matières qui se patinent et des objets qui trouvent naturellement leur place chez vous.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a
                        href="{{ route('shop.index') }}"
                        class="inline-flex h-12 items-center justify-center gap-2 rounded-full bg-brand-900 px-7 text-sm font-semibold text-white shadow-lg shadow-brand-900/20 transition hover:bg-brand-800"
                    >
                        Découvrir la boutique
                        <x-icon name="arrow-right" size="size-4" />
                    </a>
                    <a
                        href="{{ route('pages.about') }}"
                        class="inline-flex h-12 items-center justify-center gap-2 rounded-full border border-stone-300 bg-white/60 px-7 text-sm font-semibold text-stone-700 backdrop-blur transition hover:border-brand-400 hover:text-brand-800"
                    >
                        Notre histoire
                    </a>
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-x-7 gap-y-3 border-t border-stone-200/80 pt-6 text-[12px] text-stone-500">
                    <span class="inline-flex items-center gap-2">
                        <x-icon name="truck" size="size-4" class="text-brand-700" />
                        Livraison offerte dès {{ number_format((float) \App\Support\Settings::get('free_shipping_threshold', '50000'), 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <x-icon name="refresh" size="size-4" class="text-brand-700" />
                        Retours sous 30 jours
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <x-icon name="shield" size="size-4" class="text-brand-700" />
                        Paiement sécurisé
                    </span>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-lg lg:max-w-none">
                <div class="absolute -right-4 -top-4 hidden size-28 rounded-full border border-brand-700/20 sm:block"></div>
                <div class="absolute -right-8 top-4 hidden size-28 rounded-full border border-brand-700/10 sm:block"></div>

                <div class="relative overflow-hidden rounded-[2rem] bg-sand-200 shadow-soft">
                    <img
                        src="{{ asset('images/hero/hero.jpg') }}"
                        alt="Sélection E-Commerce"
                        class="aspect-[4/5] w-full object-cover"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-950/25 via-transparent to-transparent"></div>
                </div>

                <div class="absolute right-4 top-5 flex items-center gap-3 rounded-2xl border border-white/40 bg-white/90 px-4 py-3 shadow-lg backdrop-blur sm:right-6">
                    <div class="flex size-9 items-center justify-center rounded-full bg-amber-50">
                        <x-icon name="star" size="size-4" class="fill-amber-400 text-amber-400" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-stone-900">4,9/5</p>
                        <p class="text-[10px] uppercase tracking-[0.12em] text-stone-500">2 400+ clients</p>
                    </div>
                </div>

                @if ($featuredProducts->first())
                    @php $heroProduct = $featuredProducts->first(); @endphp
                    <a
                        href="{{ route('products.show', $heroProduct) }}"
                        class="animate-float absolute -bottom-6 left-4 flex w-[17rem] items-center gap-3 rounded-2xl border border-white/60 bg-white/95 p-3 shadow-xl backdrop-blur sm:left-6"
                    >
                        <img src="{{ $heroProduct->image_url }}" alt="" class="size-14 rounded-xl object-cover">
                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-brand-700">Coup de cœur</p>
                            <p class="truncate text-sm font-medium text-stone-900">{{ $heroProduct->name }}</p>
                            <p class="mt-0.5 text-xs font-semibold text-stone-600">{{ number_format((float) $heroProduct->price, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                        </div>
                        <x-icon name="arrow-up-right" size="size-4" class="ml-auto shrink-0 text-stone-400" />
                    </a>
                @endif
            </div>
        </div>
    </section>

    <section class="border-y border-stone-200/70 bg-white/60">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-4 py-8 sm:px-6 lg:grid-cols-4 lg:px-8">
            @foreach ([
                ['icon' => 'truck', 'title' => 'Livraison offerte', 'text' => 'Dès '.number_format((float) \App\Support\Settings::get('free_shipping_threshold', '50000'), 0, ',', ' ').' '.\App\Support\Settings::get('currency_symbol').' d’achat'],
                ['icon' => 'refresh', 'title' => 'Retours gratuits', 'text' => 'Sous 30 jours'],
                ['icon' => 'shield', 'title' => 'Paiement sécurisé', 'text' => 'Cryptage SSL'],
                ['icon' => 'phone', 'title' => 'Conseil personnalisé', 'text' => 'Du lundi au vendredi'],
            ] as $feature)
                <div class="flex items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-700">
                        <x-icon :name="$feature['icon']" size="size-[18px]" />
                    </span>
                    <div>
                        <p class="text-xs font-semibold text-stone-800">{{ $feature['title'] }}</p>
                        <p class="text-[11px] text-stone-500">{{ $feature['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Explorer</p>
                <h2 class="mt-2 font-display text-3xl font-medium tracking-tight text-stone-900 sm:text-4xl">Nos univers</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-stone-600 transition hover:text-brand-800">
                Toute la boutique
                <x-icon name="arrow-right" size="size-4" />
            </a>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
            @foreach ($categories as $category)
                <a href="{{ route('shop.category', $category) }}" class="group relative overflow-hidden rounded-2xl bg-stone-900">
                    <img
                        src="{{ $category->image_url }}"
                        alt="{{ $category->name }}"
                        loading="lazy"
                        class="aspect-[16/10] w-full object-cover opacity-90 transition duration-700 group-hover:scale-105 group-hover:opacity-75"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-950/85 via-stone-950/20 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-5">
                        <div>
                            <p class="text-[10px] font-medium uppercase tracking-[0.18em] text-white/55">{{ $category->products_count }} pièces</p>
                            <h3 class="mt-1 font-display text-2xl text-white">{{ $category->name }}</h3>
                        </div>
                        <span class="flex size-9 items-center justify-center rounded-full border border-white/25 text-white/80 transition group-hover:border-white/60 group-hover:bg-white group-hover:text-brand-950">
                            <x-icon name="arrow-up-right" size="size-4" />
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8 lg:pb-24">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Sélection</p>
                <h2 class="mt-2 font-display text-3xl font-medium tracking-tight text-stone-900 sm:text-4xl">Les pièces de la maison</h2>
                <p class="mt-2 max-w-xl text-sm text-stone-500">Les favoris de notre équipe, choisis pour leur matière, leur coupe et leur capacité à durer.</p>
            </div>
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-stone-600 transition hover:text-brand-800">
                Tout voir
                <x-icon name="arrow-right" size="size-4" />
            </a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-9 sm:gap-x-6 lg:grid-cols-4">
            @foreach ($featuredProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid overflow-hidden rounded-[2rem] bg-brand-950 text-white lg:grid-cols-2">
            <div class="relative order-2 min-h-72 lg:order-1">
                <img src="{{ asset('images/hero/atelier.jpg') }}" alt="L’atelier E-Commerce" class="absolute inset-0 h-full w-full object-cover opacity-80">
                <div class="absolute inset-0 bg-gradient-to-r from-brand-950/50 to-transparent"></div>
                <div class="absolute bottom-6 left-6 rounded-2xl border border-white/20 bg-white/10 px-4 py-3 backdrop-blur-md">
                    <p class="text-[10px] uppercase tracking-[0.18em] text-sand-200/70">Depuis 2018</p>
                    <p class="mt-1 text-sm font-medium text-white">Le choix de la juste mesure</p>
                </div>
            </div>

            <div class="order-1 flex flex-col justify-center p-8 sm:p-12 lg:order-2 lg:p-16">
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-300">Notre engagement</p>
                <h2 class="mt-4 font-display text-3xl font-medium leading-tight text-white sm:text-4xl">
                    Acheter moins,<br>choisir mieux.
                </h2>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-sand-200/75">
                    Chaque pièce est sélectionnée pour sa qualité de fabrication et sa capacité à traverser les saisons. Nous travaillons avec des ateliers européens, privilégions les matières durables et limitons les collections aux essentiels.
                </p>
                <div class="mt-8 grid grid-cols-2 gap-6 border-t border-white/10 pt-7">
                    <div>
                        <p class="font-display text-3xl font-semibold text-white">92 %</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-sand-200/55">de nos pièces sont fabriquées en Europe</p>
                    </div>
                    <div>
                        <p class="font-display text-3xl font-semibold text-white">1 %</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-sand-200/55">du chiffre d’affaires reversé à des associations</p>
                    </div>
                </div>
                <a href="{{ route('pages.about') }}" class="mt-8 inline-flex w-fit items-center gap-2 rounded-full bg-sand-100 px-6 py-3 text-sm font-semibold text-brand-950 transition hover:bg-white">
                    Découvrir la maison
                    <x-icon name="arrow-right" size="size-4" />
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Nouveautés</p>
                <h2 class="mt-2 font-display text-3xl font-medium tracking-tight text-stone-900 sm:text-4xl">Fraîchement arrivé</h2>
            </div>
            <a href="{{ route('shop.index', ['sort' => 'newest']) }}" class="inline-flex items-center gap-2 text-sm font-medium text-stone-600 transition hover:text-brand-800">
                Voir les nouveautés
                <x-icon name="arrow-right" size="size-4" />
            </a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-9 sm:gap-x-6 lg:grid-cols-4">
            @foreach ($newArrivals as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    @if ($testimonials->isNotEmpty())
        <section class="bg-sand-100/80">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Ils nous font confiance</p>
                    <h2 class="mt-3 font-display text-3xl font-medium tracking-tight text-stone-900 sm:text-4xl">Des mots qui comptent</h2>
                    <div class="mt-4 flex items-center justify-center gap-3">
                        <x-rating-stars :rating="5" size="size-4" />
                        <span class="text-sm text-stone-500">4,9/5 — plus de 2 400 avis vérifiés</span>
                    </div>
                </div>

                <div class="mt-10 grid gap-5 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="flex flex-col rounded-2xl border border-stone-200/80 bg-white p-7 shadow-card">
                            <x-icon name="quote" size="size-7" class="text-brand-300" />
                            <blockquote class="mt-4 flex-1 text-sm leading-relaxed text-stone-600">
                                « {{ $testimonial->comment }} »
                            </blockquote>
                            <figcaption class="mt-6 flex items-center gap-3 border-t border-stone-100 pt-5">
                                <span class="flex size-10 items-center justify-center rounded-full bg-brand-50 text-xs font-bold text-brand-800">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($testimonial->author_name, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-stone-800">{{ $testimonial->author_name }}</p>
                                    @if ($testimonial->product)
                                        <a href="{{ route('products.show', $testimonial->product) }}" class="block truncate text-[11px] text-stone-400 transition hover:text-brand-700">
                                            {{ $testimonial->product->name }}
                                        </a>
                                    @endif
                                </div>
                                <x-rating-stars :rating="$testimonial->rating" size="size-3.5" class="ml-auto" />
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.store>
