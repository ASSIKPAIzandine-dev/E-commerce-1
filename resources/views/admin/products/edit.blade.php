<x-layouts.admin :title="'Modifier '.$product->name">
    <x-admin.page-header
        :title="$product->name"
        subtitle="Modifiez les informations, le prix, le stock ou la visibilité de ce produit."
    >
        <a href="{{ route('products.show', $product) }}" target="_blank" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
            <x-icon name="eye" size="size-3.5" />
            Voir en boutique
        </a>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 rounded-full bg-stone-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-stone-800">
            <x-icon name="arrow-left" size="size-3.5" />
            Retour
        </a>
    </x-admin.page-header>

    @include('admin.products._form', ['product' => $product, 'categories' => $categories])
</x-layouts.admin>
