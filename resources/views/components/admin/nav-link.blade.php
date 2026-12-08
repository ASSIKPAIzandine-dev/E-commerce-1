@props(['href', 'icon', 'active' => false, 'badge' => null])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
        'bg-white/10 text-white shadow-sm' => $active,
        'text-brand-100/65 hover:bg-white/5 hover:text-white' => ! $active,
    ]) }}
>
    <x-icon :name="$icon" size="size-[18px]" class="{{ $active ? 'text-brand-300' : 'text-brand-200/50 group-hover:text-brand-300' }}" />
    <span class="flex-1">{{ $slot }}</span>
    @if ($badge)
        <span class="flex min-w-5 items-center justify-center rounded-full bg-amber-400 px-1.5 py-0.5 text-[10px] font-bold text-amber-950">
            {{ $badge }}
        </span>
    @endif
</a>
