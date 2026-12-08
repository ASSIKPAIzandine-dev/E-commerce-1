@php
    $inputClass = 'mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm text-stone-800 placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15';
    $labelClass = 'text-xs font-medium text-stone-700';
    $errorClass = 'mt-1.5 text-[11px] text-rose-600';
@endphp

<form
    method="POST"
    action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
    enctype="multipart/form-data"
    class="grid gap-5 xl:grid-cols-[1fr_340px]"
    x-data="{ preview: '{{ $product->image_url }}' }"
>
    @csrf
    @if ($product->exists)
        @method('PUT')
    @endif

    <div class="space-y-5">
        <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card sm:p-6">
            <div class="flex items-center gap-3 border-b border-stone-100 pb-4">
                <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <x-icon name="box" size="size-4" />
                </span>
                <div>
                    <h2 class="text-sm font-semibold text-stone-900">Informations générales</h2>
                    <p class="text-[11px] text-stone-400">Nom, description et référence du produit.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="{{ $labelClass }}">Nom du produit <span class="text-rose-500">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required class="{{ $inputClass }}" placeholder="Ex. Veste en laine mérinos">
                    @error('name') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="slug" class="{{ $labelClass }}">Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $product->slug) }}" class="{{ $inputClass }}" placeholder="Généré automatiquement">
                    <p class="mt-1 text-[10px] text-stone-400">Laissez vide pour générer depuis le nom.</p>
                    @error('slug') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category_id" class="{{ $labelClass }}">Catégorie <span class="text-rose-500">*</span></label>
                    <select id="category_id" name="category_id" required class="{{ $inputClass }}">
                        <option value="" disabled @selected(! old('category_id', $product->category_id))>Choisir une catégorie</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sku" class="{{ $labelClass }}">Référence (SKU) <span class="text-rose-500">*</span></label>
                    <input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="{{ $inputClass }}" placeholder="LS-001">
                    @error('sku') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="short_description" class="{{ $labelClass }}">Accroche courte</label>
                    <input id="short_description" type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="{{ $inputClass }}" placeholder="Une phrase qui résume l’essentiel." maxlength="500">
                    <p class="mt-1 text-[10px] text-stone-400">Affichée sous le titre et dans les résultats de recherche.</p>
                    @error('short_description') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="{{ $labelClass }}">Description complète</label>
                    <textarea id="description" name="description" rows="7" class="{{ $inputClass }} leading-relaxed" placeholder="Matières, fabrication, conseils d’entretien…">{{ old('description', $product->description) }}</textarea>
                    @error('description') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card sm:p-6">
            <div class="flex items-center gap-3 border-b border-stone-100 pb-4">
                <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <x-icon name="tag" size="size-4" />
                </span>
                <div>
                    <h2 class="text-sm font-semibold text-stone-900">Prix & stock</h2>
                    <p class="text-[11px] text-stone-400">Tarification, disponibilité et mise en avant.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="price" class="{{ $labelClass }}">Prix de vente ({{ \App\Support\Settings::get('currency_symbol') }}) <span class="text-rose-500">*</span></label>
                    <input id="price" type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required class="{{ $inputClass }}" placeholder="89.00">
                    @error('price') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="compare_price" class="{{ $labelClass }}">Prix barré ({{ \App\Support\Settings::get('currency_symbol') }})</label>
                    <input id="compare_price" type="number" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}" step="0.01" min="0" class="{{ $inputClass }}" placeholder="119.00">
                    @error('compare_price') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="stock" class="{{ $labelClass }}">Stock <span class="text-rose-500">*</span></label>
                    <input id="stock" type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required class="{{ $inputClass }}" placeholder="0">
                    @error('stock') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="badge" class="{{ $labelClass }}">Badge</label>
                    <input id="badge" type="text" name="badge" value="{{ old('badge', $product->badge) }}" class="{{ $inputClass }}" placeholder="Nouveauté">
                    @error('badge') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-sand-50 px-4 py-3 text-[11px] leading-relaxed text-stone-500">
                Le prix barré doit être supérieur au prix de vente pour afficher une remise. Un stock à 0 marque automatiquement le produit comme épuisé.
            </div>
        </section>
    </div>

    <aside class="space-y-5">
        <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-stone-900">Publication</h2>
                <span class="rounded-full px-2 py-0.5 text-[10px] font-medium {{ old('is_active', $product->exists ? $product->is_active : true) ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500' }}">
                    {{ old('is_active', $product->exists ? $product->is_active : true) ? 'En ligne' : 'Brouillon' }}
                </span>
            </div>

            <div class="mt-4 space-y-3">
                <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-stone-200 px-3.5 py-3 transition hover:border-stone-300">
                    <span>
                        <span class="block text-xs font-medium text-stone-800">Visible en boutique</span>
                        <span class="mt-0.5 block text-[10px] text-stone-400">Les clients peuvent acheter ce produit.</span>
                    </span>
                    <input type="checkbox" name="is_active" value="1" class="peer sr-only" @checked(old('is_active', $product->exists ? $product->is_active : true))>
                    <span class="relative h-5 w-9 shrink-0 rounded-full bg-stone-200 transition after:absolute after:left-0.5 after:top-0.5 after:size-4 after:rounded-full after:bg-white after:shadow-sm after:transition peer-checked:bg-brand-600 peer-checked:after:translate-x-4"></span>
                </label>

                <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-stone-200 px-3.5 py-3 transition hover:border-stone-300">
                    <span>
                        <span class="block text-xs font-medium text-stone-800">Mise en avant</span>
                        <span class="mt-0.5 block text-[10px] text-stone-400">Apparaît dans la sélection d’accueil.</span>
                    </span>
                    <input type="checkbox" name="is_featured" value="1" class="peer sr-only" @checked(old('is_featured', $product->is_featured))>
                    <span class="relative h-5 w-9 shrink-0 rounded-full bg-stone-200 transition after:absolute after:left-0.5 after:top-0.5 after:size-4 after:rounded-full after:bg-white after:shadow-sm after:transition peer-checked:bg-brand-600 peer-checked:after:translate-x-4"></span>
                </label>
            </div>

            <div class="mt-5 space-y-2 border-t border-stone-100 pt-5">
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-900 px-4 py-3 text-xs font-semibold text-white transition hover:bg-brand-800">
                    <x-icon name="check" size="size-3.5" />
                    {{ $product->exists ? 'Enregistrer les modifications' : 'Créer le produit' }}
                </button>
                <a href="{{ route('admin.products.index') }}" class="flex w-full items-center justify-center rounded-xl border border-stone-200 px-4 py-3 text-xs font-medium text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
                    Annuler
                </a>
            </div>
        </section>

        <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
            <div class="flex items-center gap-3">
                <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <x-icon name="eye" size="size-4" />
                </span>
                <div>
                    <h2 class="text-sm font-semibold text-stone-900">Visuel</h2>
                    <p class="text-[11px] text-stone-400">JPG, PNG ou WebP — 4 Mo max.</p>
                </div>
            </div>

            <div class="mt-4 overflow-hidden rounded-xl border border-stone-200 bg-sand-50">
                <img :src="preview" alt="Aperçu du produit" class="aspect-[4/3] w-full object-cover">
            </div>

            <label class="mt-3 flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-dashed border-stone-300 px-4 py-3 text-xs font-medium text-stone-600 transition hover:border-brand-400 hover:bg-brand-50/40 hover:text-brand-800">
                <x-icon name="plus" size="size-3.5" />
                Choisir une image
                <input
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="sr-only"
                    x-on:change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (event) => preview = event.target.result; reader.readAsDataURL(file); }"
                >
            </label>
            @error('image') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror

            @if ($product->exists && $product->image)
                <p class="mt-2 truncate text-[10px] text-stone-400">Image actuelle : {{ $product->image }}</p>
            @endif
        </section>

        @if ($product->exists)
            <section class="rounded-2xl border border-rose-200/70 bg-rose-50/40 p-5">
                <h2 class="text-xs font-semibold text-rose-800">Zone sensible</h2>
                <p class="mt-1 text-[11px] leading-relaxed text-rose-600/80">La suppression est définitive. Les commandes passées conservent leur historique.</p>
            </section>
        @endif
    </aside>
</form>
