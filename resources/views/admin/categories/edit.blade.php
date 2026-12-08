<x-layouts.admin :title="'Modifier '.$category->name">
    <x-admin.page-header
        :title="$category->name"
        subtitle="Mettez à jour le nom, la description, l’image ou la visibilité de cet univers."
    >
        <a href="{{ route('shop.category', $category) }}" target="_blank" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
            <x-icon name="eye" size="size-3.5" />
            Voir en boutique
        </a>
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 rounded-full bg-stone-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-stone-800">
            <x-icon name="arrow-left" size="size-3.5" />
            Retour
        </a>
    </x-admin.page-header>

    @include('admin.categories._form', ['category' => $category])
</x-layouts.admin>
