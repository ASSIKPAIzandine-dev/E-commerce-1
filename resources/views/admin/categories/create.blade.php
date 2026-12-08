<x-layouts.admin title="Nouvelle catégorie">
    <x-admin.page-header
        title="Nouvelle catégorie"
        subtitle="Créez un nouvel univers pour regrouper vos produits et faciliter la navigation."
    >
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-600 transition hover:border-stone-300 hover:text-stone-900">
            <x-icon name="arrow-left" size="size-3.5" />
            Retour aux catégories
        </a>
    </x-admin.page-header>

    @include('admin.categories._form', ['category' => $category])
</x-layouts.admin>
