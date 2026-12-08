@props(['amount', 'compare' => null, 'size' => 'text-lg'])

<div {{ $attributes->class(['flex items-baseline gap-2']) }}>
    <span class="{{ $size }} font-semibold tracking-tight text-stone-900">
        {{ number_format((float) $amount, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}
    </span>

    @if ($compare && (float) $compare > (float) $amount)
        <span class="text-sm text-stone-400 line-through">
            {{ number_format((float) $compare, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}
        </span>
    @endif
</div>
