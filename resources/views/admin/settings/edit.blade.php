@php
    $inputClass = 'mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm text-stone-800 placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15';
    $labelClass = 'text-xs font-medium text-stone-700';
    $errorClass = 'mt-1.5 text-[11px] text-rose-600';
@endphp

<x-layouts.admin title="Paramètres">
    <x-admin.page-header
        title="Paramètres"
        subtitle="Personnalisez l’identité de la boutique, les frais de livraison et vos canaux de contact."
    >
        <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
            <x-icon name="eye" size="size-3.5" />
            Prévisualiser
        </a>
    </x-admin.page-header>

    @if ($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <x-icon name="x" size="size-4" class="mt-0.5 shrink-0" />
            <div>
                <p class="font-medium">Certains champs nécessitent votre attention.</p>
                <ul class="mt-1 list-inside list-disc space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="grid gap-5 xl:grid-cols-[1fr_340px]">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card sm:p-6">
                <div class="flex items-center gap-3 border-b border-stone-100 pb-4">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <x-icon name="settings" size="size-4" />
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-stone-900">Identité de la boutique</h2>
                        <p class="text-[11px] text-stone-400">Nom, coordonnées et message d’accueil.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="store_name" class="{{ $labelClass }}">Nom de la boutique <span class="text-rose-500">*</span></label>
                        <input id="store_name" type="text" name="store_name" value="{{ old('store_name', $settings['store_name']) }}" required class="{{ $inputClass }}">
                        @error('store_name') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="store_tagline" class="{{ $labelClass }}">Accroche</label>
                        <input id="store_tagline" type="text" name="store_tagline" value="{{ old('store_tagline', $settings['store_tagline']) }}" class="{{ $inputClass }}" placeholder="Le beau, l’utile, l’essentiel.">
                        @error('store_tagline') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="store_email" class="{{ $labelClass }}">E-mail de contact <span class="text-rose-500">*</span></label>
                        <input id="store_email" type="email" name="store_email" value="{{ old('store_email', $settings['store_email']) }}" required class="{{ $inputClass }}">
                        @error('store_email') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="store_phone" class="{{ $labelClass }}">Téléphone</label>
                        <input id="store_phone" type="text" name="store_phone" value="{{ old('store_phone', $settings['store_phone']) }}" class="{{ $inputClass }}" placeholder="+33 1 84 80 12 34">
                        @error('store_phone') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="store_address" class="{{ $labelClass }}">Adresse</label>
                        <input id="store_address" type="text" name="store_address" value="{{ old('store_address', $settings['store_address']) }}" class="{{ $inputClass }}" placeholder="12 rue du Commerce, Lomé">
                        @error('store_address') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="announcement" class="{{ $labelClass }}">Bandeau d’annonce</label>
                        <input id="announcement" type="text" name="announcement" value="{{ old('announcement', $settings['announcement']) }}" class="{{ $inputClass }}" placeholder="Livraison offerte dès {{ number_format((float) \App\Support\Settings::get('free_shipping_threshold', '50000'), 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }} · Retours gratuits sous 30 jours">
                        <p class="mt-1 text-[10px] text-stone-400">Affiché tout en haut de la boutique. 255 caractères maximum.</p>
                        @error('announcement') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card sm:p-6">
                <div class="flex items-center gap-3 border-b border-stone-100 pb-4">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <x-icon name="truck" size="size-4" />
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-stone-900">Livraison</h2>
                        <p class="text-[11px] text-stone-400">Frais et seuil de gratuité appliqués au panier.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="shipping_fee" class="{{ $labelClass }}">Frais de livraison ({{ \App\Support\Settings::get('currency_symbol') }}) <span class="text-rose-500">*</span></label>
                        <input id="shipping_fee" type="number" name="shipping_fee" value="{{ old('shipping_fee', $settings['shipping_fee']) }}" step="0.01" min="0" required class="{{ $inputClass }}">
                        @error('shipping_fee') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="free_shipping_threshold" class="{{ $labelClass }}">Seuil de livraison offerte ({{ \App\Support\Settings::get('currency_symbol') }}) <span class="text-rose-500">*</span></label>
                        <input id="free_shipping_threshold" type="number" name="free_shipping_threshold" value="{{ old('free_shipping_threshold', $settings['free_shipping_threshold']) }}" step="0.01" min="0" required class="{{ $inputClass }}">
                        @error('free_shipping_threshold') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-4 rounded-xl bg-sand-50 px-4 py-3 text-[11px] leading-relaxed text-stone-500">
                    Exemple actuel : livraison à {{ number_format((float) $settings['shipping_fee'], 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}, offerte à partir de {{ number_format((float) $settings['free_shipping_threshold'], 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }} d’achat.
                </div>
            </section>

            <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card sm:p-6">
                <div class="flex items-center gap-3 border-b border-stone-100 pb-4">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <x-icon name="instagram" size="size-4" />
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-stone-900">Présence en ligne</h2>
                        <p class="text-[11px] text-stone-400">Réseaux sociaux et horaires du service client.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="instagram_url" class="{{ $labelClass }}">Instagram</label>
                        <input id="instagram_url" type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" class="{{ $inputClass }}" placeholder="https://instagram.com/votre-marque">
                        @error('instagram_url') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="facebook_url" class="{{ $labelClass }}">Facebook</label>
                        <input id="facebook_url" type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}" class="{{ $inputClass }}" placeholder="https://facebook.com/votre-marque">
                        @error('facebook_url') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="support_hours" class="{{ $labelClass }}">Horaires du service client</label>
                        <input id="support_hours" type="text" name="support_hours" value="{{ old('support_hours', $settings['support_hours']) }}" class="{{ $inputClass }}" placeholder="Lun – Ven · 9h à 18h">
                        @error('support_hours') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>
        </div>

        <aside class="space-y-5">
            <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                <h2 class="text-sm font-semibold text-stone-900">Aperçu</h2>
                <p class="mt-0.5 text-[11px] text-stone-400">Rendu du bandeau et du pied de page.</p>

                <div class="mt-4 overflow-hidden rounded-xl border border-stone-200">
                    <div class="bg-brand-950 px-3 py-2 text-center text-[9px] text-sand-100">
                        {{ $settings['announcement'] }}
                    </div>
                    <div class="bg-sand-50 p-4">
                        <div class="flex items-center gap-2">
                            <span class="flex size-8 items-center justify-center rounded-lg bg-brand-950 font-display text-sm font-semibold text-sand-100">E</span>
                            <div>
                                <p class="text-sm font-semibold text-stone-900">{{ $settings['store_name'] }}</p>
                                <p class="text-[10px] text-stone-500">{{ $settings['store_tagline'] }}</p>
                            </div>
                        </div>
                        <div class="mt-4 space-y-1.5 border-t border-stone-200 pt-3 text-[10px] text-stone-500">
                            <p>{{ $settings['store_address'] }}</p>
                            <p>{{ $settings['store_phone'] }}</p>
                            <p>{{ $settings['store_email'] }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
                <div class="space-y-2">
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-900 px-4 py-3 text-xs font-semibold text-white transition hover:bg-brand-800">
                        <x-icon name="check" size="size-3.5" />
                        Enregistrer les paramètres
                    </button>
                    <a href="{{ route('admin.settings.edit') }}" class="flex w-full items-center justify-center rounded-xl border border-stone-200 px-4 py-3 text-xs font-medium text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
                        Annuler les modifications
                    </a>
                </div>
                <p class="mt-3 text-center text-[10px] text-stone-400">Les changements sont appliqués immédiatement.</p>
            </section>

            <div class="rounded-2xl border border-stone-200/80 bg-sand-50 p-5 text-[11px] leading-relaxed text-stone-500">
                <p class="font-semibold text-stone-700">Codes promotionnels</p>
                <p class="mt-1.5"><code class="rounded bg-white px-1.5 py-0.5 text-[10px]">BIENVENUE10</code> — 10 % de remise</p>
                <p class="mt-1"><code class="rounded bg-white px-1.5 py-0.5 text-[10px]">LARAVEL20</code> — 20 % de remise</p>
            </div>
        </aside>
    </form>
</x-layouts.admin>
