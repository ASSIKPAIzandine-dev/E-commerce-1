<x-layouts.store
    title="La maison"
    description="L’histoire de E-Commerce : une maison basée à Lomé qui choisit des pièces et des objets durables, utiles et beaux."
>
    <section class="relative overflow-hidden bg-gradient-to-b from-sand-100 to-sand-50">
        <div class="pointer-events-none absolute -right-32 -top-20 size-96 rounded-full bg-brand-200/30 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
            <div class="animate-reveal">
                <div class="flex items-center gap-3">
                    <span class="h-px w-10 bg-brand-700"></span>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Notre histoire</p>
                </div>
                <h1 class="mt-5 font-display text-5xl font-medium leading-[1.05] tracking-tight text-stone-900 sm:text-6xl">
                    Une maison,<br>
                    <span class="italic text-brand-700">une conviction.</span>
                </h1>
                <p class="mt-6 max-w-lg text-base leading-relaxed text-stone-600">
                    E-Commerce est née à Lomé d’une idée simple : entourer nos vies d’objets justes. Ni trop, ni trop peu. Des pièces qui servent, qui durent et qui racontent quelque chose.
                </p>
                <p class="mt-4 max-w-lg text-sm leading-relaxed text-stone-500">
                    Depuis 2018, nous parcourons les ateliers européens, rencontrons les artisans et sélectionnons chaque référence à la main. Notre catalogue est volontairement court : nous préférons bien choisir plutôt que beaucoup proposer.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('shop.index') }}" class="inline-flex h-11 items-center gap-2 rounded-full bg-brand-900 px-6 text-sm font-semibold text-white transition hover:bg-brand-800">
                        Voir la collection
                        <x-icon name="arrow-right" size="size-4" />
                    </a>
                    <a href="{{ route('pages.contact') }}" class="inline-flex h-11 items-center gap-2 rounded-full border border-stone-300 bg-white/60 px-6 text-sm font-semibold text-stone-700 transition hover:border-brand-400 hover:text-brand-800">
                        Nous écrire
                    </a>
                </div>
            </div>

            <div class="relative">
                <div class="overflow-hidden rounded-[2rem] bg-sand-200 shadow-soft">
                    <img src="{{ asset('images/hero/atelier.jpg') }}" alt="L’atelier E-Commerce" class="aspect-[4/5] w-full object-cover">
                </div>
                <div class="absolute -bottom-6 -left-4 max-w-[15rem] rounded-2xl border border-white/60 bg-white/95 p-4 shadow-xl backdrop-blur sm:-left-6">
                    <p class="font-display text-3xl font-semibold text-brand-900">2018</p>
                    <p class="mt-1 text-[11px] leading-relaxed text-stone-500">Première collection imaginée dans un atelier du 11ᵉ arrondissement.</p>
                </div>
                <div class="absolute -right-3 top-6 rounded-2xl border border-white/40 bg-white/90 px-4 py-3 shadow-lg backdrop-blur sm:-right-5">
                    <p class="text-[10px] uppercase tracking-[0.16em] text-stone-400">Sélection</p>
                    <p class="mt-0.5 text-sm font-semibold text-stone-900">18 pièces essentielles</p>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-stone-200/70 bg-white/60">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-4 py-10 sm:px-6 lg:grid-cols-4 lg:px-8">
            @foreach ([
                ['value' => '2 400+', 'label' => 'clients accompagnés'],
                ['value' => '4,9/5', 'label' => 'note moyenne'],
                ['value' => '92 %', 'label' => 'fabriqué en Europe'],
                ['value' => '30 j', 'label' => 'retours offerts'],
            ] as $stat)
                <div class="text-center sm:text-left">
                    <p class="font-display text-3xl font-semibold text-brand-900 sm:text-4xl">{{ $stat['value'] }}</p>
                    <p class="mt-1 text-[11px] uppercase tracking-[0.14em] text-stone-400">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section id="engagements" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Nos engagements</p>
            <h2 class="mt-3 font-display text-4xl font-medium tracking-tight text-stone-900">Ce qui nous guide</h2>
            <p class="mt-4 text-sm leading-relaxed text-stone-500">
                Trois principes simples, appliqués à chaque décision : la matière, la justesse et la relation.
            </p>
        </div>

        <div class="mt-12 grid gap-5 lg:grid-cols-3">
            @foreach ([
                [
                    'icon' => 'sparkles',
                    'number' => '01',
                    'title' => 'La matière avant tout',
                    'text' => 'Lin lavé, laine mérinos, céramique émaillée, cuir tanné végétal. Nous choisissons des matières nobles, traçables et agréables au toucher, qui se patinent avec le temps.',
                ],
                [
                    'icon' => 'shield',
                    'number' => '02',
                    'title' => 'La juste mesure',
                    'text' => 'Pas de collections pléthoriques ni de tendances éphémères. Chaque pièce est pensée pour s’intégrer à ce que vous possédez déjà et vous accompagner plusieurs saisons.',
                ],
                [
                    'icon' => 'heart',
                    'number' => '03',
                    'title' => 'Une relation durable',
                    'text' => 'Un service client qui répond vraiment, des retours simples et un accompagnement dans le temps. Nous préférons un client fidèle à mille ventes pressées.',
                ],
            ] as $value)
                <article class="group relative overflow-hidden rounded-2xl border border-stone-200/80 bg-white p-7 shadow-card transition hover:-translate-y-1 hover:shadow-soft">
                    <div class="flex items-start justify-between">
                        <span class="flex size-11 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                            <x-icon :name="$value['icon']" size="size-5" />
                        </span>
                        <span class="font-display text-3xl text-stone-200">{{ $value['number'] }}</span>
                    </div>
                    <h3 class="mt-5 font-display text-2xl font-medium text-stone-900">{{ $value['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-stone-500">{{ $value['text'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8 lg:pb-24">
        <div class="grid overflow-hidden rounded-[2rem] bg-brand-950 text-white lg:grid-cols-[1.1fr_1fr]">
            <div class="p-8 sm:p-12 lg:p-16">
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-300">Notre atelier</p>
                <h2 class="mt-4 font-display text-3xl font-medium leading-tight sm:text-4xl">
                    Le choix de la<br>juste mesure.
                </h2>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-sand-200/75">
                    Nous travaillons avec une dizaine d’ateliers familiaux en France, au Portugal et en Italie. Des relations directes, sans intermédiaire, qui nous permettent de connaître l’origine de chaque pièce et de rémunérer justement le travail.
                </p>
                <div class="mt-8 space-y-4">
                    @foreach ([
                        ['title' => 'Des séries limitées', 'text' => 'Chaque référence est produite en petite quantité pour éviter le surstock.'],
                        ['title' => 'Des emballages sobres', 'text' => 'Carton recyclé, papier de soie, aucune plastique superflu.'],
                        ['title' => '1 % pour la planète', 'text' => '1 % de notre chiffre d’affaires est reversé à des associations environnementales.'],
                    ] as $commitment)
                        <div class="flex gap-3 border-t border-white/10 pt-4">
                            <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-brand-700 text-white">
                                <x-icon name="check" size="size-3" />
                            </span>
                            <div>
                                <p class="text-sm font-medium text-white">{{ $commitment['title'] }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-sand-200/55">{{ $commitment['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="relative min-h-72">
                <img src="{{ asset('images/hero/hero.jpg') }}" alt="Sélection E-Commerce" class="absolute inset-0 h-full w-full object-cover opacity-85">
                <div class="absolute inset-0 bg-gradient-to-r from-brand-950/40 to-transparent"></div>
            </div>
        </div>
    </section>

    <section class="border-t border-stone-200/80 bg-sand-100/70">
        <div class="mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:py-20">
            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Une question, une envie ?</p>
            <h2 class="mt-3 font-display text-4xl font-medium tracking-tight text-stone-900">Parlons-en.</h2>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-stone-500">
                Notre équipe est joignable du lundi au vendredi, de 9 h à 18 h. Nous répondons à chaque message, personnellement.
            </p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('pages.contact') }}" class="inline-flex h-11 items-center gap-2 rounded-full bg-brand-900 px-6 text-sm font-semibold text-white transition hover:bg-brand-800">
                    Nous contacter
                    <x-icon name="arrow-right" size="size-4" />
                </a>
                <a href="tel:{{ str_replace(' ', '', $storeSettings['store_phone']) }}" class="inline-flex h-11 items-center gap-2 rounded-full border border-stone-300 bg-white px-6 text-sm font-semibold text-stone-700 transition hover:border-brand-400 hover:text-brand-800">
                    <x-icon name="phone" size="size-4" />
                    {{ $storeSettings['store_phone'] }}
                </a>
            </div>
        </div>
    </section>
</x-layouts.store>
