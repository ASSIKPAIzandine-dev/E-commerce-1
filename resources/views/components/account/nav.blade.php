@props(['active' => 'dashboard'])

<nav {{ $attributes->class(['rounded-2xl border border-stone-200/80 bg-white p-3 shadow-card']) }}>
    <p class="px-3 pb-2 pt-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-stone-400">Mon espace</p>

    <a
        href="{{ route('account.index') }}"
        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition {{ $active === 'dashboard' ? 'bg-brand-50 font-medium text-brand-900' : 'text-stone-600 hover:bg-sand-50 hover:text-brand-800' }}"
    >
        <x-icon name="grid" size="size-[18px]" class="{{ $active === 'dashboard' ? 'text-brand-700' : 'text-stone-400' }}" />
        Tableau de bord
    </a>

    <a
        href="{{ route('account.orders.index') }}"
        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition {{ $active === 'orders' ? 'bg-brand-50 font-medium text-brand-900' : 'text-stone-600 hover:bg-sand-50 hover:text-brand-800' }}"
    >
        <x-icon name="box" size="size-[18px]" class="{{ $active === 'orders' ? 'text-brand-700' : 'text-stone-400' }}" />
        Mes commandes
    </a>

    <a
        href="{{ route('cart.index') }}"
        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-stone-600 transition hover:bg-sand-50 hover:text-brand-800"
    >
        <x-icon name="shopping-bag" size="size-[18px]" class="text-stone-400" />
        Mon panier
    </a>

    <a
        href="{{ route('home') }}"
        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-stone-600 transition hover:bg-sand-50 hover:text-brand-800"
    >
        <x-icon name="arrow-left" size="size-[18px]" class="text-stone-400" />
        Retour à la boutique
    </a>

    <div class="mt-2 border-t border-stone-100 pt-2">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm text-stone-500 transition hover:bg-rose-50 hover:text-rose-700">
                <x-icon name="logout" size="size-[18px]" class="text-stone-400" />
                Se déconnecter
            </button>
        </form>
    </div>
</nav>
