@props(['rating' => 0, 'count' => null, 'size' => 'size-4', 'showValue' => false])

@php
    $roundedRating = round((float) $rating);
@endphp

<div {{ $attributes->class(['flex items-center gap-1']) }}>
    @for ($star = 1; $star <= 5; $star++)
        <x-icon
            name="star"
            :size="$size"
            class="{{ $star <= $roundedRating ? 'fill-amber-400 text-amber-400' : 'text-stone-300' }}"
        />
    @endfor

    @if ($showValue)
        <span class="ml-1 text-xs font-medium text-stone-500">
            {{ number_format((float) $rating, 1, ',', ' ') }}
            @if ($count !== null)
                <span class="text-stone-400">({{ $count }})</span>
            @endif
        </span>
    @endif
</div>
