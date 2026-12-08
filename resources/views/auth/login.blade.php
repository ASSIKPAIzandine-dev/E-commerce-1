<x-layouts.guest title="Connexion">
    <div>
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Bon retour</p>
        <h1 class="mt-3 font-display text-4xl font-medium tracking-tight text-stone-900">Se connecter</h1>
        <p class="mt-3 text-sm leading-relaxed text-stone-500">
            Retrouvez vos commandes, vos adresses et vos coups de cœur.
        </p>

        @if (session('status'))
            <div class="mt-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                <x-icon name="check-circle" size="size-4" class="mt-0.5 shrink-0" />
                <p>{{ session('status') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                <x-icon name="x" size="size-4" class="mt-0.5 shrink-0" />
                <p>{{ $errors->first() }}</p>
            </div>
        @endif

        <div data-form-errors class="mt-6 hidden items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <x-icon name="x" size="size-4" class="mt-0.5 shrink-0" />
            <p data-form-error-message></p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" x-data="{ email: @js(old('email', '')), password: '' }" data-ajax-form>
            @csrf

            <div>
                <label for="email" class="text-xs font-medium text-stone-700">Adresse e-mail</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    x-model="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                    placeholder="vous@exemple.fr"
                >
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="text-xs font-medium text-stone-700">Mot de passe</label>
                    <span class="text-[11px] text-stone-400">Démo : <code class="rounded bg-stone-100 px-1.5 py-0.5">password</code></span>
                </div>
                <input
                    id="password"
                    type="password"
                    name="password"
                    x-model="password"
                    autocomplete="current-password"
                    required
                    class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                    placeholder="••••••••"
                >
            </div>

            <label class="flex items-center gap-2.5 text-xs text-stone-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-stone-300 text-brand-700 focus:ring-brand-600">
                Rester connecté sur cet appareil
            </label>

            <button type="submit" data-submit-button class="flex h-12 w-full items-center justify-center gap-2 rounded-full bg-brand-900 text-sm font-semibold text-white shadow-lg shadow-brand-900/15 transition hover:bg-brand-800 disabled:cursor-not-allowed disabled:opacity-60">
                Se connecter
                <x-icon name="arrow-right" size="size-4" />
            </button>
        </form>

        <div class="mt-6 rounded-2xl border border-dashed border-brand-300/70 bg-brand-50/60 p-4">
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-brand-800">Comptes de démonstration</p>
            <div class="mt-3 grid gap-2 sm:grid-cols-2">
                <button
                    type="button"
                    @click="email = 'admin@ecommerce.test'; password = 'password'"
                    class="rounded-xl border border-brand-200 bg-white px-3 py-2.5 text-left transition hover:border-brand-400"
                >
                    <span class="block text-[11px] font-semibold text-stone-800">Administrateur</span>
                    <span class="mt-0.5 block truncate text-[10px] text-stone-500">admin@ecommerce.test</span>
                </button>
                <button
                    type="button"
                    @click="email = 'client@ecommerce.test'; password = 'password'"
                    class="rounded-xl border border-brand-200 bg-white px-3 py-2.5 text-left transition hover:border-brand-400"
                >
                    <span class="block text-[11px] font-semibold text-stone-800">Client</span>
                    <span class="mt-0.5 block truncate text-[10px] text-stone-500">client@ecommerce.test</span>
                </button>
            </div>
        </div>

        <p class="mt-8 text-center text-sm text-stone-500">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="font-semibold text-brand-800 underline-offset-2 hover:underline">Créer un compte</a>
        </p>
    </div>
</x-layouts.guest>
