<x-layouts.admin title="Nouveau produit">
    <x-admin.page-header
        title="Nouveau produit"
        subtitle="Ajoutez une nouvelle pièce à votre catalogue. Vous pourrez la publier immédiatement ou la garder en brouillon."
    >
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
            <x-icon name="arrow-left" size="size-3.5" />
            Retour aux produits
        </a>
    </x-admin.page-header>

    @include('admin.products._form', ['product' => $product, 'categories' => $categories])
</x-layouts.admin>
