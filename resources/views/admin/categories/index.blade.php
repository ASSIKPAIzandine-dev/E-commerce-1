<x-layouts.admin title="Catégories">
    <x-admin.page-header
        title="Catégories"
        subtitle="Organisez votre catalogue par univers. Une catégorie bien nommée aide les clients à trouver ce qu’ils cherchent."
    >
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-800">
            <x-icon name="plus" size="size-3.5" />
            Nouvelle catégorie
        </a>
    </x-admin.page-header>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs text-stone-500">
            <span class="font-semibold text-stone-900">{{ $categories->count() }}</span>
            {{ $categories->count() > 1 ? 'catégories' : 'catégorie' }}
        </p>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-brand-800 transition hover:text-brand-900">
            Gérer les produits
            <x-icon name="arrow-right" size="size-3" />
        </a>
    </div>

    @if ($categories->isEmpty())
        <div class="mt-4 flex flex-col items-center justify-center rounded-2xl border border-dashed border-stone-300 bg-white/60 px-6 py-16 text-center">
            <span class="flex size-14 items-center justify-center rounded-full bg-sand-100 text-stone-400">
                <x-icon name="tag" size="size-6" />
            </span>
            <h2 class="mt-5 font-display text-2xl font-medium text-stone-900">Aucune catégorie</h2>
            <p class="mt-2 max-w-sm text-sm text-stone-500">Créez votre premier univers pour commencer à organiser le catalogue.</p>
            <a href="{{ route('admin.categories.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-brand-900 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-800">
                <x-icon name="plus" size="size-3.5" />
                Créer une catégorie
            </a>
        </div>
    @else
        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($categories as $category)
                <article class="group overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-card transition hover:-translate-y-0.5 hover:shadow-soft">
                    <div class="relative h-36 overflow-hidden bg-sand-100">
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-950/50 via-transparent to-transparent"></div>
                        <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-semibold backdrop-blur {{ $category->is_active ? 'text-emerald-700' : 'text-stone-500' }}">
                            <span class="size-1.5 rounded-full {{ $category->is_active ? 'bg-emerald-500' : 'bg-stone-400' }}"></span>
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        <span class="absolute bottom-3 right-3 rounded-full bg-brand-950/80 px-2.5 py-1 text-[10px] font-medium text-white backdrop-blur">
                            {{ $category->products_count }} {{ $category->products_count > 1 ? 'produits' : 'produit' }}
                        </span>
                    </div>

                    <div class="p-5">
                        <h2 class="font-display text-xl font-medium text-stone-900">{{ $category->name }}</h2>
                        <p class="mt-0.5 text-[11px] text-stone-400">/{{ $category->slug }}</p>
                        <p class="mt-2 line-clamp-2 min-h-9 text-xs leading-relaxed text-stone-500">
                            {{ $category->description ?: 'Aucune description pour le moment.' }}
                        </p>

                        <div class="mt-4 flex items-center justify-between border-t border-stone-100 pt-4">
                            <a href="{{ route('shop.category', $category) }}" target="_blank" class="inline-flex items-center gap-1.5 text-[11px] font-medium text-stone-500 transition hover:text-brand-800">
                                <x-icon name="eye" size="size-3.5" />
                                Voir l’univers
                            </a>

                            <div class="flex items-center gap-1">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-stone-400 transition hover:bg-brand-50 hover:text-brand-800" title="Modifier">
                                    <x-icon name="pencil" size="size-4" />
                                </a>

                                @if ($category->products_count > 0)
                                    <span class="inline-flex size-8 items-center justify-center rounded-lg text-stone-300" title="Impossible de supprimer une catégorie contenant des produits">
                                        <x-icon name="trash" size="size-4" />
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Supprimer cette catégorie ? Cette action est irréversible.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex size-8 items-center justify-center rounded-lg text-stone-400 transition hover:bg-rose-50 hover:text-rose-600" title="Supprimer">
                                            <x-icon name="trash" size="size-4" />
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-layouts.admin>
