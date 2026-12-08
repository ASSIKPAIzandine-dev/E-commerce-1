<x-layouts.store title="Mon compte">
    <div class="border-b border-stone-200/80 bg-sand-100/60">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-[11px] text-stone-500" aria-label="Fil d’Ariane">
                <a href="{{ route('home') }}" class="transition hover:text-brand-800">Accueil</a>
                <x-icon name="chevron-right" size="size-3" class="text-stone-300" />
                <span class="text-stone-800">Mon compte</span>
            </nav>
        </div>
    </div>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <header class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div class="flex items-center gap-4">
                <span class="flex size-14 items-center justify-center rounded-2xl bg-brand-900 font-display text-xl font-semibold text-white shadow-lg shadow-brand-900/15">
                    {{ $user->initials }}
                </span>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Mon espace</p>
                    <h1 class="mt-1 font-display text-3xl font-medium tracking-tight text-stone-900 sm:text-4xl">Bonjour, {{ \Illuminate\Support\Str::before($user->name, ' ') }}</h1>
                    <p class="mt-1 text-sm text-stone-500">Membre depuis {{ $user->created_at->translatedFormat('F Y') }}</p>
                </div>
            </div>
            <a href="{{ route('shop.index') }}" class="inline-flex w-fit items-center gap-2 rounded-full border border-stone-200 bg-white px-5 py-2.5 text-xs font-semibold text-stone-700 transition hover:border-brand-400 hover:text-brand-800">
                Continuer mes achats
                <x-icon name="arrow-right" size="size-3.5" />
            </a>
        </header>

        <div class="mt-8 grid gap-6 lg:grid-cols-[240px_1fr] lg:gap-8">
            <aside>
                <x-account.nav active="dashboard" class="lg:sticky lg:top-28" />
            </aside>

            <div class="space-y-6">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                        <span class="flex size-9 items-center justify-center rounded-full bg-brand-50 text-brand-700">
                            <x-icon name="box" size="size-[18px]" />
                        </span>
                        <p class="mt-4 font-display text-3xl font-semibold text-stone-900">{{ $ordersCount }}</p>
                        <p class="mt-1 text-xs text-stone-500">Commandes passées</p>
                    </div>
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                        <span class="flex size-9 items-center justify-center rounded-full bg-brand-50 text-brand-700">
                            <x-icon name="credit-card" size="size-[18px]" />
                        </span>
                        <p class="mt-4 font-display text-3xl font-semibold text-stone-900">{{ number_format($totalSpent, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                        <p class="mt-1 text-xs text-stone-500">Total dépensé</p>
                    </div>
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                        <span class="flex size-9 items-center justify-center rounded-full bg-amber-50 text-amber-700">
                            <x-icon name="truck" size="size-[18px]" />
                        </span>
                        <p class="mt-4 font-display text-3xl font-semibold text-stone-900">{{ $pendingOrders }}</p>
                        <p class="mt-1 text-xs text-stone-500">En cours de livraison</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-stone-200/80 bg-white shadow-card">
                    <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4 sm:px-6">
                        <div>
                            <h2 class="font-display text-xl font-medium text-stone-900">Mes dernières commandes</h2>
                            <p class="mt-0.5 text-[11px] text-stone-400">Suivez l’état de vos achats en temps réel.</p>
                        </div>
                        <a href="{{ route('account.orders.index') }}" class="text-[11px] font-semibold text-brand-800 underline-offset-2 hover:underline">Tout voir</a>
                    </div>

                    @if ($recentOrders->isEmpty())
                        <div class="flex flex-col items-center justify-center px-6 py-12 text-center">
                            <span class="flex size-12 items-center justify-center rounded-full bg-sand-100 text-stone-400">
                                <x-icon name="shopping-bag" size="size-5" />
                            </span>
                            <p class="mt-4 text-sm font-medium text-stone-800">Aucune commande pour le moment</p>
                            <p class="mt-1 max-w-xs text-xs leading-relaxed text-stone-500">Votre première sélection n’attend que vous.</p>
                            <a href="{{ route('shop.index') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-brand-900 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-800">
                                Découvrir la boutique
                                <x-icon name="arrow-right" size="size-3.5" />
                            </a>
                        </div>
                    @else
                        <div class="divide-y divide-stone-100">
                            @foreach ($recentOrders as $order)
                                <a href="{{ route('account.orders.show', $order) }}" class="flex flex-wrap items-center gap-4 px-5 py-4 transition hover:bg-sand-50/70 sm:flex-nowrap sm:px-6">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-sm font-semibold text-stone-900">{{ $order->order_number }}</p>
                                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium ring-1 ring-inset {{ $order->status_color }}">
                                                {{ $order->status_label }}
                                            </span>
                                        </div>
                                        <p class="mt-1 text-[11px] text-stone-400">
                                            {{ $order->created_at->translatedFormat('d F Y') }} · {{ $order->items_count }} {{ $order->items_count > 1 ? 'articles' : 'article' }}
                                        </p>
                                    </div>
                                    <p class="text-sm font-semibold text-stone-900">{{ number_format((float) $order->total, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</p>
                                    <x-icon name="chevron-right" size="size-4" class="text-stone-300" />
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-card sm:p-7">
                    <div class="flex items-center gap-3">
                        <span class="flex size-9 items-center justify-center rounded-full bg-brand-50 text-brand-700">
                            <x-icon name="user" size="size-[18px]" />
                        </span>
                        <div>
                            <h2 class="font-display text-xl font-medium text-stone-900">Informations personnelles</h2>
                            <p class="text-[11px] text-stone-400">Tenez vos coordonnées à jour pour faciliter vos livraisons.</p>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="mt-5 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700">
                            <x-icon name="x" size="size-4" class="mt-0.5 shrink-0" />
                            <p>{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('account.update') }}" class="mt-6 space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="text-xs font-medium text-stone-700">Nom complet</label>
                                <input
                                    id="name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    required
                                    class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                >
                                @error('name') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="phone" class="text-xs font-medium text-stone-700">Téléphone</label>
                                <input
                                    id="phone"
                                    type="tel"
                                    name="phone"
                                    value="{{ old('phone', $user->phone) }}"
                                    class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                >
                                @error('phone') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="email" class="text-xs font-medium text-stone-700">Adresse e-mail</label>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    required
                                    class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                >
                                @error('email') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="border-t border-stone-100 pt-6">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-full bg-brand-50 text-brand-700">
                                    <x-icon name="shield" size="size-[18px]" />
                                </span>
                                <div>
                                    <h3 class="text-sm font-semibold text-stone-900">Sécurité</h3>
                                    <p class="text-[11px] text-stone-400">Laissez ces champs vides pour conserver votre mot de passe actuel.</p>
                                </div>
                            </div>

                            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                                <div>
                                    <label for="current_password" class="text-xs font-medium text-stone-700">Mot de passe actuel</label>
                                    <input
                                        id="current_password"
                                        type="password"
                                        name="current_password"
                                        autocomplete="current-password"
                                        class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                    >
                                    @error('current_password') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="password" class="text-xs font-medium text-stone-700">Nouveau mot de passe</label>
                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        autocomplete="new-password"
                                        class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                    >
                                    @error('password') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="password_confirmation" class="text-xs font-medium text-stone-700">Confirmation</label>
                                    <input
                                        id="password_confirmation"
                                        type="password"
                                        name="password_confirmation"
                                        autocomplete="new-password"
                                        class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4 border-t border-stone-100 pt-5">
                            <p class="text-[11px] text-stone-400">Dernière mise à jour : {{ $user->updated_at->translatedFormat('d F Y') }}</p>
                            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-brand-900 px-6 py-3 text-xs font-semibold text-white transition hover:bg-brand-800">
                                Enregistrer
                                <x-icon name="check" size="size-3.5" />
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.store>
