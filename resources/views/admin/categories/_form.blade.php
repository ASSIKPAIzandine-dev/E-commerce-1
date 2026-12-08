@php
    $inputClass = 'mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm text-stone-800 placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15';
    $labelClass = 'text-xs font-medium text-stone-700';
    $errorClass = 'mt-1.5 text-[11px] text-rose-600';
@endphp

<form
    method="POST"
    action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
    enctype="multipart/form-data"
    class="grid gap-5 xl:grid-cols-[1fr_340px]"
    x-data="{ preview: '{{ $category->image_url }}' }"
>
    @csrf
    @if ($category->exists)
        @method('PUT')
    @endif

    <div class="space-y-5">
        <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card sm:p-6">
            <div class="flex items-center gap-3 border-b border-stone-100 pb-4">
                <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <x-icon name="tag" size="size-4" />
                </span>
                <div>
                    <h2 class="text-sm font-semibold text-stone-900">Informations de la catégorie</h2>
                    <p class="text-[11px] text-stone-400">Le nom et la description apparaissent en boutique.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="{{ $labelClass }}">Nom <span class="text-rose-500">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required class="{{ $inputClass }}" placeholder="Ex. Maison">
                    @error('name') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="slug" class="{{ $labelClass }}">Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="{{ $inputClass }}" placeholder="Généré automatiquement">
                    <p class="mt-1 text-[10px] text-stone-400">Utilisé dans l’URL de l’univers.</p>
                    @error('slug') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="{{ $labelClass }}">Description</label>
                    <textarea id="description" name="description" rows="6" class="{{ $inputClass }} leading-relaxed" placeholder="Présentez l’univers en quelques phrases…">{{ old('description', $category->description) }}</textarea>
                    <p class="mt-1 text-[10px] text-stone-400">Affichée en tête de la page catégorie. 1 000 caractères maximum.</p>
                    @error('description') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card sm:p-6">
            <div class="flex items-center gap-3">
                <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <x-icon name="eye" size="size-4" />
                </span>
                <div>
                    <h2 class="text-sm font-semibold text-stone-900">Image de l’univers</h2>
                    <p class="text-[11px] text-stone-400">Format paysage recommandé (1600 × 1000 px).</p>
                </div>
            </div>

            <div class="mt-4 overflow-hidden rounded-xl border border-stone-200 bg-sand-50">
                <img :src="preview" alt="Aperçu de la catégorie" class="aspect-[16/9] w-full object-cover">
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
        </section>
    </div>

    <aside class="space-y-5">
        <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-card">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-stone-900">Publication</h2>
                <span class="rounded-full px-2 py-0.5 text-[10px] font-medium {{ old('is_active', $category->exists ? $category->is_active : true) ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500' }}">
                    {{ old('is_active', $category->exists ? $category->is_active : true) ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <label class="mt-4 flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-stone-200 px-3.5 py-3 transition hover:border-stone-300">
                <span>
                    <span class="block text-xs font-medium text-stone-800">Visible en boutique</span>
                    <span class="mt-0.5 block text-[10px] text-stone-400">Affiche l’univers dans la navigation.</span>
                </span>
                <input type="checkbox" name="is_active" value="1" class="peer sr-only" @checked(old('is_active', $category->exists ? $category->is_active : true))>
                <span class="relative h-5 w-9 shrink-0 rounded-full bg-stone-200 transition after:absolute after:left-0.5 after:top-0.5 after:size-4 after:rounded-full after:bg-white after:shadow-sm after:transition peer-checked:bg-brand-600 peer-checked:after:translate-x-4"></span>
            </label>

            @if ($category->exists)
                <div class="mt-4 rounded-xl bg-sand-50 px-3.5 py-3">
                    <p class="text-[10px] uppercase tracking-[0.12em] text-stone-400">Produits associés</p>
                    <p class="mt-0.5 text-sm font-semibold text-stone-900">{{ $category->products()->count() }}</p>
                </div>
            @endif

            <div class="mt-5 space-y-2 border-t border-stone-100 pt-5">
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-900 px-4 py-3 text-xs font-semibold text-white transition hover:bg-brand-800">
                    <x-icon name="check" size="size-3.5" />
                    {{ $category->exists ? 'Enregistrer les modifications' : 'Créer la catégorie' }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="flex w-full items-center justify-center rounded-xl border border-stone-200 px-4 py-3 text-xs font-medium text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
                    Annuler
                </a>
            </div>
        </section>

        <div class="rounded-2xl border border-stone-200/80 bg-sand-50 p-5 text-[11px] leading-relaxed text-stone-500">
            <p class="font-semibold text-stone-700">Bon à savoir</p>
            <p class="mt-1.5">Une catégorie contenant des produits ne peut pas être supprimée. Déplacez ou supprimez d’abord ses produits.</p>
        </div>
    </aside>
</form>
