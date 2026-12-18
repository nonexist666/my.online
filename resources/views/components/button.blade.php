@props(['variant' => 'aero', 'href' => null, 'size' => null, 'block' => false, 'icon' => null])

@php
    $classes = collect([
        'btn',
        'btn-'.$variant,
        $size ? 'btn-'.$size : null,
        $block ? 'btn-block' : null,
    ])->filter()->implode(' ');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-icon :name="$icon" class="h-5 w-5" />
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $attributes->get('type', 'submit') }}" {{ $attributes->except('type')->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-icon :name="$icon" class="h-5 w-5" />
        @endif
        {{ $slot }}
    </button>
@endif
