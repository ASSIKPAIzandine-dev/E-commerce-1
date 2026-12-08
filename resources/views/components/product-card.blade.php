@props(['product'])

@php
    $rating = round((float) ($product->reviews_avg_rating ?? 0), 1);
    $reviewsCount = (int) ($product->reviews_count ?? 0);
    $badge = $product->badge ?: ($product->discount_percentage ? '-'.$product->discount_percentage.' %' : null);
@endphp

<article {{ $attributes->class(['group relative flex flex-col']) }}>
    <div class="relative overflow-hidden rounded-2xl bg-sand-100">
        <a href="{{ route('products.show', $product) }}" class="block aspect-[4/5]">
            <img
                src="{{ $product->image_url }}"
                alt="{{ $product->name }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105"
            >
        </a>

        @if ($badge)
            <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-brand-900 shadow-sm backdrop-blur">
                {{ $badge }}
            </span>
        @endif

        @if (! $product->is_in_stock)
            <div class="absolute inset-0 flex items-center justify-center bg-stone-950/40 backdrop-blur-[2px]">
                <span class="rounded-full bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-stone-700">
                    Épuisé
                </span>
            </div>
        @else
            <form
                method="POST"
                action="{{ route('cart.add', $product) }}"
                class="absolute inset-x-3 bottom-3 translate-y-3 opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100"
                data-cart-form
            >
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-950/95 px-4 py-2.5 text-xs font-semibold text-white shadow-lg backdrop-blur transition hover:bg-brand-900"
                >
                    <x-icon name="shopping-bag" size="size-4" />
                    Ajouter au panier
                </button>
            </form>
        @endif
    </div>

    <div class="mt-4 flex flex-1 flex-col">
        <div class="flex items-center justify-between gap-3">
            <p class="text-[11px] font-medium uppercase tracking-[0.14em] text-stone-400">
                {{ $product->category?->name ?? 'Collection' }}
            </p>
            <x-rating-stars :rating="$rating" :size="'size-3.5'" />
        </div>

        <h3 class="mt-1.5 text-[15px] font-medium leading-snug text-stone-900">
            <a href="{{ route('products.show', $product) }}" class="transition hover:text-brand-700">
                {{ $product->name }}
            </a>
        </h3>

        <div class="mt-auto flex items-end justify-between gap-3 pt-2">
            <x-price :amount="$product->price" :compare="$product->compare_price" size="text-base" />
            <span class="text-[11px] text-stone-400">{{ $reviewsCount }} avis</span>
        </div>
    </div>
</article>
