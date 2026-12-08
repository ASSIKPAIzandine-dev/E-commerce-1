<x-layouts.guest title="Créer un compte">
    <div>
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700">Bienvenue</p>
        <h1 class="mt-3 font-display text-4xl font-medium tracking-tight text-stone-900">Créer un compte</h1>
        <p class="mt-3 text-sm leading-relaxed text-stone-500">
            Suivez vos commandes, enregistrez vos adresses et accédez à nos offres privées.
        </p>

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

        <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-4" data-ajax-form>
            @csrf

            <div>
                <label for="name" class="text-xs font-medium text-stone-700">Nom complet</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    required
                    class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                    placeholder="Julie Martin"
                >
            </div>

            <div>
                <label for="email" class="text-xs font-medium text-stone-700">Adresse e-mail</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                    placeholder="vous@exemple.fr"
                >
            </div>

            <div>
                <label for="phone" class="text-xs font-medium text-stone-700">Téléphone <span class="text-stone-400">(facultatif)</span></label>
                <input
                    id="phone"
                    type="tel"
                    name="phone"
                    value="{{ old('phone') }}"
                    autocomplete="tel"
                    class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                    placeholder="06 12 34 56 78"
                >
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="text-xs font-medium text-stone-700">Mot de passe</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="new-password"
                        required
                        class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                        placeholder="8 caractères minimum"
                    >
                </div>
                <div>
                    <label for="password_confirmation" class="text-xs font-medium text-stone-700">Confirmation</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                        class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15"
                        placeholder="••••••••"
                    >
                </div>
            </div>

            <label class="flex items-start gap-2.5 pt-1 text-[11px] leading-relaxed text-stone-500">
                <input type="checkbox" required class="mt-0.5 rounded border-stone-300 text-brand-700 focus:ring-brand-600">
                <span>J’accepte les conditions générales de vente et la politique de confidentialité de E-Commerce.</span>
            </label>

            <button type="submit" data-submit-button class="flex h-12 w-full items-center justify-center gap-2 rounded-full bg-brand-900 text-sm font-semibold text-white shadow-lg shadow-brand-900/15 transition hover:bg-brand-800 disabled:cursor-not-allowed disabled:opacity-60">
                Créer mon compte
                <x-icon name="arrow-right" size="size-4" />
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-stone-500">
            Déjà client ?
            <a href="{{ route('login') }}" class="font-semibold text-brand-800 underline-offset-2 hover:underline">Se connecter</a>
        </p>
    </div>
</x-layouts.guest>
