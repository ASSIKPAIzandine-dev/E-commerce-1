<x-layouts.store
    title="Contact"
    description="Contactez l’équipe E-Commerce : questions sur une commande, conseils produits, retours ou partenariats."
>
    <section class="relative overflow-hidden border-b border-stone-200/80 bg-gradient-to-b from-sand-100 to-sand-50">
        <div class="pointer-events-none absolute -left-24 top-0 size-72 rounded-full bg-brand-200/30 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="max-w-2xl">
                <div class="flex items-center gap-3">
                    <span class="h-px w-10 bg-brand-700"></span>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Service client</p>
                </div>
                <h1 class="mt-5 font-display text-5xl font-medium leading-[1.05] tracking-tight text-stone-900 sm:text-6xl">
                    Écrivons-nous.
                </h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-stone-600">
                    Une question sur une commande, un conseil avant d’acheter, une envie particulière ? Notre équipe vous répond personnellement sous 24 heures ouvrées.
                </p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-8 lg:grid-cols-[0.85fr_1.15fr] lg:gap-10">
            <div class="space-y-5">
                <div class="rounded-2xl bg-brand-950 p-7 text-sand-100 sm:p-8">
                    <h2 class="font-display text-2xl font-medium text-white">Nos coordonnées</h2>
                    <p class="mt-2 text-xs leading-relaxed text-sand-200/60">Une équipe humaine, basée à Lomé.</p>

                    <div class="mt-7 space-y-5">
                        <div class="flex items-start gap-3.5">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-brand-300">
                                <x-icon name="map-pin" size="size-[18px]" />
                            </span>
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.16em] text-sand-200/50">Atelier & bureau</p>
                                <p class="mt-1 text-sm text-sand-100">{{ $storeSettings['store_address'] }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-brand-300">
                                <x-icon name="mail" size="size-[18px]" />
                            </span>
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.16em] text-sand-200/50">E-mail</p>
                                <a href="mailto:{{ $storeSettings['store_email'] }}" class="mt-1 block text-sm text-sand-100 transition hover:text-white">{{ $storeSettings['store_email'] }}</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-brand-300">
                                <x-icon name="phone" size="size-[18px]" />
                            </span>
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.16em] text-sand-200/50">Téléphone</p>
                                <a href="tel:{{ str_replace(' ', '', $storeSettings['store_phone']) }}" class="mt-1 block text-sm text-sand-100 transition hover:text-white">{{ $storeSettings['store_phone'] }}</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-brand-300">
                                <x-icon name="clock" size="size-[18px]" />
                            </span>
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.16em] text-sand-200/50">Horaires</p>
                                <p class="mt-1 text-sm text-sand-100">{{ $storeSettings['support_hours'] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-7 border-t border-white/10 pt-5">
                        <p class="text-[11px] leading-relaxed text-sand-200/55">
                            Pour un retour, munissez-vous de votre numéro de commande. Vous disposez de 30 jours après réception.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card">
                    <div class="flex items-center gap-2 text-brand-700">
                        <x-icon name="truck" size="size-4" />
                        <h3 class="text-xs font-semibold uppercase tracking-[0.14em]">Suivre ma commande</h3>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-stone-500">
                        Connectez-vous à votre espace pour consulter le statut de vos commandes et retrouver vos factures.
                    </p>
                    <a href="{{ route('account.orders.index') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-brand-800 transition hover:text-brand-900">
                        Accéder à mon compte
                        <x-icon name="arrow-right" size="size-3.5" />
                    </a>
                </div>
            </div>

            <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card sm:p-8">
                <h2 class="font-display text-2xl font-medium text-stone-900">Envoyer un message</h2>
                <p class="mt-1.5 text-sm text-stone-500">Les champs marqués d’un astérisque sont obligatoires.</p>

                @if ($errors->any())
                    <div class="mt-5 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700">
                        <x-icon name="x" size="size-4" class="mt-0.5 shrink-0" />
                        <p>{{ $errors->first() }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('pages.contact.send') }}" class="mt-6 space-y-5">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="text-xs font-medium text-stone-700">Nom complet <span class="text-rose-500">*</span></label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name', auth()->user()?->name) }}"
                                required
                                class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                placeholder="Julie Martin"
                            >
                            @error('name') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="text-xs font-medium text-stone-700">Adresse e-mail <span class="text-rose-500">*</span></label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email', auth()->user()?->email) }}"
                                required
                                class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                placeholder="vous@exemple.fr"
                            >
                            @error('email') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="text-xs font-medium text-stone-700">Sujet <span class="text-rose-500">*</span></label>
                        <select
                            id="subject"
                            name="subject"
                            required
                            class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                        >
                            <option value="" disabled @selected(! old('subject'))>Choisissez un sujet</option>
                            @foreach (['Question sur une commande', 'Conseil produit', 'Retour ou échange', 'Partenariat', 'Autre demande'] as $subject)
                                <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
                            @endforeach
                        </select>
                        @error('subject') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="message" class="text-xs font-medium text-stone-700">Votre message <span class="text-rose-500">*</span></label>
                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            required
                            class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm leading-relaxed placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                            placeholder="Dites-nous tout…"
                        >{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-4 border-t border-stone-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="max-w-xs text-[11px] leading-relaxed text-stone-400">
                            Vos données sont utilisées uniquement pour répondre à votre demande.
                        </p>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-800">
                            Envoyer mon message
                            <x-icon name="arrow-right" size="size-4" />
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="border-t border-stone-200/80 bg-white/50">
        <div class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:py-20">
            <div class="text-center">
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Questions fréquentes</p>
                <h2 class="mt-3 font-display text-3xl font-medium tracking-tight text-stone-900">Avant de nous écrire</h2>
            </div>

            <div class="mt-8 divide-y divide-stone-200/80 border-y border-stone-200/80">
                @foreach ([
                    ['question' => 'Quels sont les délais de livraison ?', 'answer' => 'Les commandes passées avant 14 h sont expédiées le jour même. Comptez 2 à 3 jours ouvrés en France métropolitaine, 3 à 5 jours en Europe.'],
                    ['question' => 'Comment retourner un article ?', 'answer' => 'Vous disposez de 30 jours après réception. Contactez-nous avec votre numéro de commande : nous vous envoyons une étiquette de retour prépayée.'],
                    ['question' => 'Proposez-vous des cartes cadeaux ?', 'answer' => 'Oui, des cartes cadeaux de 30 '.\App\Support\Settings::get('currency_symbol').' à 200 '.\App\Support\Settings::get('currency_symbol').' sont disponibles sur demande à l’adresse bonjour@ecommerce.test. Elles sont valables 12 mois.'],
                    ['question' => 'Livrez-vous à l’international ?', 'answer' => 'Nous livrons en France, Belgique, Suisse, Luxembourg, Espagne, Italie et Allemagne. Pour toute autre destination, écrivez-nous pour obtenir un devis.'],
                ] as $faq)
                    <details class="group py-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-medium text-stone-800">
                            {{ $faq['question'] }}
                            <x-icon name="chevron-down" size="size-4" class="shrink-0 text-stone-400 transition group-open:rotate-180" />
                        </summary>
                        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-stone-500">{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.store>
